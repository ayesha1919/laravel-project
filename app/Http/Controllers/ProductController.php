<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // List products
    public function index()
    {
        $products = Product::orderBy('id', 'asc')->get();
        return view('productlist', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('addproduct');
    }

    // Store product
    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required',
            'product_revision' => 'required',
            'manufacturing_number' => 'required',
            'product_type' => 'required',
            // 'testing_type' => 'required',
            'remarks' => 'nullable',
        ]);

        $combined = $request->product_code . $request->product_revision . $request->manufacturing_number;
        $product_id = str_pad(substr($combined, 0, 10), 10, '0');

        Product::create([
            'product_id' => $product_id,
            'product_code' => $request->product_code,
            'product_revision' => $request->product_revision,
            'manufacturing_number' => $request->manufacturing_number,
            'product_type' => $request->product_type,
            // 'testing_type' => $request->testing_type,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    // ✏️ Show edit form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('editproduct', compact('product'));
    }

    // 🔄 Update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_code' => 'required',
            'product_revision' => 'required',
            'manufacturing_number' => 'required',
            'product_type' => 'required',
            // 'testing_type' => 'required',
            'remarks' => 'nullable',
        ]);

        $product = Product::findOrFail($id);

        $combined = $request->product_code . $request->product_revision . $request->manufacturing_number;
        $product_id = str_pad(substr($combined, 0, 10), 10, '0');

        $product->update([
            'product_id' => $product_id,
            'product_code' => $request->product_code,
            'product_revision' => $request->product_revision,
            'manufacturing_number' => $request->manufacturing_number,
            'product_type' => $request->product_type,
            // 'testing_type' => $request->testing_type,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    // 🗑️ Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
