<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller as ControllersController;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends ControllersController
{
    /**
     * 
     */
    public function index()
    {
        return view('products.index');
    }

    public function apiData()
    {
        $products = \App\Models\Product::latest()->get();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2084',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        Product::create($validatedData);

        return redirect()->route('products.index')->with('success','Product created succesfully');
    }
}
