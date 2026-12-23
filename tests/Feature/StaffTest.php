<?php

use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->staff = User::factory()->staff()->create();
});

it('prevents guest access to staff pages', function () {
    $response = $this->get('/staff');

    $response->assertRedirect('/login');
});

it('allows staff to view dashboard', function () {
    $response = $this->actingAs($this->staff)->get('/staff');

    $response->assertStatus(200);
    $response->assertSee('Stok Real-Time');
});

it('allows staff to create an order', function () {
    $product = Product::factory()->create(['status' => 'available']);

    $response = $this->actingAs($this->staff)->post('/staff/orders', [
        'product_id' => $product->id,
        'quantity' => 1,
        'customer_name' => 'John Doe',
        'customer_phone' => '08123456789',
    ]);

    $response->assertRedirect('/staff/orders');
    $this->assertDatabaseHas('orders', ['customer_name' => 'John Doe']);
});
