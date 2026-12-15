@extends('layouts.dashboard')
@section('title','Admin Dashboard - Product')
@section('ProductMenu','active')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">My Products</h2>
            <p class="dashboard-subtitle">
                Manage it well and get money
            </p>
        </div>
        <div class="dashboard-content">
            <div class="row">
                <div class="col-12">
                    <a href="{{route('dashboard-product-create')}}" class="btn btn-success">Add New Product</a>
                </div>
            </div>
            @if(session()->has('pesan'))
                <div class="alert alert-success mt-4">
                    {{session()->get('pesan')}}
                </div>
            @endif
            <div class="row mt-4">
                @foreach($products as $product)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{route('dashboard-product-detail',['id' => $product->id])}}" class="card card-dashboard-product d-block">
                        <div class="card-body">
                            <img src="{{Storage::url($product->galleryProduct->first()->photo ?? '')}}" alt="" class="w-100 mb-2">
                            <div class="product-title">{{$product->name}}</div>
                            <div class="product-category">{{$product->category->name}}</div>
                        </div>
                    </a>
                </div>
                @endforeach
                {{--
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="/dashboard-products-details.html" class="card card-dashboard-product d-block">
                        <div class="card-body">
                            <img src="/images/products-orange-bogotta.jpg" alt="" class="w-100 mb-2">
                            <div class="product-title">Shirup Marzzan</div>
                            <div class="product-category">Foods</div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="/dashboard-products-details.html" class="card card-dashboard-product d-block">
                        <div class="card-body">
                            <img src="/images/products-sofa-ternyaman.jpg" alt="" class="w-100 mb-2">
                            <div class="product-title">Shirup Marzzan</div>
                            <div class="product-category">Foods</div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="/dashboard-products-details.html" class="card card-dashboard-product d-block">
                        <div class="card-body">
                            <img src="/images/products-tatakan-gelas.jpg" alt="" class="w-100 mb-2">
                            <div class="product-title">Shirup Marzzan</div>
                            <div class="product-category">Foods</div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="/dashboard-products-details.html" class="card card-dashboard-product d-block">
                        <div class="card-body">
                            <img src="/images/products-orange-bogotta.jpg" alt="" class="w-100 mb-2">
                            <div class="product-title">Shirup Marzzan</div>
                            <div class="product-category">Foods</div>
                        </div>
                    </a>
                </div>
                --}}
            </div>
        </div>
    </div>
</div>
@endsection