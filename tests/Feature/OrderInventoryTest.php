<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\StockMutation;
use App\Models\User;

it('records the order quantity and leaves pending orders out of stock', function () {
    $staff = User::factory()->staff()->create();
    $product = Product::factory()->create(['stock' => 5, 'status' => 'available']);

    $response = $this->actingAs($staff)->post('/staff/orders', [
        'product_id' => $product->id,
        'quantity' => 2,
        'customer_name' => 'Test Customer',
        'customer_phone' => '08123456789',
    ]);

    $response->assertRedirect('/staff/orders');
    $this->assertDatabaseHas('orders', [
        'product_id' => $product->id,
        'quantity' => 2,
        'status' => 'pending',
        'stock_deducted' => false,
    ]);
    expect($product->fresh()->stock)->toBe(5);
});

it('deducts stock when booked, does not deduct twice when sold, and restores it on cancellation', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $product = Product::factory()->create(['stock' => 5, 'status' => 'available']);
    $order = Order::factory()->create([
        'product_id' => $product->id,
        'user_id' => $staff->id,
        'quantity' => 2,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->put("/admin/orders/{$order->id}", ['status' => 'booked'])
        ->assertRedirect('/admin/orders');

    expect($product->fresh()->stock)->toBe(3);
    expect(StockMutation::where('product_id', $product->id)->where('type', 'out')->sum('quantity'))->toBe(2);

    $this->put("/admin/orders/{$order->id}", ['status' => 'sold'])
        ->assertRedirect('/admin/orders');

    expect($product->fresh()->stock)->toBe(3);
    expect(StockMutation::where('product_id', $product->id)->count())->toBe(1);

    $this->put("/admin/orders/{$order->id}", ['status' => 'cancelled'])
        ->assertRedirect('/admin/orders');

    expect($product->fresh()->stock)->toBe(5);
    expect(StockMutation::where('product_id', $product->id)->where('type', 'in')->sum('quantity'))->toBe(2);
    expect($order->fresh()->stock_deducted)->toBeFalse();
});

it('rejects a reservation when there is not enough stock without partially updating the order', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create(['stock' => 1, 'status' => 'available']);
    $order = Order::factory()->create([
        'product_id' => $product->id,
        'quantity' => 2,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->put("/admin/orders/{$order->id}", ['status' => 'booked'])
        ->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe('pending');
    expect($order->fresh()->stock_deducted)->toBeFalse();
    expect($product->fresh()->stock)->toBe(1);
    expect(StockMutation::where('product_id', $product->id)->exists())->toBeFalse();
});

it('does not allow reopening a cancelled order', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->create(['status' => 'cancelled']);

    $this->actingAs($admin)
        ->put("/admin/orders/{$order->id}", ['status' => 'sold'])
        ->assertSessionHasErrors('status');
});

it('shows order quantities and only the permitted status transitions', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->create([
        'quantity' => 3,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->get('/admin/orders')
        ->assertOk()
        ->assertSee('Jumlah: 3')
        ->assertSee('value="booked"', false)
        ->assertSee('value="cancelled"', false);
});
