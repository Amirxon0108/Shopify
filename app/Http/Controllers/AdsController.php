<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use Illuminate\Http\Request;

class AdsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Ads::query();
        $ads = $query->paginate(1)->withQueryString();
        return view('admin.ads.index', compact('ads')); 
    }

    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.ads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,webp,jpeg|max:2048',
            'discount' => 'required|string'
        ]);

        $imageName =null;

        if($request->hasFile('image')){
            $imageName=time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/ads'), $imageName);  
        }
        Ads::create([
            'name'=> $request->name,
            'description' => $request->description,
            'image' => $request->image,
            'discount' => $request->discount
        ]);
        return redirect()->route('admin.ads.create')->with('success', 'Added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ads $ads)
    {
        return view('admin.ads.show', compact('ads'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ads $ads)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ads $ads)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ads $ads)
    {
        $ads->delete();
        return redirect()->route('admin.ads.index')->with('success', 'deleleted successfully');
    }
}
