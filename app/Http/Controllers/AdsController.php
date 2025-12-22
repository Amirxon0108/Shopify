<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use Illuminate\Http\Request;

class AdsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function home(){
    //       $sliderAds = Ads::where('position', 'home_slider')->get();

    // $block2Ad = Ads::where('position', 'home_block_2')->first();

    // $block3Ad = Ads::where('position', 'home_block_3')->first();
    // $block3Ad = Ads::where('position', 'home_block_4')->first();
    // $block3Ad = Ads::where('position', 'home_block_5')->first();

    // return view('home', compact(
    //     'sliderAds',
    //     'block2Ad',
    //     'block3Ad',
    //     'block4Ad',
    //     'block5Ad'
    // ));
    // }

    public function index()
    {
        // 2 ta reklama 
        $r_ad=Ads::where('position','reklama')->latest()->take(2)->get();
        $query = Ads::query();
        $ads = $query->paginate(6)->withQueryString();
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
            'position' => 'required|string|max:255',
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
            'position'=> $request->position,
            'description' => $request->description,
            'image' => $imageName,
            'discount' => $request->discount
        ]);
        return redirect()->route('admin.ads.create')->with('success', 'Added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ads $ad)
    {
        return view('admin.ads.show', compact('ad'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ads $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ads $ad)
    {
         $request->validate([
        'name'        => 'required|string|max:255',
        'position'    => 'required|string|max:255',
        'description' => 'required|string',
        'discount'    => 'required|string',
        'image'       => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
    ]);

    // Agar yangi rasm yuklansa
    if ($request->hasFile('image')) {

        // eski rasmni o‘chirish (agar bor bo‘lsa)
        if ($ad->image && file_exists(public_path('uploads/ads/' . $ad->image))) {
            unlink(public_path('uploads/ads/' . $ad->image));
        }

        // yangi rasmni saqlash
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/ads'), $imageName);

        $ad->image = $imageName;
    }

    // qolgan ma’lumotlarni yangilash
    $ad->update([
        'name'        => $request->name,
        'position'    => $request->position,
        'description' => $request->description,
        'discount'    => $request->discount,
    ]);

    return redirect()
        ->route('admin.ads.index')
        ->with('success', 'Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ads $ad)
    {
        if($ad->image && file_exists(public_path('uploads/ads/'. $ad->image))){
            unlink(public_path('uploads/ads/'.$ad->image));
        }
        $ad->delete();
        return redirect()->route('admin.ads.index')->with('success', 'deleleted successfully');
    }
}
