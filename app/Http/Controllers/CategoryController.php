<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Show category page
     * 
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() 
    {
        $categories = Category::select('name','photo','slug')->get();
        $products = Product::with('galleryProduct')->select('id','name','price','slug')->paginate(32);

        return view('pages.category',compact('categories','products'));
    }

    public function detail($id)
    {
        dd($id);
    }
}
