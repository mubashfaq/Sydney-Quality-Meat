@extends('layouts.banner')
@section('title', 'Shop')
@section('banner')
    <style>
        /* Plus Jakarta Sans Font */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');

        /* Optional: Additional custom styles you can add to your CSS */
        .pagination .page-link {
            color: #6c757d;
            background-color: transparent;
            box-shadow: none;
            border: 1px solid #dee2e6;
        }

        .pagination .page-item.active .page-link {
            color: white;
            background-color: #A42125;
            border-color: #a42125;
        }

        .pagination .page-link:hover {
            background-color: #f8f9fa;
            color: #a42125;
        }

        .pagination .page-item.disabled .page-link {
            color: #dee2e6;
            border: 1px solid #dee2e6;
        }

        /* Ensure all images have the same height */
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s;
        }

        .product_card:hover .product-image {
            transform: scale(1.05);
        }

        /* Ensure all cards are of equal height */
        .card {
            display: flex;
            flex-direction: column;
            height: 100%;
            /* Full height */
        }

        .card-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            /* Fills available space */
        }

        .space {
            margin-top: 100px;
            margin-bottom: 80px;
        }

        .button {
            padding: 15px 25px;
            background: #f6f2ec;
            border: 1px solid #f6f2ec;
            border-radius: 4px;
            cursor: pointer;
            color: #666;
            font-size: 14px;
            /* width: 50px */
            text-decoration: none
        }

        /* Sidebar styles */
        .sidebar {
            width: 280px;
            background-color: rgb(246, 242, 236);
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: 700;
        }

        .category-list {
            list-style: none;
        }

        .category-item {
            margin-bottom: 0.25rem;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .category-button {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 16px;
            color: #7a7373;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.75rem;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .category-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background-color: #a42125;
            transition: transform 0.3s ease;
            z-index: 0;
        }

        .category-button:hover::before {
            transform: translateX(100%);
        }

        .category-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 1;
        }

        .category-icon {
            font-size: 1.25rem;
        }

        .category-name {
            font-weight: 500;
            transition: color 0.3s;
        }

        .category-button:hover .category-name,
        .category-button:hover .chevron-icon {
            color: white;
        }
    </style>
    
    <div class="container space">
        <div class="row">
            <div class="col-md-9 ">
                <div class="d-flex justify-content-between">
                    <div class="m-3">
                        <p class="text-sm text-secondary leading-5" style="font-size: 14px">
                            Showing
                            <span class="font-medium">{{ $products->firstItem() }}</span>
                            -
                            <span class="font-medium">{{ $products->lastItem() }}</span>
                            of
                            <span class="font-medium">{{ $products->total() }}</span>
                            Results
                        </p>
                    </div>
                    <div class="">
                        <a href="{{ route('shop') }}" class="button">Clear Filter </a>
                    </div>
                </div>

                <!-- Products Display -->
                <div class="row">
                    @forelse ($products as $product)
                        <div class="col-md-4 col-sm-6 mt-4 mb-4 d-flex">
                            <div class="card product_card" style="width: 100%;">
                                <center>
                                    <a href="{{ route('detail', $product->id) }}">
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                            class="card-img-top product-image" alt="{{ $product->name }}">
                                    </a>
                                    <div class="card-body d-flex flex-column justify-content-between text-center">
                                        <h4 class="card-title">{{ $product->name }}</h4>
                                        <p class="card-text text-muted">${{ $product->price }}</p>
                                        <p class="card-text text-secondary">{{ $product->weight }} KG</p>
                                        <div class="d-flex justify-content-center mt-auto">
                                            <a href="{{ route('addToCart', $product->id) }}" class="order-now">ADD TO
                                                CART</a>
                                        </div>
                                    </div>
                                </center>
                            </div>
                        </div>
                    @empty
                        <p>No products found in this category.</p>
                    @endforelse
                </div>
            </div>

            <!-- Sidebar for Categories -->
            <div class="col-md-3">
                <div class="sidebar">
                    <h2 class="sidebar-title">CATEGORIES</h2>
                    <ul class="category-list">
                        @foreach ($categories as $category)
                            <li class="category-item">
                                <a href="{{ route('shop', ['category' => $category->category_name]) }}"
                                    class="category-button">
                                    <div class="category-content">
                                        <span class="category-name">{{ $category->category_name }}</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        {{ $products->links('pagination::bootstrap-5') }}



    </div>
@endsection
