@extends('layouts.user_app')

@section('content')
    <style>
        .banner {
            margin-top: 115px;
            position: relative;
            height: 320px;
            background-image: url("{{ asset('storage/images/multiple/counter-bg-1.jpg') }}");
            background-size: cover;
            background-position: center;
        }

        .banner::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            /* Dark overlay */
            z-index: 1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            color: white;
            margin-top: 10px;
        }
    </style>
    <div class="container-fluid banner ">

        <div class="banner-content  text-center pt-5 ">
            <h1 class="display-4 fw-bold mt-1">@yield('title','Meat')</h1>
            <div class="d-flex justify-content-center align-items-center fw-bold ">
                <center>
                    <a href="{{ route('index') }}" class="footer-link fw-bold">SYDNEY QUALITY MEATS:</a>
                    <a>@yield('title','Meat')</a>
                    {{-- <a>{{ $product->name }} </a> --}}
                </center>
            </div>
        </div>

    </div>
    @yield('banner')

@endsection
