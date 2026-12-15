@extends('layouts.super_admin')

@section('title','Super Admin - Category Edit')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">Category</h2>
            <p class="dashboard-subtitle">
                Edit Category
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
                            <form action="{{route('category.update',['category' => $category->id])}}" method="POST" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Kategori</label>
                                            <input type="text" name="name" class="form-control" value="{{old('name') ?? $category->name}}" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Foto</label>
                                            <div  class="my-3">
                                                {{-- <img src="{{Storage::url($category->photo)}}" alt=""> --}}
                                                <img src="{{asset('storage/'.$category->photo)}}" alt="">
                                            </div>
                                            <input type="file" name="photo" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Order</label>
                                            <input type="number" name="order" class="form-control" value="{{old('order') ?? $category->order}}"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="row d-flex justify-content-center">
                                    <div class="col-3">
                                        <a href="{{route('category.index')}}" class="btn btn-secondary px-5">Back</a>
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