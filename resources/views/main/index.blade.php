@extends('layouts.user_app')

@section('content')
    @include('main.banner')
    <style>
        .product_image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s;
        }

        .product_card:hover .product_image {
            transform: scale(1.05);
        }

        .nav-tabs .nav-link {
            color: #555;
            font-weight: bold;
        }

        .nav-tabs .nav-link.active {
            background-color: #a42125;
            color: white;
        }

        .card {
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .product-card {
            border-bottom: 1px dashed #ddd;
            display: flex;
            align-items: center;
        }

        .product-img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .text-muted {
            font-size: 14px;
        }

        .text-danger {
            font-size: 18px;
        }
    </style>


    <center>

        <div class="container mt-5 ">

            <img src="{{ asset('storage/images/multiple/sydney.png') }}" width="140" alt="">
            <h4 class="text-danger m-1 fw-bold">MEAT ASSORTMENT</h4>
            <h1 class="fw-bold m-2">PRODUCTS PRICE</h1>

            <!-- Category Tabs -->
            <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                @foreach ($categories as $key => $category)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $key == 0 ? 'active' : '' }}" id="tab-{{ $category->id }}"
                            data-bs-toggle="tab" data-bs-target="#category-{{ $category->id }}" type="button"
                            role="tab" style="color: black; font-weight: bold;">
                            {{ $category->category_name }}
                        </button>
                    </li>
                @endforeach
            </ul>

            <!-- Tab Content -->
            <div class="tab-content mt-3" id="categoryTabsContent">
                @foreach ($categories as $key => $category)
                    <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}" id="category-{{ $category->id }}"
                        role="tabpanel">
                        <div class="row">
                            @forelse ($category->products as $product)
                                <div class="col-md-6">
                                    <div class="product-card d-flex align-items-center justify-content-between p-3">
                                        <div class="d-flex align-items-center">
                                            <a href="{{ route('detail', $product->id) }}">
                                                <img src="{{ asset('storage/' . $product->image) }}" class="product-img"
                                                    alt="{{ $product->name }}">
                                            </a>
                                            <div class="ms-3">
                                                <h5 class="fw-bold">{{ $product->name }}</h5>
                                                <p class="text-muted mb-1">{{ $product->stock }}</p>
                                                <p class="fw-bold text-secondary ">{{ $product->weight }}KG</p>
                                            </div>
                                        </div>
                                        <h5 class="text-danger fw-bold">${{ $product->price }}</h5>
                                    </div>
                                </div>
                            @empty
                                <h6 class="text-center text-danger">No products available in this category.</h6>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="container mt-5">

            <img src="{{ asset('storage/images/multiple/sydney.png') }}" width="140" alt="">
            <h4 class="text-danger m-1 fw-bold">FEATURED PRODUCTS</h4>
            <h1 class="fw-bold m-2">POPULAR PRODUCTS</h1>

            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-3 col-sm-6 mb-4"> <!-- Adjust column size -->
                        <div class="card product_card" style="width: 100%;">
                            <a href="{{ route('detail', $product->id) }}">
                                <img src="{{ asset('storage/' . $product->image) }}" class=" product_image" alt="...">
                            </a>
                            <div class="card-body">
                                <h4 class="card-title">{{ $product->name }}</h4>
                                <p class="card-text text-muted">${{ $product->price }}</p>
                                <a href="{{ route('addToCart', $product->id) }}" class="order-now">ADD TO CART</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                


            </div>
        </div>
    </center>
@endsection
