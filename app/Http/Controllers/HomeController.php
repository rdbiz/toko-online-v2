<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // return view('home');
        $categories = Category::select('name','photo','slug')->take(6)->get();
        $products = Product::with('galleryProduct')->select('id','name','price','slug')->take(8)->get();
        // dd($products->where('id',1)->first()->galleryProduct);
        return view('pages.home',compact('categories','products'));
    }
}
