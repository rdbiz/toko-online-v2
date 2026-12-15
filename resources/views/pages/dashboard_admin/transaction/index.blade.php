@extends('layouts.dashboard')

@section('title','Admin Dashboard - Transaction')

@section('TransactionMenu','active')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">Transactions</h2>
            <p class="dashboard-subtitle">
                Big result start from the small one
            </p>
        </div>
        <div class="dashboard-content">
            <div class="row">
                <div class="col-12 mt-2">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Sell Product</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Buy Product</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            @foreach($sellTransactions as $sell)
                            <a href="{{route('dashboard-transaction-detail',['id' => $sell->id])}}" class="card card-list">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-1">
                                            <div style="max-width: 90px;">
                                                <img src="{{Storage::url($sell->product->galleryProduct->first()->photo ?? '')}}" alt="" class="w-100">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            {{$sell->product->name}}
                                        </div>
                                        <div class="col-md-3">
                                            {{$sell->product->user->store_name}}
                                        </div>
                                        <div class="col-md-3">
                                            {{\Carbon\Carbon::parse($sell->createad_at)->isoFormat('D MMMM, YYYY')}}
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
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            @foreach($buyTransactions as $buy)
                            <a href="{{route('dashboard-transaction-detail',['id' => $buy->id])}}" class="card card-list">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-1">
                                            <div style="max-width: 90px;">
                                                <img src="{{Storage::url($buy->product->galleryProduct->first()->photo ?? '')}}" alt="" class="w-100">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            {{$buy->product->name}}
                                        </div>
                                        <div class="col-md-3">
                                            {{-- $buy->transaction->user->name --}}
                                            {{$buy->product->user->store_name}}
                                        </div>
                                        <div class="col-md-3">
                                            {{\Carbon\Carbon::parse($buy->createad_at)->isoFormat('D MMMM, YYYY')}}
                                        </div>
                                        <div class="col-md-1 d-none d-md-block">
                                            <img src="/images/dashboard-arrow-right.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection