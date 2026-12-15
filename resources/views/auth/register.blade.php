@extends('layouts.auth')
@section('title','Store Register Page')

@section('content')
<div class="page-content page-auth" id="register">
    <div class="section-store-auth" data-aos="fade-up">
        <div class="container">
            <div class="row align-items-center justify-content-center row-login">
                <div class="col-lg-4">
                    <h2>Memulai untuk jual beli <br/> dengan cara terbaru</h2>
                    <form action="{{route('register')}}" method="POST" class="mt-3">
                        @csrf
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input 
                            type="text" 
                            name="name" 
                            class="form-control @error('name') is-invalid @enderror" 
                            value="{{old('name')}}"
                            v-model="name" 
                            required 
                            autocomplete="name" 
                            autofocus/>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{$message}}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input 
                            type="email" 
                            name="email" 
                            value="{{old('email')}}"
                            class="form-control 
                            @error('email') is-invalid @enderror" 
                            v-model="email" 
                            @change="checkForEmailAvailability()"
                            :class="{'is-invalid' : this.email_unavailable}"
                            required
                            autocomplete="email"/>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{$message}}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{$message}}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password">
                            @error('password_confirmation')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{$message}}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">Store</label>
                            <p class="text-muted">
                                Apakah anda juga ingin membuka toko ?
                            </p>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                type="radio"
                                class="custom-control-input"
                                name="is_store_open"
                                id="openStoreTrue"
                                v-model="is_store_open"
                                :value="true"/>
                                <label for="openStoreTrue" class="custom-control-label">
                                    Iya, boleh
                                </label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                type="radio"
                                class="custom-control-input"
                                name="is_store_open"
                                id="openStoreFalse"
                                v-model="is_store_open"
                                :value="false"/>
                                <label for="openStoreFalse" class="custom-control-label">
                                    Enggak, makasih
                                </label>
                            </div>
                        </div>
                        <div class="form-group" v-if="is_store_open">
                            <label for="store_name">Nama Toko</label>
                            <input type="text" v-model="store_name" id="store_name" name="store_name" class="form-control @error('store_name') is-invalid @enderror" autocomplete="store_name" autofocus/>
                            @error('store_name')
                                <span class="invalid-feedback" role="alert">
                                    {{$message}}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group" v-if="is_store_open">
                            <label for="category">Category</label>
                            <select name="category" class="form-control">
                                <option value="" disabled {{ old('product_id') == '' ? 'selected' : '' }}>Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{$category->id}}" {{old('category') == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-block mt-4" :disabled="this.email_unavailable">
                            Sign Up Now
                        </button>
                        <a href="{{route('login')}}" class="btn btn-block mt-2">
                            Back to Sign In
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{{--
<div class="container d-none">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
--}}
@endsection

@push('addon-script')
<script src="/vendor/vue/vue.js"></script>
<script src="https://unpkg.com/vue-toasted"></script>
<!-- <script src="https://unpkg.com/axios@1.20.0/dist/axios.min.js"></script> -->
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script>
    Vue.use(Toasted)
    var register = new Vue({
        el: '#register',
        mounted() {
            AOS.init();
            // this.$toasted.error(
            //     "Maaf, tampaknya email sudah terdaftar pada sistem kami.",
            //     {
            //         position: "top-center",
            //         className: "rounded",
            //         duration: 1000
            //     }
            // );
        },
        // data: {
        //     name: "Angga Hazza Sett",
        //     email: "kamujagoan@bwa.id",
        //     password: "",
        //     is_store_open: true,
        //     store_name: ""
        // },
        methods: {
            checkForEmailAvailability: function() {
                console.log('fungsi jalan');
                var self = this;
                axios.get("{{ route('api-register-check') }}",{
                    params: {
                        email: this.email
                    }
                })
                .then(function(response) {
                    console.log(response);
                    if(String(response.data).toLowerCase() == 'available')
                    {
                        self.$toasted.show("Email anda tersedia! Silakan lanjut langkah selanjutnya",{
                            position: "top-center",
                            className: "rounded",
                            duration: 1000
                        });
                        self.email_unavailable = false;
                    }
                    else
                    {
                        self.$toasted.error("Maaf, tampaknya email sudah terdaftar pada sistem kami.",{
                            position: "top-center",
                            className: "rounded",
                            duration: 1000
                        });
                        self.email_unavailable = true;
                    }
                    console.log(response);
                })
                .catch(function(error) {
                    console.log(error)
                })
            }  
        },
        data() {
            return {
                name: "Angga Hazza Sett",
                email: "kamujagoan@web.id",
                password: "",
                is_store_open: true,
                store_name: "",
                email_unavailable: false
            }
        }
    })
</script>
@endpush
