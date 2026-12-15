@extends('layouts.super_admin')

@section('title','Super Admin - Gallery Product Edit')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">Gallery Product</h2>
            <p class="dashboard-subtitle">
                Edit Gallery Product
            </p>
        </div>
        <div class="dashboard-content">
            <div class="row">
                <div class="col-md-12">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session()->has('pesan'))
                        <div class="alert alert-success">
                            {{session()->get('pesan')}}
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <form action="{{route('gallery-product.update',['gallery_product' => $galleryproduct->id])}}" method="POST" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Product</label>
                                            <select name="product_id" id="productId" class="form-control">
                                                <option value="" disabled {{ (old('product_id') ?? $galleryproduct->product_id) == '' ? 'selected' : '' }}>Pilih Produk</option>
                                                @foreach($products as $product)
                                                <option value="{{$product->id}}" {{ (old('product_id') ?? $galleryproduct->product_id) == '' ? 'selected' : '' }}>{{$product->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Foto Produk</label>
                                            <div  class="my-3">
                                                <img src="{{Storage::url($galleryproduct->photo)}}" alt="">
                                            </div>
                                            <input type="file" name="photo" id="photo" class="form-control"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="row d-flex justify-content-center">
                                    <div class="col-3">
                                        <a href="{{route('gallery-product.index')}}" class="btn btn-secondary px-5">Back</a>
                                    </div>
                                    <div class="col-3">
                                        <button class="btn btn-success px-5">Save Now</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection