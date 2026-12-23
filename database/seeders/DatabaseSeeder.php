<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);

        User::factory()->create([
            'name' => 'Reseller 1',
            'email' => 'reseller1@example.com',
            'role' => 'staff',
        ]);

        User::factory()->create([
            'name' => 'Reseller 2',
            'email' => 'reseller2@example.com',
            'role' => 'staff',
        ]);

        User::factory()->create([
            'name' => 'Karyawan 1',
            'email' => 'karyawan1@example.com',
            'role' => 'staff',
        ]);

        $categories = Category::factory(5)->create();

        Product::factory(20)->recycle($categories)->create();
    }
}
