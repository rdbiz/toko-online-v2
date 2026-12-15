<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransactionDetail;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $transactions = TransactionDetail::with(['transaction.user','product.galleryProduct'])->whereHas('product',function($product) {
            $product->where('user_id',Auth::user()->id);
        });

        $transaction_count = $transactions->count();
        $transaction_data = $transactions->get();

        // dd($transaction_count);
        // dd($transaction_data);

        // dd($transactions->toSql());

        $revenue = $transactions->get()->reduce(function($carry,$item) {
            return $carry + $item->price;
        });

        $customer = User::count();

        return view('pages.dashboard_admin.dashboard',compact('transaction_count','transaction_data','revenue','customer'));
    }
}
