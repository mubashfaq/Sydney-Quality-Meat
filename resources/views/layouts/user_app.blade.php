<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('storage/images/multiple/sydney.png') }}" type="image/x-icon">
    <title>Sydney Quality Meat</title>

    <!-- Roboto Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- css file -->
    <link rel="stylesheet" href="{{ asset('css/user_app.css') }}">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>


    <!-- Navbar -->
    <!-- Top Bar -->
    <div class="container-fluid fixed-top bg-white ">
        <div class="row">
            <div class="col-lg-2">
                <a class="" href="{{ route('index') }}">
                    <img src="{{ asset('storage/images/multiple/sydney.png') }}" alt="Sydney Quality Meats"
                        class="logo bg-white py-3 ">
                </a>
            </div>
            <div class="col-lg-10 p-0 ">
                <div class="top-bar">
                    <div class="container">
                        <div class="row align-items-center">
                            <!-- Logo in top bar -->

                            <div class="col-md-8">
                                <div class="d-flex align-items-center top-info">
                                    <div class="me-4">
                                        <i class="fas fa-envelope me-2"></i>
                                        <a href="mailto:needhelp@sydneyqualitymeats.com.au"
                                            class="text-white hover-underline">needhelp@sydneyqualitymeats.com.au</a>
                                    </div>
                                    <div>
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        <span class="text-white hover-underline">101 Rookwood Road Yagoona - NSW
                                            2199</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="#" class="text-white me-3 hover-underline-black">Contact</a>
                                    <div class="social-icons">
                                        <a href="#" class="text-white me-4 hover"><i
                                                class="fab fa-facebook-f"></i></a>
                                        <a href="#" class="text-white me-4 hover"><i
                                                class="fab fa-twitter"></i></a>
                                        <a href="#" class="text-white me-4 hover"><i
                                                class="fab fa-linkedin-in"></i></a>
                                        <a href="#" class="text-white mx-2 hover"><i
                                                class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Main Navigation -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white">
                    <div class="container-fluid">


                        <!-- Mobile Toggle Button -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <!-- Navigation Links -->
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <li class="nav-item">
                                    <a class="nav-link hover-color-black" href="{{ route('index') }}">HOME</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link hover-color-black" href="#">ABOUT US</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link hover-color-black" href="{{ route('shop') }}">SHOP</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link hover-color-black" href="#">CONTACT US</a>
                                </li>
                            </ul>

                            <!-- Right Side Elements -->
                            <div class="d-flex align-items-center">
                                <div class="call-info me-4">
                                    <div class="call-label">
                                        <i class="fas fa-mobile-alt me-1 phone-icon"></i> CALL ANYTIME
                                    </div>
                                    <div class="call-number hover-underline-red">+61369841146</div>
                                </div>
                                <div class="vertical-divider"></div>
                                <div class="icons-group mx-4">
                                    <a href="{{ route('cart') }}" class="me-3 position-relative">
                                        <i class="fas fa-shopping-cart"></i>
                                        @if (session()->has('cart') && count(session('cart')) > 0)
                                            <span
                                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                {{ array_sum(array_column(session('cart'), 'quantity')) }}
                                            </span>
                                        @endif
                                    </a>
                                </div>
                                <div style="margin-right:10px;">
                                    @guest
                                        <!-- If user is not logged in -->
                                        <a href="{{ route('customerLogin') }}" class="text-black me-3">
                                            <i class="fas fa-user"></i>
                                        </a>
                                    @endguest

                                    @auth
                                        <!-- If user is logged in -->
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle text-black" id="userDropdown"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-user"></i> {{ Auth::user()->name }}
                                            </a>

                                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                                <li><a class="dropdown-item " href="{{ route('myAccount') }}">My
                                                        Account</a></li>
                                                <li><a class="dropdown-item" href="{{ route('orderHistory') }}">Order
                                                        History</a></li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <a href="{{ route('customerLogout') }}">
                                                        <button style=" margin-left: 20px; width: 70%"
                                                            class="dropdown-item  order-now" type="submit">Sign
                                                            Out</button>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    @endauth

                                </div>
                                <a href="{{ route('shop') }}" class="order-now order-btn">ORDER NOW</a>
                            </div>
                        </div>
                    </div>
                </nav>

            </div>
        </div>
    </div>

    {{-- @include('layouts.toast') --}}

    @yield('content')

    {{-- footer --}}
    <footer class="footer mt-5" style=" padding: 40px 0; color: white;">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h5>Providing Fresh and Organic Meat From our farm in a very hygienic way.</h5>
                    <a href="#" class="order-now w-50 mt-3">Contact Us</a>
                </div>
                <div class="col-md-3">
                    <h5>Explore</h5>
                    <ul class="list-unstyled footer-list">
                        <li><a href="#" class="footer-link">About Us</a></li>
                        <li><a href="{{ route('shop') }}" class="footer-link">Shop</a></li>
                        <li><a href="#" class="footer-link">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <p class="contact-info">101 Rookwood Road Yagoona - NSW 2199</p>
                    <p class="contact-info d-flex">
                        <i class="fas fa-envelope contact-icon"></i> need@sydneyqualitymeats.com.au
                    </p>
                    <p class="contact-info">
                        <i class="fas fa-phone contact-icon"></i> +61369841145
                    </p>
                    <div class="social-icons">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <h5>Gallery</h5>
                    <div class="gallery d-flex mt-3">
                        <img class="m-1" src="{{ asset('storage/images/multiple/footer-widget-gallery-1.jpg') }}"
                            alt="" width="90" height="90">
                        <img class="m-1" src="{{ asset('storage/images/multiple/footer-widget-gallery-2.jpg') }}"
                            alt="" width="90" height="90">
                        <img class="m-1" src="{{ asset('storage/images/multiple/footer-widget-gallery-3.jpg') }}"
                            alt="" width="90" height="90">
                    </div>
                    <div class="gallery d-flex">
                        <img class="m-1" src="{{ asset('storage/images/multiple/footer-widget-gallery-4.jpg') }}"
                            alt="" width="90" height="90">
                        <img class="m-1" src="{{ asset('storage/images/multiple/footer-widget-gallery-5.jpg') }}"
                            alt="" width="90" height="90">
                        <img class="m-1" src="{{ asset('storage/images/multiple/footer-widget-gallery-6.jpg') }}"
                            alt="" width="90" height="90">
                    </div>
                </div>
            </div>
            <hr style="border-color: white;">
            <div class="text-center">
                <p>&copy; 2025 by G-Tech Solutions</p>
            </div>
        </div>
    </footer>

    @include('components.toast')


    @if (session('toast'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast(
                    '{{ session('toast')['message'] }}',
                    '{{ session('toast')['type'] ?? 'success' }}',
                    {{ session('toast')['duration'] ?? 3000 }}
                );
            });
        </script>
    @endif


    <script>
        // Toast Function


        // Change navbar style on scroll
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('.navbar-custom').addClass('scrolled');
            } else {
                $('.navbar-custom').removeClass('scrolled');
            }
        });
    </script>

</body>

</html>
