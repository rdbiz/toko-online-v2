<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $query = Category::query();

        if(request()->ajax())
        {
            if(request()->query('category_status') == 'trash')
            {
                $query = Category::onlyTrashed();
            }
            else
            {
                $query = Category::select('id','name','photo','slug')->orderBy('order','asc');
            }

            return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action',function($item) {
                    $items = [
                        ['label' => 'Edit', 'url' => route('category.edit',['category' => $item->id])],
                        ['type' => 'form','label' => 'Trash','url' => route('category.destroy',['category' => $item->id])]
                    ];

                    if(request()->query('category_status') == 'trash')
                    {
                        $items = [
                            ['label' => 'Recovery'],
                            ['label' => 'Permanent Delete','data-id' => $item->id, 'class' => 'delete-category text-danger']
                        ];
                    }

                    return $this->renderCustomDropdown($items, 'Aksi');

                    // $button = '
                    //     <div class="btn-group">
                    //         <div class="dropdown">
                    //             <button class="btn btn-primary dropdown-toggle mr-1 mb-1" type="button" data-toggle="dropdown">
                    //                 Aksi
                    //             </button>
                    //             <div class="dropdown-menu">
                    //                 <a class="dropdown-item" href="'.route('category.edit',['category' => $item->id]).'">Edit</a>
                    //                 <form action="'.route('category.destroy',['category' => $item->id]).'" method="POST">
                    //                 '.method_field('delete').csrf_field().'
                    //                     <button type="submit" class="text-danger dropdown-item">
                    //                         Hapus
                    //                     </button>
                    //                 </form>
                    //             </div>
                    //         </div>
                    //     </div>
                    // ';
                    // return $button;
                })
                ->editColumn('photo',function($item) {
                    return $item->photo ? '<img src="'.Storage::url($item->photo).'" style="max-height: 40px;"/>' : '';
                })
                ->rawColumns(['action','photo'])
                ->toJson();
        }
        return view('pages.super_admin.category.index');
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
        return view('pages.super_admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryRequest $request)
    {
        //
        $data = $request->all();

        $data['slug'] = Str::slug($request->name,'-');
        $data['photo'] = $request->file('photo')->store('assets/category','public');
        $data['order'] = !empty($request->order) ? $request->order : Category::max('order') + 1;

        Category::create($data);

        return redirect()->route('category.index')->with('pesan',"Penambahan Category Data {$data['name']} Berhasil");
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
        $category = Category::findOrFail($id);

        return view('pages.super_admin.category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryRequest $request, $id)
    {
        $data = $request->all();
        $category = Category::findorFail($id);
        
        $data['slug'] = Str::slug($request->name,'-');
        $data['order'] = !empty($request->order) ? $request->order : Category::max('order') + 1;

        // dump('/storage/'.$category->photo);
        // dump(Storage::url($category->photo));
        // dump(Storage::disk('public')->exists($category->photo));
        // dd(Storage::disk('local')->exists('public/'.$category->photo));

        if(!empty($request->file('photo')) AND ($category->photo != $request->file('photo')))
        {
            if(Storage::disk('public')->exists($category->photo))
            {
                Storage::disk('public')->delete($category->photo);
            }

            $data['photo'] = $request->file('photo')->store('assets/category','public');
        }

        $category->update($data);

        return redirect()->route('category.edit',['category' => $category->id])->with('pesan','Update Kategori '.$category->name.' Berhasil');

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
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index');
    }

    public function forceDestroy($id)
    {
        $category = DB::table('categories')->where('id',$id)->first();
        
        if($category)
        {
            if($category->photo AND Storage::disk('public')->exists($category->photo))
            {
                Storage::disk('public')->delete($category->photo);
            }

            DB::table('categories')->where('id',$id)->delete();

            return response()->json([
                'result' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        }
        else
        {
            return response()->json([
                'result' => false,
                'message' => 'Category not found',
                'data' => $category,
                'id' => $id
            ]);
        }

        // return redirect()->route('category.index');
    }
}
