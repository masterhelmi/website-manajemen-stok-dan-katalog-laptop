<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $maxPosition = $product->photos()->max('position') ?? -1;
        $hasPrimary = $product->photos()->where('is_primary', true)->exists();

        foreach ($request->file('photos') as $file) {
            $path = $file->store('products/' . $product->id, 'public');
            $maxPosition++;

            $product->photos()->create([
                'photo_path' => $path,
                'is_primary' => ! $hasPrimary,
                'position' => $maxPosition,
            ]);
            $hasPrimary = true;
        }

        return back()->with('success', 'Foto berhasil ditambahkan.');
    }

    public function setPrimary(ProductPhoto $photo)
    {
        $product = $photo->product;

        $product->photos()->update(['is_primary' => false]);

        $photo->update(['is_primary' => true]);

        return back()->with('success', 'Foto utama berhasil diubah.');
    }

    public function destroy(ProductPhoto $photo)
    {
        Storage::disk('public')->delete($photo->photo_path);

        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
