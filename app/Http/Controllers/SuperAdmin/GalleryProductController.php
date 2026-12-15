<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\GalleryProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Requests\GalleryProductRequest;
use App\Models\Product;

class GalleryProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(request()->ajax())
        {
            if(request()->query('gallery-product_status') == 'trash')
            {
                $query = GalleryProduct::with('product')->onlyTrashed();
            }
            else
            {
                $query = GalleryProduct::with('product')->select('id','product_id','photo');
            }

            return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('photo',function($item) {
                return $item->photo ? '<img src="'.Storage::url($item->photo).'" style="max-height: 80px;"/>' : '';
            })
            ->addColumn('action',function($item) {
                    $items = [
                        ['label' => 'Edit', 'url' => route('gallery-product.edit',['gallery_product' => $item->id])],
                        ['type' => 'form','label' => 'Trash','url' => route('gallery-product.destroy',['gallery_product' => $item->id])]
                    ];

                    if(request()->query('gallery-product_status') == 'trash')
                    {
                        $items = [
                            ['label' => 'Recovery'],
                            ['label' => 'Permanent Delete','data-id' => $item->id, 'class' => 'delete-gallery-product text-danger']
                        ];
                    }

                    return $this->renderCustomDropdown($items, 'Aksi');

            })
            ->rawColumns(['action','photo'])
            ->toJson();
        }
        return view('pages.super_admin.gallery-product.index');
    }

    private function renderCustomDropdown(array $items, $buttonText)
    {
        $menuHtml = '';

        foreach($items as $item)
        {
            if(isset($item['type']) && ($item['type'] == 'form'))
            {
                $menuHtml .= '
                    <form action="'.$item['url'].'" method="POST">
                        '.method_field('delete').''.csrf_field().'
                        <button type="submit" class="text-danger dropdown-item">
                            '.$item['label'].'
                        </button>
                    </form>
                ';
            }
            else
            {
                $menuHtml .= '<a class="dropdown-item '.($item['class'] ?? '').'" href="'.($item['url'] ?? '#').'"'.(isset($item['data-id']) ? 'data-id='.$item['data-id'] : '').'>'.$item['label'].'</a>';
            }
        }
        
        return '
            <div class="btn-group">
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle mr-1 mb-1" type="button" data-toggle="dropdown">
                        ' . htmlspecialchars($buttonText) . '
                    </button>
                    <div class="dropdown-menu">
                        '.$menuHtml.'
                    </div>
                </div>
            </div>
        ';
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $products = Product::select('id','name')->get();
        
        return view('pages.super_admin.gallery-product.create',compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(GalleryProductRequest $request)
    {
        $this->validate($request, [
            'photo' => 'required|image',
        ]);

        $data = $request->except('_token');

        $data['photo'] = $request->file('photo')->store('assets/product','public');

        // dd($data);

        $gallery_product = GalleryProduct::create($data);

        return redirect()->route('gallery-product.index')->with('pesan',"Penambahan Gallery Product Data {$gallery_product->product->name} Berhasil");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $galleryproduct = GalleryProduct::findOrFail($id);

        $products = Product::select('id','name')->get();

        return view('pages.super_admin.gallery-product.edit',compact('galleryproduct','products'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(GalleryProductRequest $request, $id)
    {
        $galleryproduct = GalleryProduct::findorFail($id);

        $data = $request->all();
        
        if(!empty($request->file('photo')) AND ($galleryproduct->photo != $request->file('photo')))
        {
            if(Storage::disk('public')->exists($galleryproduct->photo))
            {
                Storage::disk('public')->delete($galleryproduct->photo);
            }

            $data['photo'] = $request->file('photo')->store('assets/product','public');
        }
        
        $galleryproduct->update($data);

        return redirect()->route('gallery-product.edit',['gallery_product' => $galleryproduct->id])->with('pesan','Update Kategori '.$galleryproduct->name.' Berhasil');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $galleryproduct = GalleryProduct::findOrFail($id);
        $galleryproduct->delete();

        return redirect()->route('gallery-product.index');
    }

    public function forceDestroy($id)
    {
        $galleryproduct = DB::table('product_galleries')->where('id',$id)->first();
        
        if($galleryproduct)
        {
            if($galleryproduct->photo AND Storage::disk('public')->exists($galleryproduct->photo))
            {
                Storage::disk('public')->delete($galleryproduct->photo);
            }

            DB::table('product_galleries')->where('id',$id)->delete();

            return response()->json([
                'result' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        }
        else
        {
            return response()->json([
                'result' => false,
                'message' => 'GalleryProduct not found',
                'data' => $galleryproduct,
                'id' => $id
            ]);
        }
    }
}
