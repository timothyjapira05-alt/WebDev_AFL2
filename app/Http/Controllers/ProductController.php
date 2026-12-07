<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Fitur Pencarian (Search)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('ingredients', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Fitur Pagination (1 produk per halaman agar pagination aktif untuk 3 produk asli)
        // withQueryString() memastikan query string (seperti ?search=...) tetap tersimpan saat berganti halaman
        $products = $query->orderBy('id', 'asc')
            ->paginate(1)
            ->withQueryString();

        return view('products', compact('products'));
    }
    public function show(Product $product)
    {
        // Mengambil produk rekomendasi lainnya selain produk yang sedang dibuka
        $relatedProducts = Product::where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
