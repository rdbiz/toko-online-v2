<?php

namespace App\Http\Controllers;

use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardTransactionController extends Controller
{
    public function index()
    {
        $sellTransactions = TransactionDetail::with(['transaction.user','product.galleryProduct'])->whereHas('product',function($product){
            $product->where('user_id',Auth::user()->id);
        })->get();

        // dd($sellTransactions->first()->product->user->name);

        $buyTransactions = TransactionDetail::with(['transaction.user','product.galleryProduct'])->whereHas('transaction',function($transaction){
            $transaction->where('user_id',Auth::user()->id);
        })->get();

        // dd($buyTransactions);

        return view('pages.dashboard_admin.transaction.index',compact('sellTransactions','buyTransactions'));
    }

    public function detail(Request $request, $id)
    {
        $transaction = TransactionDetail::with(['transaction.user','product.galleryProduct'])->findOrFail($id);

        return view('pages.dashboard_admin.transaction.detail',compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();

        $item = TransactionDetail::findOrFail($id);

        $item->update($data);

        return redirect()->route('dashboard-transaction-detail',['id' => $id]);
    }
}
