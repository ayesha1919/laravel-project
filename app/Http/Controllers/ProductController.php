<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products', compact('products'));
    }

    public function create()
    {
        return view('productsdone');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required',
            'product_revision' => 'required',
            'manufacturing_number' => 'required',
        ]);

        // Generate 10 digit unique product_id (e.g. random + timestamp last 10)
        $product_id = substr(uniqid(rand(), true), -10);

        Product::create([
            'product_id' => $product_id,
            'product_code' => $request->product_code,
            'product_revision' => $request->product_revision,
            'manufacturing_number' => $request->manufacturing_number,
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }
}
