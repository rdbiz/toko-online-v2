@extends('layouts.dashboard')
@section('title','Admin Dashboard - Product Detail')
@section('ProductMenu','active')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">{{$product->name}}</h2>
            <p class="dashboard-subtitle">
                Product Details
            </p>
        </div>
        <div class="dashboard-content">
            <div class="row">
                <div class="col-12">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{route('dashboard-product-update',['id' => $product->id])}}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="user_id" value="{{Auth::user()->id}}">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Product Name</label>
                                            <input type="text" class="form-control" name="name" value="{{old('name') ?? $product->name}}"/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Price</label>
                                            <input type="number" class="form-control" name="price" value="{{old('price') ?? $product->price}}"/>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Kategori</label>
                                            <select name="categories_id" class="form-control">
                                                <option value="" disabled {{(old('categories_id') ?? $product->categories_id) == '' ? 'selected' : ''}}>Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}" {{(old('categories_id') ?? $product->categories_id) == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                        <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Description</label>
                                            <textarea name="description" id="editor">{{$product->description ?? old('description')}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col text-right">
                                        <button type="submit" class="btn btn-success px-5 btn-block">Save Now</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach($product->galleryProduct as $gallery)
                                                <div class="col-md-4">
                                                    <div class="gallery-container">
                                                        <img src="{{Storage::url($gallery->photo ?? '')}}" class="w-100" alt="">
                                                        <a href="{{route('dashboard-product-gallery-delete',['id' => $gallery->id])}}" class="delete-gallery d-inline-block rounded-circle bg-danger text-white text-center p-2">x</a>
                                                    </div>
                                                </div>
                                                @endforeach
                                                {{--
                                                <div class="col-md-4">
                                                    <div class="gallery-container">
                                                        <img src="/images/products-orange-bogotta.jpg" class="w-100" alt="">
                                                        <a href="#" class="delete-gallery d-inline-block rounded-circle bg-danger text-white text-center p-2">x</a>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="gallery-container">
                                                        <img src="/images/products-sofa-ternyaman.jpg" class="w-100" alt="">
                                                        <a href="#" class="delete-gallery d-inline-block rounded-circle bg-danger text-white text-center p-2">x</a>
                                                    </div>
                                                </div>
                                                 --}}
                                                <div class="col-12">
                                                    <form action="{{route('dashboard-product-gallery-upload')}}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{$product->id}}">
                                                        <!-- <input type="file" name="photo" id="file" style="display: none;" multiple> -->
                                                        <input type="file" name="photo" id="file" style="display: none;" onchange="form.submit()">
                                                        <button type="button" class="btn btn-secondary btn-block mt-3" onclick="thisFileUpload()">Add Photos</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('addon-script')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<!-- <script src="https://cdn.ckeditor.com/4.25.2-lts/standard/ckeditor.js"></script> -->
<script>
    CKEDITOR.replace('editor');
</script>
<script>
    function thisFileUpload() {
        document.getElementById('file').click();
    }
</script>
@endpush