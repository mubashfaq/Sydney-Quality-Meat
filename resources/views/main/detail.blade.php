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

        .img-container {
            width: 100%;
            height: 570px;
            overflow: hidden;
            background-color: rgb(246, 242, 236);
        }

        .main-image {
            width: 100%;
            margin: 100px 0;
            cursor: zoom-in;
            object-fit: contain;
            transition: transform 0.3s ease-in-out;
        }

        /* Zoom Effect */
        .main-image:hover {
            transform: scale(1.5);

        }

        /* Thumbnail Styling */
        .thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 2px solid transparent;
            cursor: pointer;
            transition: border 0.3s;
        }

        /* Active Thumbnail */
        .thumbnail.active {
            border: 20px solid rgba(246, 242, 236, 0.692);
        }

        .price-span {
            color: #a42125;
        }
    </style>

    <div class="container-fluid banner ">

        <div class="banner-content  text-center pt-5 ">
            <h1 class="display-4 fw-bold mt-1">SHOP</h1>
            <div class="d-flex justify-content-center align-items-center fw-bold ">
                <center>
                    <a href="{{ route('index') }}" class="footer-link">SYDNEY QUALITY MEATS:</a>
                    <a href="{{ route('index') }}" class="footer-link">PRODUCTS:</a>
                    <a>{{ $product->name }} </a>
                </center>
            </div>
        </div>

    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <div class="container mt-4 ">
                    <div class="row">
                        <div class="col-md-6 text-center img-container">
                            <img id="mainImage" class="main-image " src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}">
                        </div>
                    </div>

                    <!-- Thumbnail Images -->
                    <div class="row mt-3 justify-content-center">
                        <div class="col-auto">
                            @foreach ($product->images as $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product Image"
                                    onclick="changeImage(this)" class="thumbnail">
                            @endforeach

                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-5">
                <div class="d-flex">
                    <h1>{{ $product->name }} </h1>
                    <h3><span class="price-span ms-4 fw-bold ">${{ $product->price }} ({{ $product->weight }}
                            KG)</span></h3>
                </div>
                <hr>
                <div class="mt-5 mb-5">{{ $product->description }}</div>
                <hr>
                <a href="" class="order-now">ADD TO CART</a>
                <hr>
            </div>

        </div>
    </div>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-12">
                <h5 class="fw-bold">DESCRIPTION</h5>
                <div class="mt-3 mb-5">{{ $product->description }}</div>
            </div>
        </div>
    </div>

    <script>
        function changeImage(thumbnail) {
            // Update the main image
            let mainImage = document.getElementById('mainImage');
            mainImage.src = thumbnail.src;

            // Remove 'active' class from all thumbnails
            document.querySelectorAll('.thumbnail').forEach(img => img.classList.remove('active'));

            // Add 'active' class to the clicked thumbnail
            thumbnail.classList.add('active');
        }
    </script>
@endsection
