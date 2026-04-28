<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index() {
        $products = Product::all();
        return view('product_list', compact('products'));
    }

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:1',
            'description' => 'nullable|string'
        ]);
        
        Product::create($request->all());
        return redirect('/products')->with('success', 'Product added successfully');
    }

    public function edit($id) {
        $product = Product::find($id);
        return view('product_edit', compact('product'));
    }

    public function update(Request $request, $id) {
        $product = Product::find($id);
        $product->update($request->all());

        return redirect('/products');
    }

    public function destroy($id) {
        $product = Product::find($id);
        $product->delete();

        return redirect('/products');
    }
}
