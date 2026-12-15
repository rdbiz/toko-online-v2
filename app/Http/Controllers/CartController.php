<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    //
    public function index()
    {
        $carts = Cart::with(['product.galleryProduct','user'])->where('user_id',Auth::user()->id)->get();
        // dd($carts->where('id',1)->first()->product->galleryProduct->first()->photo);
        return view('pages.cart',compact('carts'));
    }

    public function delete(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);

        $cart->delete();

        return redirect()->route('cart');
    }

    public function success()
    {
        return view('pages.success');
    }
}
