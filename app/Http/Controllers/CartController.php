<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function addToCart($id){
        $product=Product::findOrFail($id);
        $product->increment('popularity',5);
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            $cart[$id]['quantity']++;
        }else{
            $cart[$id]=[
                "name"=>$product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }
    session()->put('cart',$cart);
    return redirect()->back()->with('success','Mahsulot savatga qo\'shildi!');

    }

    public function removeFromCart($id){
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart',$cart);
        }
        return redirect()->back()->with('success','Mahsulot savatdan olib tashlandi!');

    }
}
