<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $stores = \App\Models\Store::all();
        return view('products.create', compact('stores'));
    }

    public function store(Request $request)
    {
        $product = Product::create([
        'name' => $request->name,
        'price' => $request->price,
        'description' => $request->description,
        ]);

        \App\Models\Stock::create([
            'product_id' => $product->id,
            'store_id'   => $request->store_id,
            'quantity'   => $request->quantity,
        ]);

        return redirect('/products');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        $product->stocks()->update([
            'quantity' => $request->quantity
        ]);

        return redirect('/products');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect('/products');
    }    
}