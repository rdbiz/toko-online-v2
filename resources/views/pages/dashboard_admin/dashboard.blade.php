@extends('layouts.dashboard')
@section('title','Store Dashboard')
@section('DashboardMenu','active')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">Dashboard</h2>
            <p class="dashboard-subtitle">
                Look what you have made today
            </p>
        </div>
        <div class="dashboard-content">
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="dashboard-card-title">
                                Customer
                            </div>
                            <div class="dashboard-card-subtitle">{{number_format($customer,0,'.',',')}}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="dashboard-card-title">
                                Revenue
                            </div>
                            <div class="dashboard-card-subtitle">${{number_format($revenue,0,'.',',')}}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="dashboard-card-title">
                                Transaction
                            </div>
                            <div class="dashboard-card-subtitle">{{number_format($transaction_count,0,'.',',')}}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 mt-2">
                    <h5 class="mb-3">Recent Transactions</h5>
                    @foreach($transaction_data as $transaction)
                    <a href="/dashboard-transactions-details.html" class="card card-list">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-1">
                                    <div style="max-width: 90px;">
                                        <img src="{{Storage::url($transaction->product->galleryProduct->first()->photo ?? '')}}" alt="" class="w-100">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    {{$transaction->product->name}}
                                </div>
                                <div class="col-md-3">
                                    {{$transaction->transaction->user->name}}
                                </div>
                                <div class="col-md-3">
                                    {{\Carbon\Carbon::parse($transaction->createad_at)->isoFormat('D MMMM, YYYY')}}
                                </div>
                                <div class="col-md-1 d-none d-md-block">
                                    <img src="/images/dashboard-arrow-right.svg" alt="">
                                </div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                    {{--
                    <a href="/dashboard-transactions-details.html" class="card card-list">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-1">
                                    <div style="max-width: 90px;">
                                        <img src="/images/products-orange-bogotta.jpg" alt="" class="w-100">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    LeBrone X
                                </div>
                                <div class="col-md-3">
                                    Masayoshi
                                </div>
                                <div class="col-md-3">
                                    11 Januari, 2020
                                </div>
                                <div class="col-md-1 d-none d-md-block">
                                    <img src="/images/dashboard-arrow-right.svg" alt="">
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="/dashboard-transactions-details.html" class="card card-list">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-1">
                                    <div style="max-width: 90px;">
                                        <img src="/images/products-sofa-ternyaman.jpg" alt="" class="w-100">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    Soffa Lembutte
                                </div>
                                <div class="col-md-3">
                                    Shayna
                                </div>
                                <div class="col-md-3">
                                    11 Januari, 2020
                                </div>
                                <div class="col-md-1 d-none d-md-block">
                                    <img src="/images/dashboard-arrow-right.svg" alt="">
                                </div>
                            </div>
                        </div>
                    </a>
                    --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection