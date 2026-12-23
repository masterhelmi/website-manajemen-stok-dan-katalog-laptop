<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->phoneNumber(),
            'quantity' => 1,
            'status' => 'pending',
            'stock_deducted' => false,
            'notes' => fake()->sentence(),
            'user_id' => User::factory(),
        ];
    }
}
