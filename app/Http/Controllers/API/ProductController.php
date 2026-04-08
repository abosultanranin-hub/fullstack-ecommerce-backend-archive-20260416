<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // جلب كل المنتجات
    public function index()
    {
        return response()->json([
            'products' => Products::with('category')->get(),
        ]);
    }

    // جلب منتج واحد
    public function show(Products $product)
    {
        return response()->json([
            'product' => $product,
        ]);
    }

    // إضافة منتج
    public function store(Request $request)
    {
        $product = Products::create([
            'name'  => $request->name,
            'price' => $request->price,
        ]);

        return response()->json([
            'message' => 'Product created',
            'product' => $product,
        ]);
    }
}
