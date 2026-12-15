<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class DetailController extends Controller
{
    public function index(Request $request, $id) 
    {
        $product = Product::with(['galleryProduct','user'])->where('slug',$id)->firstOrFail();

        return view('pages.detail',compact('product'));
    }

    public function add(Request $request, $id)
    {
        $request->merge([
            'product_id' => (int) $id,
            'user_id' => Auth::user()->id
        ]);

        Cart::create($request->all());

        return redirect()->route('cart');
    }
}
