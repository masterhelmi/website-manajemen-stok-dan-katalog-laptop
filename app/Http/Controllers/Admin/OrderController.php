<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const STATUS_TRANSITIONS = [
        'pending' => ['booked', 'sold', 'cancelled'],
        'booked' => ['pending', 'sold', 'cancelled'],
        'sold' => ['cancelled'],
        'cancelled' => [],
    ];

    public function index()
    {
        $orders = Order::with(['product', 'user'])->latest()->paginate(20);
        return view('admin.orders.index', [
            'orders' => $orders,
            'statusTransitions' => self::STATUS_TRANSITIONS,
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,booked,sold,cancelled',
        ]);

        DB::transaction(function () use ($request, $order, $validated) {
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->getKey());
            $oldStatus = $lockedOrder->status;
            $newStatus = $validated['status'];

            if ($newStatus === $oldStatus) {
                return;
            }

            if (! in_array($newStatus, self::STATUS_TRANSITIONS[$oldStatus] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Transisi status pesanan tidak diizinkan.',
                ]);
            }

            $product = Product::withTrashed()
                ->lockForUpdate()
                ->findOrFail($lockedOrder->product_id);
            $shouldDeductStock = in_array($newStatus, ['booked', 'sold'], true);

            if ($shouldDeductStock && ! $lockedOrder->stock_deducted) {
                if ($product->stock < $lockedOrder->quantity) {
                    throw ValidationException::withMessages([
                        'status' => 'Stok tidak mencukupi untuk memproses pesanan ini.',
                    ]);
                }

                $product->decrement('stock', $lockedOrder->quantity);
                StockMutation::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $lockedOrder->quantity,
                    'note' => "Pesanan #{$lockedOrder->id}: {$oldStatus} ke {$newStatus}",
                    'user_id' => $request->user()->id,
                ]);
            } elseif (! $shouldDeductStock && $lockedOrder->stock_deducted) {
                $product->increment('stock', $lockedOrder->quantity);
                StockMutation::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $lockedOrder->quantity,
                    'note' => "Pesanan #{$lockedOrder->id}: {$oldStatus} ke {$newStatus}",
                    'user_id' => $request->user()->id,
                ]);
            }

            $lockedOrder->update([
                'status' => $newStatus,
                'stock_deducted' => $shouldDeductStock,
            ]);

            $product->refresh();
            $productStatus = $product->stock > 0
                ? 'available'
                : ($product->orders()->where('status', 'booked')->exists() ? 'booked' : 'sold');

            $product->update(['status' => $productStatus]);
        });

        return redirect()->route('admin.orders.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
