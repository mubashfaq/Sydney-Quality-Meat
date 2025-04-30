@extends('layouts.user_app')

@section('content')
    <style>
        /* Custom CSS */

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

        .login-container {
            background-image: url("{{ asset('storage/images/multiple/login-bg-1.png') }}") !important;
            background-size: cover;
            background-position: center top;
            mix-blend-mode: multiply;

        }

        .login-form {
            max-width: 400px;
            margin: 0 auto;
            width: 100%;
        }

        .welcome-text {
            margin-bottom: 0.5rem;
            font-weight: 700;
            line-height: normal;
            letter-spacing: -0.7px;
            font-size: 35px;
        }

        .subtitle {
            font-size: 15px;
            color: #7a7373;
            font-weight: 500;
            line-height: normal;
            letter-spacing: -0.3px;
            margin-bottom: 2rem;
        }

        .btn-register {
            background-color: transparent;
            color: #b22222;
            border: 1px solid #b22222;
            padding: 0.5rem 1.5rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .form-control {
            background-color: #e8f0fe;
            border: none;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .forgot-password {
            text-align: right;
            font-size: 0.8rem;
            color: #666;
            text-decoration: none;
        }

        .forgot-password:hover {
            color: #b22222;
        }

        .remember-me {
            font-size: 0.8rem;
            color: #666;
        }

        .nav-buttons {
            margin-bottom: 2rem;
        }

        .form-check-input:checked {
            background-color: #b22222;
            border-color: #b22222;
        }

        @media (max-width: 767px) {
            .meat-bg {
                display: none;
            }

            .login-container {
                width: 100%;
            }
        }

        .login-image {
            max-width: 100%;
            height: auto;
            transform: rotate(-15deg);
            border: none;
            border-radius: 0;
            box-shadow: none;
            z-index: -1;
        }

        .main-container {
            margin: 150px 0px;
            position: relative;
        }

        .bg-continer {
            background-color: #f6f2ec;
            position: absolute;
            top: 22px;
            right: 30px;
            width: 100%;
            max-width: 530px;
            padding: 42px 60px 50.73px;

        }
    </style>


    <div class="container-fluid banner ">

        <div class="banner-content  text-center pt-5 ">
            <h1 class="display-4 fw-bold mt-1">LOGIN</h1>
            <div class="d-flex justify-content-center align-items-center fw-bold ">
                <center>
                    <a href="{{ route('index') }}" class="footer-link fw-bold">SYDNEY QUALITY MEATS:</a>
                    <a>LOGIN</a>
                    {{-- <a>{{ $product->name }} </a> --}}
                </center>
            </div>
        </div>

    </div>

    <div class="container main-container">
        <div class="row ">
            <!-- Left side with meat background -->

            <div class="col-md-6">
                <img src="{{ asset('storage/images/multiple/login-1-1-1.jpg') }}" class="login-image mt-1"
                    style="margin-left: 150px" alt="">
            </div>
            <!-- Right side with login form -->
            <div class="col-md-6 ">
                <div class="bg-continer">

                    <div class="login-container">

                        <div class="login-form">
                            <h1 class="welcome-text">WELCOME</h1>
                            <p class="subtitle">SIGN IN SYDNEY QUALITY MEATS ACCOUNT</p>

                            <div class="nav-buttons d-flex gap-2">
                                <a class="btn btn-register">SIGN IN</a>
                                <a href="{{ route('customerSignUp') }}" class="order-now">REGISTER</a>
                            </div>

                            <form action="{{route('loginCustomer')}}" method="post" >
                                @csrf
                                <div class="mb-3">
                                    <div class="input-group">
                                        <span style="padding: 10px;">
                                            <i class="far fa-envelope text-secondary"></i>
                                        </span>
                                        <input style="font-size: 14px;" name="email" type="email" class="form-control"
                                            placeholder="Email" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="input-group password-container">
                                        <span style="padding: 10px;">
                                            <i class="fas fa-lock text-secondary"></i>
                                        </span>
                                        <input style="font-size: 14px;" type="password" class="form-control" id="password"
                                            name="password" required placeholder="Password">
                                        <span class="password-toggle" onclick="togglePassword()">
                                            <i class="far fa-eye" id="toggleIcon"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="text-end mb-3">
                                    <a href="#" class="forgot-password">Forgot Your Password?</a>
                                </div>
                                {{-- baad ma karna ha abhi ni due to time  shortage lazmii --}}

                                <button type="submit" class="order-now mb-3 " style="margin-left: 170px;">Login</button>

                                <div class="form-check remember-me" style="margin-left: 150px;">
                                    <input class="form-check-input" type="checkbox" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        Remember Me?
                                    </label>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
@endsection
