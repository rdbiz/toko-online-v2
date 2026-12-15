<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DashboardProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['galleryProduct','category'])->where('user_id',Auth::user()->id)->get();
        return view('pages.dashboard_admin.product.index',compact('products'));
    }

    public function detail($id)
    {
        $product = Product::with(['category','user','galleryProduct'])->findOrFail($id);
        $categories = Category::select('id','name')->get();

        return view('pages.dashboard_admin.product.detail',compact('product','categories'));
    }

    public function create()
    {
        $categories = Category::select('id','name')->get();

        return view('pages.dashboard_admin.product.create',compact('categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        
        $product->update($data);

        return redirect()->route('dashboard-product')->with('pesan',"Update Product $product->name Berhasil");
    }

    public function updateGallery(Request $request, $id)
    {
        $gallery_product = GalleryProduct::findOrFail($id);

        $data = $request->all();

        if(!empty($request->file('photo')) AND ($request->file('photo') != $gallery_product->photo))
        {
            if(Storage::disk('public')->exists($gallery_product->photo))
            {
                Storage::disk('public')->delete($gallery_product->photo);
            }

            $data['photo'] = $request->file('photo')->store('assets/product','public');
        }

        GalleryProduct::update($data);
        
        return redirect()->route('dashboard-product');
    }

    public function uploadGallery(Request $request)
    {
        if($request->hasFile('photo'))
        {
            $request->validate([
                'photo' => 'required|file|image'
            ]);

            $data = $request->all();
            $data['photo'] = $request->file('photo')->store('assets/product','public');

            $gallery_product = GalleryProduct::create($data);

            return redirect()->route('dashboard-product-detail',['id' => $request->product_id])->with('pesan',"Penambahan gallery product data {$gallery_product->product->name} Berhasil");
        }
    }

    public function deleteGallery(Request $request, $id)
    {
        $product_gallery = DB::table('product_galleries')->where('id',$id)->first();

        if($product_gallery)
        {
            if($product_gallery->photo AND Storage::disk('public')->exists($product_gallery->photo))
            {
                Storage::disk('public')->delete($product_gallery->photo);                
            }

            DB::table('product_galleries')->where('id',$id)->delete();
        }

        return redirect()->route('dashboard-product-detail',['id' => $product_gallery->product_id]);
    }

}
