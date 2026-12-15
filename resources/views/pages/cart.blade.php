@extends('layouts.app')
@section('title','Store Cart Page')

@section('content')
<div class="page-content page-cart">
    <section class="store-breadcrumbs" data-aos="fade-down" data-aos-delay="100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/index.html">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                Cart
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="store-cart">
        <div class="container">
            <div class="row" data-aos="fade-up" data-aos-delay="100">
                <div class="col-12 table-responsive">
                    <table class="table table-borderless table-cart">
                        <thead>
                            <tr>
                                <td>Image</td>
                                <td>Name &amp; Seller</td>
                                <td>Price</td>
                                <td>Menu</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalPrice = 0; @endphp
                            @foreach($carts as $cart)
                                <tr>
                                    <td style="width: 20%;">
                                        <div style="max-width: 150px;">
                                            @if($cart->product->galleryProduct->count())
                                            <img 
                                            src="{{Storage::url($cart->product->galleryProduct->first()->photo)}}" 
                                            alt="" 
                                            class="w-100 cart-image"
                                            />
                                            @endif
                                        </div>
                                    </td>
                                    <td style="width: 35%;">
                                        <div class="product-title">{{$cart->product->name}}</div>
                                        <div class="product-subtitle">by {{$cart->user->name}}</div>
                                    </td>
                                    <td style="width: 35%;">
                                        <div class="product-title">${{number_format($cart->product->price,0,'.',',')}}</div>
                                        <div class="product-subtitle">USD</div>
                                    </td>
                                    <td style="width: 20%;">
                                        <form action="{{route('cart-delete',['id' => $cart->id])}}" method="POST">
                                            @method('DELETE')
                                            @csrf
                                            <button type="submit" class="btn btn-remove-cart">Remove</a>
                                        </form>
                                    </td>
                                </tr>
                                @php $totalPrice += $cart->product->price; @endphp
                            @endforeach
                            {{--
                            <tr>
                                <td style="width: 20%;">
                                    <div style="max-width: 150px;">
                                        <img 
                                        src="/images/product-details-1.jpg" 
                                        alt="" 
                                        class="w-100 cart-image"
                                        />
                                    </div>
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">Sofa Ternyaman</div>
                                    <div class="product-subtitle">by Andi Sukka</div>
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">$29,112</div>
                                    <div class="product-subtitle">USD</div>
                                </td>
                                <td style="width: 20%;">
                                    <a href="#" class="btn btn-remove-cart">Remove</a>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">
                                    <div style="max-width: 150px;">
                                        <img 
                                        src="/images/product-details-2.jpg" 
                                        alt="" 
                                        class="w-100 cart-image"
                                        />
                                    </div>
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">Sneaker</div>
                                    <div class="product-subtitle">by BuildWithAngga</div>
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">$80,309</div>
                                    <div class="product-subtitle">USD</div>
                                </td>
                                <td style="width: 20%;">
                                    <a href="#" class="btn btn-remove-cart">Remove</a>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 20%;">
                                    <div style="max-width: 150px;">
                                        <img 
                                        src="/images/product-details-3.jpg" 
                                        alt="" 
                                        class="w-100 cart-image"
                                        />
                                    </div>
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">Coffee Holder</div>
                                    <div class="product-subtitle">by Addictex</div>
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">$13,492</div>
                                    <div class="product-subtitle">USD</div>
                                </td>
                                <td style="width: 20%;">
                                    <a href="#" class="btn btn-remove-cart">Remove</a>
                                </td>
                            </tr>
                            --}}
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row" data-aos="fade-up" data-aos-delay="150">
                <div class="col-12">
                    <hr/>
                </div>
                <div class="col-12">
                    <h2 class="mb-4">Shipping Details</h2>
                </div>
            </div>
            <form action="{{route('checkout')}}" method="POST" id="locations">
                @csrf
                <input type="hidden" name="total_price" value="{{$totalPrice}}">
                <div class="row mb-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="addressOne">Address 1</label>
                            <input type="text" class="form-control" id="addressOne" name="address_one" value="Setra Duta Camera"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="addressTwo">Address 2</label>
                            <input type="text" class="form-control" id="addressTwo" name="address_two" value="Blok B2 No. 34"/>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="province">Province</label>
                            <select name="provinces_id" id="provinces" class="form-control" v-if="provinces" v-model="provinces_id">
                                <option value="" disabled selected>-- Pilih Provinsi --</option>
                                <option v-for="province in provinces" :value="province.id">@{{province.name}}</option>
                            </select>
                            <select v-else class="form-control">
                                <option value="">Loading...</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="regencies">City</label>
                            <select name="regencies_id" id="regencies" class="form-control" v-if="regencies" v-model="regencies_id">
                                <option v-for="regency in regencies" :value="regency.id">@{{regency.name}}</option>
                            </select>
                            <select v-else class="form-control">
                                <option value="" disabled selected>-- Pilih Kota/Kabupaten --</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="zipCode">Postal Code</label>
                            <input type="text" class="form-control" id="zipCode" name="zip_code" value="123999"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input type="text" class="form-control" id="country" name="country" value="Indonesia"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phoneNumber">Mobile</label>
                            <input type="text" class="form-control" id="phoneNumber" name="phone_number" value="+628 2020 11111"/>
                        </div>
                    </div>
                </div>
                <div class="row" data-aos="fade-up" data-aos-delay="150">
                    <div class="col-12">
                        <hr/>
                    </div>
                    <div class="col-12">
                        <h2 class="mb-4">Payment Informations</h2>
                    </div>
                </div>
                <div class="row" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-4 col-md-2">
                        <div class="product-title">$0</div>
                        <div class="product-subtitle">Country Tax</div>
                    </div>
                    <div class="col-4 col-md-3">
                        <div class="product-title">$0</div>
                        <div class="product-subtitle">Product Insurance</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="product-title">$0</div>
                        <div class="product-subtitle">Ship to Jakarta</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="product-title text-success">${{number_format(($totalPrice ?? 0),0,',','.')}}</div>
                        <div class="product-subtitle">Total</div>
                    </div>
                    <div class="col-8 col-md-3">
                        <button type="submit" class="btn btn-success mt-4 px-4 btn-block">Checkout Now</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('addon-script')
<script src="/vendor/vue/vue.js"></script>
<script src="https://unpkg.com/vue-toasted"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script>
    var locations = new Vue({
            el: '#locations',
            mounted() {
                AOS.init();
                this.getProvincesData();
            },
            data: {
                provinces: null,
                regencies: null,
                provinces_id: '',
                regencies_id: ''
            },
            methods: {
                getProvincesData() {
                    var self = this;
                    axios.get("{{route('api-provinces')}}")
                    .then(function(response) {
                        self.provinces = response.data;
                    });
                },
                getRegenciesData() {
                    var self = this;
                    axios.get("{{url('api/regencies')}}/"+self.provinces_id)
                    .then(function(response) {
                        self.regencies = response.data;
                    });
                }
            },
            watch: {
                provinces_id: function(val, oldVal) {
                    this.regencies_id = null;
                    this.getRegenciesData();
                }
            }
        })
</script>
@endpush