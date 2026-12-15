@extends('layouts.super_admin')

@section('title','Super Admin - Product Edit')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">Product</h2>
            <p class="dashboard-subtitle">
                Edit Product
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
                            <form action="{{route('product.update',['product' => $product->id])}}" method="POST" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Nama Product</label>
                                            <input type="text" name="name" class="form-control" value="{{old('name') ?? $product->name}}" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Pemilik Product</label>
                                            <select name="user_id" id="userId" class="form-control">
                                                @foreach($users as $user)
                                                    <option value="{{$user->id}}" {{((old('user_id') ?? $user->id) == $product->user_id ? 'selected' : '')}}>{{$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Kategori Product</label>
                                            <select name="categories_id" id="categoriesId" class="form-control">
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}" {{((old('categories_id') ?? $category->id) == $product->categories_id ? 'selected' : '')}}>{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Harga</label>
                                            <input type="number" name="price" id="price" value="{{old('price') ?? $product->price}}" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Deskripsi</label>
                                            {{-- <textarea name="description" id="editor">{{old('description') ?? $product->description}}</textarea> --}}
                                            <textarea name="description" id="editor">{!! old('description') ?? $product->description !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row d-flex justify-content-center">
                                    <div class="col-3">
                                        <a href="{{route('product.index')}}" class="btn btn-secondary px-5">Back</a>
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

@push('addon-script')
    <script src="https://cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor');
    </script>
@endpush