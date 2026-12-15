<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@yield('title')</title>

    @stack('prepend-style')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('/css/main.css')}}">
    @stack('addon-style')
</head>
<body>
    <div class="page-dashboard">
        <div class="d-flex" id="wrapper" data-aos="fade-right">
            <!-- Sidebar -->
             <div class="border-right" id="sidebar-wrapper">
                <div class="sidebar-heading text-center">
                    <img src="/images/dashboard-store-logo.svg" alt="" class="my-4">
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{route('dashboard')}}" class="list-group-item list-group-item-action @yield('DashboardMenu')">
                        Dashboard
                    </a>
                    <a href="{{route('dashboard-product')}}" class="list-group-item list-group-item-action @yield('ProductMenu')">
                        My Products
                    </a>
                    <a href="{{route('dashboard-transaction')}}" class="list-group-item list-group-item-action @yield('TransactionMenu')">
                        Transactions
                    </a>
                    <a href="{{route('dashboard-setting')}}" class="list-group-item list-group-item-action @yield('SettingMenu')">
                        Store Settings
                    </a>
                    <a href="{{route('dashboard-account')}}" class="list-group-item list-group-item-action @yield('AccountMenu')">
                        My Account
                    </a>

                    <a href="javascript:void(0);" class="list-group-item list-group-item-action" onclick="(e) => e.preventDefault(); document.getElementById('logout-admin').submit();">
                        Sign Out
                    </a>
                    <form style="display: none;" action="{{route('logout')}}" method="POST" id="logout-admin">
                        @csrf
                    </form>
                </div>
            </div>
            <!-- Page Content -->
            <div id="page-content-wrapper">
                <nav class="navbar navbar-expand-lg navbar-light navbar-store fixed-top" data-aos="fade-down">
                    <div class="container-fluid">
                        <button class="btn btn-secondary d-md-none mr-auto mr-2" id="menu-toggle">
                            &laquo; Menu
                        </button>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <!-- Desktop Menu -->
                            <ul class="navbar-nav d-none d-lg-flex ml-auto">
                                <li class="nav-item dropdown">
                                    <a href="" class="nav-link" id="navbarDropdown" role="button" data-toggle="dropdown">
                                        <img src="/images/icon-user.png" alt="" class="rounded-circle mr-2 profile-picture"/>
                                        Hi, {{Auth::user()->name}}
                                    </a>
                                    <div class="dropdown-menu">
                                        <a href="{{route('dashboard')}}" class="dropdown-item">Dashboard</a>
                                        <a href="{{route('dashboard-account')}}" class="dropdown-item">Settings</a>
                                        <div class="dropdown-divider"></div>
                                        <a href="javascript:void(0);" class="dropdown-item" onclick="(e) => e.preventDefault(); document.getElementById('logoutAdmin2').submit(); ">Logout</a>
                                        <form style="display: none;" action="{{route('logout')}}" method="POST" id="logoutAdmin2">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('cart')}}" class="nav-link d-inline-block mt-2">
                                        @php $cartCount = \App\Models\Cart::where('user_id',Auth::user()->id)->count(); @endphp

                                        @if($cartCount > 0)
                                        <img src="/images/icon-cart-filled.svg" alt="" />
                                        <div class="card-badge">{{$cartCount}}</div>
                                        @else
                                        <img src="/images/icon-cart-empty.svg" alt="" />
                                        @endif
                                    </a>
                                </li>
                            </ul>
                            <ul class="navbar-nav d-block d-lg-none">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Hi, {{Auth::user()->name}}</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link d-inline-block">Cart</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <!-- Section Content -->
                @yield('content')
            </div>
        </div>
    </div>
    @stack('prepend-script')
    <script src="/vendor/jquery/jquery.slim.min.js"></script>
    <script src="/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script>
        $('#menu-toggle').click(function(e) {
            e.preventDefault();
            $('#wrapper').toggleClass('toggled');
        });
    </script>
    @stack('addon-script')
</body>
</html>