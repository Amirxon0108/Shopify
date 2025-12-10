<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Products::query();

        if($request->has('search') && $request->search !== ''){
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(5)->withQueryString();

        return view('admin.tables', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
        return view('admin.products.create');
    }

    // store - product qo'shish
    public function store(Request $request)
    {
        
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric',
            'brand'       => 'required|string',
            'category'    => 'required|string',
            'popularity'  => 'nullable|numeric|min:0|max:100',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageName = null;

        // Agar rasm yuklangan bo‘lsa saqlaymiz
        if($request->hasFile('image')){
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
        }

        // Bazaga yozish
        Products::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $imageName,
            'brand'       => $request->brand,
            'category'    => $request->category,
            'popularity'  => $request->popularity,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Products $products)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $products)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $products)
    {
        //
    }
}
