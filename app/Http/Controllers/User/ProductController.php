<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;

class ProductController extends Controller
{

    public function index()
    {
        
        $products = Product::where('is_active', 1)
            ->with('category')
            ->latest()
            ->take(3) // hanya 6 produk
            ->get();

        return view('welcome', compact('products'));
    }

    // HALAMAN KATALOG (semua produk)
    public function allProducts()
    {
        $products = Product::where('is_active', 1)
            ->with('category')
            ->latest()
            ->get();

        return view('user.katalog', compact('products'));
    }
}
