<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // view products
        $products=Product::all();
        return view('products.all_products',compact('products'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //create product form view
        return view('products.create_product');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'original_price' => 'required|numeric',
        'current_price' => 'required|numeric',
        'stock' => 'required|integer',
        'category' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
    }

    Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'original_price' => $request->original_price,
        'current_price' => $request->current_price,
        'stock' => $request->stock,
        'category' => $request->category,
        'image' => $imagePath
    ]);

    return redirect()->back()->with('success', 'Product created successfully');
}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
