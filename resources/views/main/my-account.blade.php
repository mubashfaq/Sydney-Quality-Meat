@extends('layouts.banner')
@section('title', 'My Account')
@section('banner')
    <style>
        .main-div {
            position: relative;
            background: #f6f2ec;
            padding: 452px 60px 60.73px;
        }

        .sub-div {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("{{ asset('storage/images/multiple/login-bg-1.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            mix-blend-mode: multiply;
        }

        .container h2 {
            font-size: 35px;
            font-weight: 500;
            color: rgb(164, 30, 34);
            line-height: 42px;
        }

        .personal-details-col {
            font-weight: 500;
            border: 1px solid #000;
            border-radius: 8px;
            margin-right: 10px;
        }

        .personal-details-col h5 {
            font-size: 30px;
            color: rgb(33, 37, 41);
            line-height: 36px;
        }

        .personal-details-col p {
            font-weight: 400;
            color: rgb(33, 37, 41);
        }
    </style>
    <div class="container m-5 main-div">
        <div class="sub-div">
            <div style="position: relative" class="container">
                <div class="row p-5">
                    <h2>My Account</h2>
                    <div class="col-lg-12 mt-4">
                        <div class="row">
                            <div class="col-lg-5 p-3 personal-details-col">
                                <h5>Personal Details</h5>
                                <p><strong>Name</strong> : {{ Auth::user()->name }}</p>
                                <p><strong>Email</strong> : {{ Auth::user()->email }}</p>
                                <p><strong>Phone</strong> : {{ Auth::user()->phone }}</p>
                            </div>
                            <div class="col-lg-6 p-3 personal-details-col">
                                <h5>Business Details</h5>
                                <p><strong>Name</strong> : {{ $user->business_name }}</p>
                                <p><strong>Email</strong> : {{ $user->business_email }}</p>
                                <p><strong>Phone</strong> : {{ $user->business_phone }}</p>
                                <p><strong>Address</strong> : {{ $user->business_address }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
