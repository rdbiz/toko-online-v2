<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardSettingController extends Controller
{
    public function shop()
    {
        $user = Auth::user();
        $categories = Category::select('id','name')->get();
        return view('pages.dashboard_admin.setting.shop',compact('user','categories'));
    }

    public function account()
    {
        $user = Auth::user();
        return view('pages.dashboard_admin.setting.account',compact('user'));
    }

    public function update(Request $request, $redirect)
    {
        $data = $request->all();
        $user = Auth::user();

        $user->update($data);

        return redirect()->route($redirect);
    }
}
