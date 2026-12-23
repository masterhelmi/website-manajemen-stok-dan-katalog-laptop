<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::query()
            ->with('category', 'primaryPhoto', 'photos')
            ->when(request('search'), fn ($q, $v) => $q->search($v))
            ->when(request('category'), fn ($q, $v) => $q->byCategory($v))
            ->when(request('status'), fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(12);

        return view('catalog.index', compact('categories', 'products'));
    }

    public function show(Product $product)
    {
        $product->load('category', 'photos', 'primaryPhoto');
        return view('catalog.show', compact('product'));
    }
}
