<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        .main-menu ul li a {
            color: #000;
        }

        .main-menu ul li a:hover,
        .main-menu ul li.current-list-item>a {
            color: #007bff;
        }

        body {
            background-image: url('{{ asset('bedim/login-bg.png') }}');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            height: 100%;
            display: flex;

        }
    </style>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    <!-- title -->
    <title>سجلني</title>

    <!-- favicon -->
    <link rel="shortcut icon" type="image/png" href="{{asset('bedim/bgCopy.png')}}">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{asset('assets/css/all.min.css')}}">
    <!-- bootstrap -->
    <link rel="stylesheet" href="{{asset('assets/bootstrap/css/bootstrap.min.css')}}">
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{asset('assets/css/owl.carousel.css')}}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.css')}}">
    <!-- animate css -->
    <link rel="stylesheet" href="{{asset('assets/css/animate.css')}}">
    <!-- mean menu css -->
    <link rel="stylesheet" href="{{asset('assets/css/meanmenu.min.css')}}">
    <!-- main style -->
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
    <!-- responsive -->
    <link rel="stylesheet" href="{{asset('assets/css/responsive.css')}}">

</head>

<body>
    <div class="login">



        <!-- header -->
        <div class="top-header-area" id="sticker">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-center">
                        <div class="main-menu-wrap">


                            <!-- menu start -->
                            <nav class="main-menu">
                                <ul>
                                    <li><a href="/">{{__('strings.Home')}}</a>

                                    </li>
                                    <li><a href="{{route('settings')}}">{{__('strings.Settings')}}</a></li>
                                    @if(auth()->user()->role == 'SuparAdmin')
                                        <li><a href="/CustomersTable">{{__('strings.Customer_Settings')}}</a></li>
                                    @endif
                                    @if(auth()->user()->role == 'SuparAdmin')
                                        <li><a href="{{ route('admin.requests') }}">{{__('strings.User_requests')}}</a></li>
                                    @endif
                                    @if(auth()->user()->role == 'admin')
                                        <li><a href="{{ route('admin.requests') }}">{{__('strings.User_requests')}}</a></li>
                                    @endif
                                    @guest
                                        @if (Route::has('login'))
                                            <li>
                                                <a href="{{ route('login') }}">{{ __('Login') }}</a>
                                            </li>
                                        @endif

                                        @if (Route::has('register'))
                                            <li>
                                                <a href="{{ route('register') }}">{{ __('Register') }}</a>
                                            </li>
                                        @endif
                                    @else
                                        <li>
                                            <a href="{{ route('settings.account') }}">
                                                {{ Auth::user()->name }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                                             document.getElementById('logout-form').submit();">
                                                {{ __('Logout') }}
                                            </a>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>

                                        </li>
                                    @endguest


                                </ul>
                            </nav>
                            <div class="mobile-menu"></div>
                            <!-- menu end -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end header -->

     
























        @yield('content')























        <!-- jquery -->
        <script src="{{asset('assets/js/jquery-1.11.3.min.js')}}"></script>
        <!-- bootstrap -->
        <script src="{{asset('assets/bootstrap/js/bootstrap.min.js')}}"></script>
        <!-- count down -->
        <script src="{{asset('assets/js/jquery.countdown.js')}}"></script>
        <!-- isotope -->
        <script src="{{asset('assets/js/jquery.isotope-3.0.6.min.js')}}"></script>
        <!-- waypoints -->
        <script src="{{asset('assets/js/waypoints.js')}}"></script>
        <!-- owl carousel -->
        <script src="{{asset('assets/js/owl.carousel.min.js')}}"></script>
        <!-- magnific popup -->
        <script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
        <!-- mean menu -->
        <script src="{{asset('assets/js/jquery.meanmenu.min.js')}}"></script>
        <!-- sticker js -->
        <script src="{{asset('assets/js/sticker.js')}}"></script>
        <!-- main js -->
        <script src="{{asset('assets/js/main.js')}}"></script>
    </div>
</body>

</html>
