<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Black Sidebar</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Custom CSS for Toastify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <!-- jQuery-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @vite('resources/js/app.js'){{-- Important! --}}
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #ffffff;
            color: #333;
        }

        .sidebar {
            height: 100vh;
            background-color: #1a1a1a;
            padding: 20px;
        }

        .sidebar a {
            color: #f8f9fa;
            text-decoration: none;
            display: block;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background-color: #3a3a3a;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e0e0;
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #333 !important;
        }

        .collapse ul {
            padding-left: 20px;
            margin: 0;
        }

        .collapse ul li {
            list-style: none;
        }

        /* Smooth collapse animation */
        .collapse {
            transition: height 0.3s ease;
        }

        .collapsing {
            transition: height 0.3s ease;
        }

        /* Icon styling */
        .sidebar a i {
            margin-right: 10px;
            /* Space between icon and text */
        }

        /* Toastr Custom Styles */
        .toast-success {
            background-color: #51A351 !important;
            color: white !important;
        }

        .toast-error {
            background-color: #BD362F !important;
            color: white !important;
        }

        .toast-info {
            background-color: #2F96B4 !important;
            color: white !important;
        }

        .toast-warning {
            background-color: #F89406 !important;
            color: white !important;
        }

        .toast-header.toast-success {
            background-color: #51A351 !important;
            color: white !important;
        }

        .toast-header.toast-error {
            background-color: #BD362F !important;
            color: white !important;
        }

        .toast-header.toast-info {
            background-color: #2F96B4 !important;
            color: white !important;
        }

        .toast-header.toast-warning {
            background-color: #F89406 !important;
            color: white !important;
        }

        .btn-close-white {
            filter: invert(1);
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile') }}">Profile</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logoutUser') }}">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <a href="#"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
                <a data-bs-toggle="collapse" href="#usersCollapse" role="button" aria-expanded="false"
                    aria-controls="usersCollapse">
                    <i class="fas fa-users"></i>Users</a>
                <div class="collapse" id="usersCollapse">
                    <ul>
                        <li><a href="{{ route('register') }}"><i class="fas fa-plus-circle"></i>Create User</a></li>
                        <li><a href="{{ route('show') }}"><i class="fas fa-list"></i>User List</a></li>
                        <li><a href="{{ route('customer') }}"><i class="fas fa-tags"></i>Customer List</a></li>
                    </ul>
                </div>
                <!-- Products Expand/Collapse -->
                <a data-bs-toggle="collapse" href="#productsCollapse" role="button" aria-expanded="false"
                    aria-controls="productsCollapse">
                    <i class="fas fa-box"></i>Products
                </a>
                <div class="collapse" id="productsCollapse">
                    <ul>
                        <li><a href="{{ route('productCreate') }}"><i class="fas fa-plus-circle"></i>Create Product</a>
                        </li>
                        <li><a href="{{ route('product') }}"><i class="fas fa-list"></i>Product List</a></li>
                        <li><a href="{{ route('category') }}"><i class="fas fa-tags"></i>Product Categories</a></li>
                    </ul>
                </div>
                <a href="#"><i class="fas fa-shopping-cart"></i>Orders</a>
                <a href="#"><i class="fas fa-cog"></i>Settings</a>
            </div>

            <!-- Main Content Area -->
            <div class="col-md-10">
                <div class="p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script>
        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher = new Pusher('820083677a19e5320aa6', {
            cluster: 'ap2'
        });

        var channel = pusher.subscribe('admin-dashboard');
        channel.bind('user-activity', function(data) {
            console.log('User Activity Received:', data);
            Toastify({
                text: data.message,
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#4CAF50",
            }).showToast(); // or use Toastify here
        });
    </script>

    <!-- Bootstrap Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        @if (Session::has('success') || Session::has('error') || Session::has('info') || Session::has('warning'))
            @php
                $toastType = Session::has('success')
                    ? 'success'
                    : (Session::has('error')
                        ? 'error'
                        : (Session::has('info')
                            ? 'info'
                            : 'warning'));
                $toastMessage = Session::get($toastType);
            @endphp

            <div id="liveToast" class="toast show toast-{{ $toastType }}" role="alert" aria-live="assertive"
                aria-atomic="true">
                <div class="toast-header toast-{{ $toastType }}">
                    <strong class="me-auto text-white">
                        @if ($toastType === 'success')
                            Success
                        @endif
                        @if ($toastType === 'error')
                            Error
                        @endif
                        @if ($toastType === 'info')
                            Info
                        @endif
                        @if ($toastType === 'warning')
                            Warning
                        @endif
                    </strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
                <div class="toast-body text-white">
                    {{ $toastMessage }}
                </div>
            </div>
        @endif
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <!-- Toastr JS -->
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> --}}
    <!-- Bootstrap Script to Show Toast -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var toastEl = document.getElementById("liveToast");
            if (toastEl) {
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
            }
        });
    </script>
</body>

</html>
