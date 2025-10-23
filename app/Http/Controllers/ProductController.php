<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //
    public function Index() {
        $products = Product::all();
        return view('products', compact('products'));   
    }

    public function Store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric',
            'Stock_quantity' => 'required|numeric',
            'Description' => 'required|string|max:255',
        ]);
        try {
            $product = Product::create($request->all());
            return redirect()->route('products.index');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error', 'Failed to create product');
        }
    }

    public function getProduct() {
        $products = Product::all();
        return response()->json($products);
    }
}
