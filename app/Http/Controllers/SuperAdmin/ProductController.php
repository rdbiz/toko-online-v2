<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\User;

class ProductController extends Controller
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
            if(request()->query('product_status') == 'trash')
            {
                $query = Product::onlyTrashed();
            }
            else
            {
                $query = Product::with(['user','category'])->select('id','user_id','name','categories_id','price');
            }

            return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('pemilik',function($item) {
                return $item->user->name;
            })
            ->addColumn('kategori',function($item) {
                return $item->category->name;
            })
            ->addColumn('action',function($item) {
                    $items = [
                        ['label' => 'Edit', 'url' => route('product.edit',['product' => $item->id])],
                        ['type' => 'form','label' => 'Trash','url' => route('product.destroy',['product' => $item->id])]
                    ];

                    if(request()->query('product_status') == 'trash')
                    {
                        $items = [
                            ['label' => 'Recovery'],
                            ['label' => 'Permanent Delete','data-id' => $item->id, 'class' => 'delete-product text-danger']
                        ];
                    }

                    return $this->renderCustomDropdown($items, 'Aksi');

                })
                ->rawColumns(['action','pemilik'])
                ->toJson();
        }
        return view('pages.super_admin.product.index');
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
        $users = User::select('id','name')->get();
        $categories = Category::select('id','name')->get();
        return view('pages.super_admin.product.create',compact('users','categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        //
        $data = $request->all();

        $data['slug'] = Str::slug($request->name,'-');

        Product::create($data);

        return redirect()->route('product.index')->with('pesan',"Penambahan Product Data {$data['name']} Berhasil");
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
        $product = Product::findOrFail($id);

        $users = User::select('id','name')->get();
        $categories = Category::select('id','name')->get();

        return view('pages.super_admin.product.edit',compact('product','users','categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, $id)
    {
        $product = Product::findorFail($id);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name,'-');
        
        $product->update($data);

        return redirect()->route('product.edit',['product' => $product->id])->with('pesan','Update Kategori '.$product->name.' Berhasil');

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
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('product.index');
    }

    public function forceDestroy($id)
    {
        $product = DB::table('products')->where('id',$id)->first();
        
        if($product)
        {
            DB::table('products')->where('id',$id)->delete();

            return response()->json([
                'result' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        }
        else
        {
            return response()->json([
                'result' => false,
                'message' => 'Product not found',
                'data' => $product,
                'id' => $id
            ]);
        }
    }
}
