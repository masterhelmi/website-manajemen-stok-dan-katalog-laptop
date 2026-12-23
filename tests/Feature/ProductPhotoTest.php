<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPhoto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('generates product photo urls from the current host and port', function () {
    $photo = new ProductPhoto([
        'photo_path' => 'products/1/laptop.jpg',
    ]);

    $this->get('http://localhost:8000/')
        ->assertOk();

    expect($photo->url())->toBe('http://localhost:8000/storage/products/1/laptop.jpg');
});

it('stores photos uploaded from the product edit page and sets a primary when none exists', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->create([
        'category_id' => $category->id,
        'brand' => 'Test Brand',
        'model' => 'Test Model',
    ]);

    $this->actingAs($admin)
        ->put("/admin/products/{$product->id}", [
            'category_id' => $category->id,
            'brand' => $product->brand,
            'model' => $product->model,
            'processor' => $product->processor,
            'ram' => $product->ram,
            'storage' => $product->storage,
            'display' => $product->display,
            'price' => $product->price,
            'stock' => $product->stock,
            'status' => $product->status,
            'photos' => [UploadedFile::fake()->create('laptop.jpg', 10, 'image/jpeg')],
        ])
        ->assertRedirect('/admin/products');

    $photo = ProductPhoto::where('product_id', $product->id)->firstOrFail();

    expect($photo->is_primary)->toBeTrue();
    Storage::disk('public')->assertExists($photo->photo_path);

    $this->get('/')
        ->assertOk()
        ->assertSee($photo->url());
});
