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

        .cart-table th {
            font-weight: 500;
            background-color: #f8f9fa;
        }

        .cart-table td,
        .cart-table th {
            vertical-align: middle;
        }

        .cart-table td {
            text-align: center;
        }

        .remove-btn {
            color: #dc3545;
            background: none;
            border: none;
            font-size: 1.2rem;
            transition: all 0.2s;
        }

        .remove-btn:hover {
            color: #a71d2a;
            transform: scale(1.2);
        }

        .cart-totals-card {
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .cart-totals-header {
            border-bottom: 1px solid #dee2e6;
            padding: 10px;
            font-weight: 500;
        }

        .cart-totals-header h5 {
            font-size: 1.2rem;
        }

        .card-body {
            padding: 20px;
        }

        .cart-row:hover {
            background-color: #f8f9fa;
        }

        .charge {
            color: #A42125;
            font-size: 12px;

        }

        .custom-weight-input {
            width: 70px;
        }

        /* Custom styles for the modal */
        .modal-content {
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e5e5;
        }

        .modal-body {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e5e5;
        }

        .modal-footer {
            padding: 16px 20px;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 16px;
            font-size: 14px;
            transition: background-color 0.2s;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
            color: white;
        }


        .modal-title {
            font-size: 18px;
            font-weight: 500;
            margin: 0;
        }

        .close-button {
            background: transparent;
            border: none;
            font-size: 20px;
            line-height: 1;
            padding: 0;
            cursor: pointer;
        }
    </style>



    <div class="container-fluid banner ">

        <div class="banner-content  text-center pt-5 ">
            <h1 class="display-4 fw-bold mt-1">CART</h1>
            <div class="d-flex justify-content-center align-items-center fw-bold ">
                <center>
                    <a href="{{ route('index') }}" class="footer-link fw-bold">SYDNEY QUALITY MEATS:</a>
                    <a>CART</a>
                    {{-- <a>{{ $product->name }} </a> --}}
                </center>
            </div>
        </div>

    </div>


    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table  cart-table">
                        <thead>
                            <tr>
                                <th class="text-center">ITEM</th>
                                <th>WEIGHT (KG)</th>
                                <th>PRICE</th>
                                <th>CUSTOM WEIGHT (KG)</th>
                                <th>SUBTOTAL</th>
                                <th>REMOVE</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (session('cart') && count(session('cart')) > 0)
                                @php $grandTotal = 0; @endphp <!-- Initialize grand total -->
                                @foreach (session('cart') as $key => $item)
                                    @php $grandTotal += $item['total_price']; @endphp
                                    <tr class="cart-row">
                                        <td>
                                            <img src="{{ $item['image'] }}" width="50" class="me-3" alt="">
                                            {{ $item['name'] }}
                                        </td>
                                        <td class="product-weight">{{ $item['weight'] }} </td>
                                        <td>${{ $item['price'] }}</td>
                                        <td>
                                            <input type="number" class="form-control custom-weight-input"
                                                data-id="{{ $key }}" data-price="{{ $item['price'] }}"
                                                value="{{ $item['weight'] }}" min="0.1" step="0.1">
                                        </td>
                                        <td class="price-value">${{ number_format($item['total_price'], 2) }}</td>
                                        <td class="text-center">
                                            <button class="remove-btn">×</button>
                                            {{-- href="{{ route('removeCart') }}" --}}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-3">Your cart is empty</td>
                                </tr>
                            @endif
                        </tbody>

                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <a data-bs-toggle="modal" data-bs-target="#clearCartModal" class="order-now">CLEAR CART</a>
                    <!-- Clear Cart Modal -->
                    <div class="modal fade" id="clearCartModal" tabindex="-1" aria-labelledby="clearCartModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h5 class="modal-title" id="clearCartModalLabel">Clear Cart</h5>
                                    <button type="button" class="close-button" data-bs-dismiss="modal"
                                        aria-label="Close">×</button>
                                </div>

                                <!-- Modal Body -->
                                <div class="modal-body">
                                    <p class="mb-0">Are you sure you want to clear your cart?</p>
                                </div>

                                <!-- Modal Footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                    <a href="{{ route('clearCart') }}" class="order-now" id="confirmClearCart">Yes, Clear
                                        Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cart-totals-card">
                    <div class="cart-totals-header">
                        <h5 class="mb-0">CART TOTALS</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>SUBTOTAL</span>
                            <span class="price-value" id="subtotal">
                                ${{ number_format(session('cart_total', 0), 2) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>TOTAL</span>
                            <span class="price-value" id="total">
                                ${{ number_format(session('cart_total', 0), 2) }}
                            </span>
                        </div>
                        <p class="small charge mb-0">* Charges May Vary At Check Out</p>
                        <a href="{{ route('checkout') }}" class="w-100 order-now text-center">CHECKOUT</a>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script>
        // JavaScript to handle the clear cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            const confirmClearCartBtn = document.getElementById('confirmClearCart');

            confirmClearCartBtn.addEventListener('click', function() {
                // Add your clear cart logic here
                console.log('Cart cleared!');

                // Close the modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('clearCartModal'));
                modal.hide();
            });
        });

        // js to update weight
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.custom-weight-input').forEach(input => {
                input.addEventListener('input', function() {
                    let weight = parseFloat(this.value);
                    let productId = this.dataset.id;
                    let pricePerKg = parseFloat(this.dataset.price);
                    let row = this.closest('.cart-row');
                    let priceField = row.querySelector('.price-value');

                    if (weight > 0) {
                        let newPrice = (weight * pricePerKg).toFixed(2);
                        priceField.textContent = `$${newPrice}`;

                        // Send AJAX request to update session
                        fetch('updateWeight', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    id: productId,
                                    weight: weight
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    document.getElementById('subtotal').textContent =
                                        `$${data.grand_total}`;
                                    document.getElementById('total').textContent =
                                        `$${data.grand_total}`;
                                }
                            });
                    }
                });
            });


            // New AJAX for Removing Product from Cart
            document.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent default button behavior

                    let row = this.closest('.cart-row'); // Get the row of the product
                    let productId = row.querySelector('.custom-weight-input').dataset
                        .id; // Get product ID

                    fetch('removeCart', { // Adjust the URL if necessary
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: productId
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                row.remove(); // Remove the row from the table
                                document.getElementById('subtotal').textContent =
                                    `$${data.grand_total}`;
                                document.getElementById('total').textContent =
                                    `$${data.grand_total}`;
                            }
                        });
                });
            });
        });
    </script>
@endsection
