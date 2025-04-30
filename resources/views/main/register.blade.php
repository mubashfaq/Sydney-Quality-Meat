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

        .btn-signin {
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

        .nav-buttons {
            margin-bottom: 2rem;
        }

        .form-check-input:checked {
            background-color: #b22222;
            border-color: #b22222;
        }


        .main-container {
            margin-top: 150px;
            margin-bottom: 150px;
            /* position: relative; */
        }

        .bg-continer {
            background-color: #f6f2ec;
        }

        .center-button {
            display: flex;
            justify-content: center;
        }
    </style>


    <div class="container-fluid banner ">

        <div class="banner-content  text-center pt-5 ">
            <h1 class="display-4 fw-bold mt-1">REGISTER</h1>
            <div class="d-flex justify-content-center align-items-center fw-bold ">
                <center>
                    <a href="{{ route('index') }}" class="footer-link fw-bold">SYDNEY QUALITY MEATS:</a>
                    <a>REGISTER</a>
                </center>
            </div>
        </div>

    </div>

    <div class="container main-container">
        <div class="row ">
            <div class="col-sm-12 ">
                <div class="bg-continer">

                    <div class="login-container p-5">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="welcome-text">WELCOME</h1>
                                <p class="subtitle">SIGN IN SYDNEY QUALITY MEATS ACCOUNT</p>
                            </div>

                            <div class="nav-buttons d-flex gap-2">
                                <a href="{{ route('customerLogin') }}" class="order-now">SIGN IN</a>
                                <a class="btn btn-signin">REGISTER</a>
                            </div>

                        </div>

                        <hr class="mb-5" style="margin-top: -15px;">

                        <form action="{{ route('customerInsert') }}" method="POST">
                            @csrf
                            <h3 class="mb-3 " style="font-weight: 600">PERSONAL DETAILS</h3>
                            <div class="mb-3">
                                <div class="input-group">
                                    <span style="padding: 10px;">
                                        <i class="far fa-user text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="name" type="name" class="form-control"
                                        placeholder="Name*" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span style="padding: 10px;">
                                        <i class="far fa-envelope text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="email" type="email" class="form-control"
                                        placeholder="Email*" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group password-container">
                                    <span style="padding: 10px;">
                                        <i class="fas fa-lock text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="password" type="password" class="form-control"
                                        id="password" placeholder="Password* " required>
                                    <span class="password-toggle" onclick="togglePassword()">
                                        <i class="far fa-eye" id="toggleIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span style="padding: 10px;">
                                        <i class="fas fa-phone text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="phone" type="tel" class="form-control"
                                        placeholder="Phone*" required>
                                </div>
                            </div>

                            <h3 class="mb-3">Business Details (Optional)</h3>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span style="padding: 10px;">
                                        <i class="far fa-user text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="business_name" type="text" class="form-control"
                                        placeholder="Business Name">
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span style="padding: 10px;">
                                        <i class="far fa-envelope text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="business_email" type="email"
                                        class="form-control" placeholder="Business Email">
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span style="padding: 10px;">
                                        <i class="fas fa-phone text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="business_phone" type="tel"
                                        class="form-control" placeholder="Business Phone">
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span style="padding: 10px;">
                                        <i class="fas fa-location-dot text-secondary"></i>
                                    </span>
                                    <input style="font-size: 14px;" name="business_address" type="text"
                                        class="form-control" placeholder="Business Address">
                                </div>
                            </div>


                            <div class="center-button">
                                <button type="submit" class="order-now mb-3">Sign up</button>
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
