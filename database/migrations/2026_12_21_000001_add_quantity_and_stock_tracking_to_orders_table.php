<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

return new class extends Migration
{
    public function up(): void
    {
        $addQuantity = ! Schema::hasColumn('orders', 'quantity');
        $addStockDeducted = ! Schema::hasColumn('orders', 'stock_deducted');

        if ($addQuantity || $addStockDeducted) {
            Schema::table('orders', function (Blueprint $table) use ($addQuantity, $addStockDeducted) {
                if ($addQuantity) {
                    $table->unsignedInteger('quantity')->default(1);
                }

                if ($addStockDeducted) {
                    $table->boolean('stock_deducted')->default(false);
                }
            });
        }

        DB::transaction(function () {
            $affectedProductIds = [];
            $bookedOrders = DB::table('orders')
                ->where('status', 'booked')
                ->where('stock_deducted', false)
                ->orderBy('id')
                ->get(['id', 'product_id', 'quantity']);

            foreach ($bookedOrders as $order) {
                $product = DB::table('products')
                    ->where('id', $order->product_id)
                    ->lockForUpdate()
                    ->first(['id', 'stock']);

                if (! $product || $product->stock < $order->quantity) {
                    throw new RuntimeException(
                        "Cannot reserve legacy booked order #{$order->id}: reconcile product stock before rerunning migrations."
                    );
                }

                DB::table('products')
                    ->where('id', $product->id)
                    ->decrement('stock', $order->quantity);
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update(['stock_deducted' => true]);
                DB::table('stock_mutations')->insert([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $order->quantity,
                    'note' => "Reservasi pesanan #{$order->id} saat migrasi",
                    'user_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $affectedProductIds[] = $product->id;
            }

            DB::table('orders')
                ->where('status', 'sold')
                ->update(['stock_deducted' => true]);

            foreach (array_unique($affectedProductIds) as $productId) {
                $product = DB::table('products')->where('id', $productId)->first(['stock']);
                $hasBookedOrders = DB::table('orders')
                    ->where('product_id', $productId)
                    ->where('status', 'booked')
                    ->exists();
                $status = $product->stock > 0 ? 'available' : ($hasBookedOrders ? 'booked' : 'sold');

                DB::table('products')
                    ->where('id', $productId)
                    ->update(['status' => $status]);
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            $affectedProductIds = [];
            $orders = DB::table('orders')
                ->where('stock_deducted', true)
                ->where(function ($query) {
                    $query->where('status', 'booked')
                        ->orWhere(function ($query) {
                            $query->where('status', 'sold')->where('quantity', '>', 1);
                        });
                })
                ->get(['id', 'product_id', 'quantity', 'status']);

            foreach ($orders as $order) {
                $quantityToRestore = $order->status === 'booked'
                    ? $order->quantity
                    : $order->quantity - 1;

                DB::table('products')
                    ->where('id', $order->product_id)
                    ->increment('stock', $quantityToRestore);
                DB::table('stock_mutations')->insert([
                    'product_id' => $order->product_id,
                    'type' => 'in',
                    'quantity' => $quantityToRestore,
                    'note' => "Rollback pelacakan stok pesanan #{$order->id}",
                    'user_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $affectedProductIds[] = $order->product_id;
            }

            foreach (array_unique($affectedProductIds) as $productId) {
                $product = DB::table('products')->where('id', $productId)->first(['stock']);
                $hasBookedOrders = DB::table('orders')
                    ->where('product_id', $productId)
                    ->where('status', 'booked')
                    ->exists();
                $status = $product->stock > 0 ? 'available' : ($hasBookedOrders ? 'booked' : 'sold');

                DB::table('products')
                    ->where('id', $productId)
                    ->update(['status' => $status]);
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['quantity', 'stock_deducted']);
        });
    }
};
