<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{ 
$fj_product = Product::whereIn('category', ['juices','Vegetable','fruit'])
    ->take(30)
    ->get();

$j_product = $fj_product->where('category', 'juices')->take(30);

    $n_product=Product::inRandomOrder()->take(6)->get();

    $most_popullar=Product::orderBy('category','desc')->take(6)->get();

    // Best sellers mahsulotlarni olish
    $best_sellers = Product::inRandomOrder()->take(10)->get();
    
    $query = Product::query();

    if($request->has('search') && $request->search !== ''){
        $search = $request->search;
        $query->where(function($q) use ($search){
            $q->orWhere('name', 'like', "%$search%")
              ->orWhere('id', 'like', "%$search%")
              ->orWhere('price', 'like', "%$search%")
              ->orWhere('brand', 'like' , "%$search%")
              ->orWhere('category', 'like' , "%$search%")
              ->orWhere('popularity', 'like', "%$search%" )
              ->orWhere('description', 'like' , "%$search%");
        });
    }

    $products = $query->paginate(5)->withQueryString();

    // compact ichiga $best_sellers ni qo'shish shart!
    return view('admin.tables', compact('products', 'best_sellers','most_popullar', 'n_product','fj_product','j_product'));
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

        if($request->hasFile('image')){
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
        }

        Product::create([ 
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $imageName,
            'brand'       => $request->brand,
            'category'    => $request->category,
            'popularity'  => $request->popularity,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Data added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product = Product::findOrFail($id);
        $product->increament('popularity');
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product     $product)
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

       if($request->hasFile('image')){
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads/products'), $imageName);
        $product->image = $imageName;
    }

    // 3. Boshqa ma’lumotlarni yangilash
    $product->name        = $request->name;
    $product->description = $request->description;
    $product->price       = $request->price;
    $product->brand       = $request->brand;
    $product->category    = $request->category;
    $product->popularity  = $request->popularity;

    // 4. Saqlash
    $product->save();

    // 5. Redirect
    return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
        unlink(public_path('uploads/products/' . $product->image));
        }
        $product->delete();
    return redirect()->route('admin.products.index')->with('success','o\'chirildi');
    }
}
