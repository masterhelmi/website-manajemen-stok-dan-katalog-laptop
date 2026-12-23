<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $mutations = StockMutation::with(['product', 'user'])->latest()->paginate(20);
        $products = Product::all();
        return view('admin.stock.index', compact('mutations', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $validated['user_id'] = $request->user()->id;

        $updated = DB::transaction(function () use ($validated) {
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);

            if ($validated['type'] === 'out' && $product->stock < $validated['quantity']) {
                return false;
            }

            StockMutation::create($validated);

            if ($validated['type'] === 'in') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }

            $product->refresh();
            $status = $product->stock > 0
                ? 'available'
                : ($product->orders()->where('status', 'booked')->exists() ? 'booked' : 'sold');

            $product->update(['status' => $status]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        return redirect()->route('admin.stock.index')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
