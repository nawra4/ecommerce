<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Ambil data produk dari API eksternal
        $response = Http::get('https://api.escuelajs.co/api/v1/products');
        $products = $response->json();

        // kirim data ke view
        return view('screens.landing', compact('products'));
    }

    public function products(Request $request)
    {
        // Ambil semua produk
        $response = Http::get('https://api.escuelajs.co/api/v1/products');
        $products = $response->json();

        // Search
        if ($request->has('search') && $request->search != '') {
            $products = collect($products)->filter(function ($item) use ($request) {
                return stripos($item['title'], $request->search) !== false;
            })->values()->all();
        }

        return view('screens.products', compact('products'));
    }
}
