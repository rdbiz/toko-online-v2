@extends('layouts.dashboard')

@section('title','Admin Dashboard - Setting')

@section('SettingMenu','active')

@section('content')
<div class="section-content section-dashboard-home" data-aos="fade-up">
    <div class="container-fluid">
        <div class="dashboard-heading">
            <h2 class="dashboard-title">Store Settings</h2>
            <p class="dashboard-subtitle">
                Make store that profitable
            </p>
        </div>
        <div class="dashboard-content">
            <div class="row">
                <div class="col-12">
                    <form action="{{route('dashboard-account-redirect',['redirect' => 'dashboard-setting'])}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Nama Toko</label>
                                            <input type="text" name="store_name" class="form-control" value="{{old('store_name') ?? $user->store_name}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Kategori</label>
                                            <select name="category_id" class="form-control">
                                                <option value="" disabled {{(old('category') ?? $user->category_id) == '' ? 'selected' : ''}}>Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}" {{(old('category_id') ?? $user->category_id) == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Store</label>
                                            <p class="text-muted">
                                                Apakah anda juga ingin membuka toko ?
                                            </p>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input
                                                type="radio"
                                                class="custom-control-input"
                                                name="store_status"
                                                id="openStoreTrue"
                                                value="1"
                                                {{$user->store_status == 1 ? 'checked' : ''}}
                                                />
                                                <label for="openStoreTrue" class="custom-control-label">
                                                    Buka
                                                </label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input
                                                type="radio"
                                                class="custom-control-input"
                                                name="store_status"
                                                id="openStoreFalse"
                                                value="0"
                                                {{$user->store_status == 0 || empty($user->store_status) ? 'checked' : ''}}
                                                />
                                                <label for="openStoreFalse" class="custom-control-label">
                                                    Sementara Tutup
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col text-right">
                                        <button type="submit" class="btn btn-success px-5">Save Now</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
