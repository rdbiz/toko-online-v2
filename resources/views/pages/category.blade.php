@extends('layouts.app')
@section('title','Store Category')

@section('content')
<div class="page-content page-home">
    <section class="store-trend-categories mt-4">
        <div class="container">
            <div class="row">
                <div class="col-12" data-aos="fade-up">
                    <h5>All Categories</h5>
                </div>
            </div>
            <div class="row">
                @php $categoryIncrement = 0; @endphp
                @foreach($categories as $category)
                <div class="col-6 col-md-3 col-lg-2" data-aos="fade-up" data-aos-delay="{{$categoryIncrement += 100}}">
                    <a href="{{route('categories-detail',['id' => $category->slug])}}" class="component-categories d-block">
                        <div class="categories-image">
                            <img src="{{Storage::url($category->photo)}}" alt="" class="w-100">
                        </div>
                        <p class="categories-text">{{$category->name}}</p>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="store-new-products">
        <div class="container">
            <div class="row">
                <div class="col-12" data-aos="fade-up">
                    <h5>All Products</h5>
                </div>
            </div>
            <div class="row">
                @php $productIncrement = 0; @endphp
                @foreach($products as $product)
                <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{$productIncrement += 100}}">
                    <a href="{{route('details',['id' => $product->slug])}}" class="component-products d-block">
                        <div class="products-thumbnail">
                            <div 
                            class="products-image" 
                            style="
                            @if($product->galleryProduct->count())
                            background-image: url('{{Storage::url($product->galleryProduct->first()->photo)}}');
                            @else
                            background-color: #eee;
                            @endif
                            "
                            ></div>
                        </div>
                        <div class="products-text">
                                {{$product->name}}
                        </div>
                        <div class="products-price">
                            {{$product->price}}
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-12 mx-auto mt-4">
                    {{$products->links()}}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection