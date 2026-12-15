<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Requests\UserRequest;

class UserController extends Controller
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
            if(request()->query('user_status') == 'trash')
            {
                $query = User::onlyTrashed();
            }
            else
            {
                $query = User::select('id','name','email','roles');
            }

            return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action',function($item) {
                    $items = [
                        ['label' => 'Edit', 'url' => route('user.edit',['user' => $item->id])],
                        ['type' => 'form','label' => 'Trash','url' => route('user.destroy',['user' => $item->id])]
                    ];

                    if(request()->query('user_status') == 'trash')
                    {
                        $items = [
                            ['label' => 'Recovery'],
                            ['label' => 'Permanent Delete','data-id' => $item->id, 'class' => 'delete-user text-danger']
                        ];
                    }

                    return $this->renderCustomDropdown($items, 'Aksi');

                })
                ->rawColumns(['action'])
                ->toJson();
        }
        return view('pages.super_admin.user.index');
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
        return view('pages.super_admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        //
        if($request->password)
        {
            $this->validate($request, [
                'password' => 'required|string|min:6|confirmed',
            ]);
        }

        $data = $request->all();

        $data['password'] = bcrypt($request->password);
        // $data['password'] = Hash::make($request->password);

        User::create($data);

        return redirect()->route('user.index')->with('pesan',"Penambahan User Data {$data['name']} Berhasil");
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
        $user = User::findOrFail($id);

        return view('pages.super_admin.user.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, $id)
    {
        if(!empty($request->password))
        {
            $request->merge([
                'password' => bcrypt($request->password)
            ])->all();
        }
        else
        {
            unset($request['password']);
        }

        $data = $request->except('password_confirmation');

        $user = User::findorFail($id);
        
        $user->update($data);

        return redirect()->route('user.edit',['user' => $user->id])->with('pesan','Update Kategori '.$user->name.' Berhasil');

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
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index');
    }

    public function forceDestroy($id)
    {
        $user = DB::table('users')->where('id',$id)->first();
        
        if($user)
        {
            DB::table('users')->where('id',$id)->delete();

            return response()->json([
                'result' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        }
        else
        {
            return response()->json([
                'result' => false,
                'message' => 'User not found',
                'data' => $user,
                'id' => $id
            ]);
        }
    }
}
