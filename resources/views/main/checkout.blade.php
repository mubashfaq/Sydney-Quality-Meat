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

        .section-title {
            color: #1a3a1a;
            font-weight: bold;
            font-size: 24px;
        }

        .form-field {
            background-color: #f5efe8;
            /* Light reddish-beige color */
            border: none;
            padding: 12px 15px;
            border-radius: 0;
            font-size: 15px;
            color: rgb(122, 115, 115)
        }

        .form-field:focus {
            background-color: #f5efe8;
            box-shadow: 0 0 0 0.2rem rgba(26, 58, 26, 0.25);
            border: none;
        }

        .form-field::placeholder {
            color: #777;
        }

        /* Custom radio button styling */
        .custom-radio {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .radio-input {
            display: none;
        }

        .radio-label {
            position: relative;
            padding-left: 30px;
            cursor: pointer;
            font-size: 1rem;
            color: #333;
        }

        .radio-label:before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            border: 2px solid #ddd;
            border-radius: 50%;
        }

        .radio-input:checked+.radio-label:before {
            border-color: #b91c1c;
        }

        .radio-input:checked+.radio-label:after {
            content: '';
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 10px;
            background: #b91c1c;
            border-radius: 50%;
        }

        /* Order table styling */
        .order-table {
            width: 100%;
            margin-bottom: 2rem;
        }

        .order-table td {
            padding: 0.75rem 0;
            /* border-bottom: 1px solid #eee; */
        }

        .order-table td:last-child {
            text-align: right;
        }

        /* Payment section styling */
        .payment-section {
            background-color: #f8f8f8;
            padding: 2rem;
            border-radius: 4px;
        }

        .card-icons {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .card-icons img {
            height: 24px;
        }

        .form {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }


        .privacy-notice {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .t-body {
            border-bottom: 1px solid #e9e5e5;
            font-weight: 500;
        }

        .t-body td {
            color: rgb(122, 115, 115)
        }

        .t-head {
            border-bottom: 1px solid #e9e5e5;
            border-top: 1px solid #e9e5e5;
        }

        .section-titles {
            font-weight: 600;
            font-size: 20px;
        }
    </style>

    <div class="container-fluid banner ">

        <div class="banner-content  text-center pt-5 ">
            <h1 class="display-4 fw-bold mt-1">CHECKOUT</h1>
            <div class="d-flex justify-content-center align-items-center fw-bold ">
                <center>
                    <a href="{{ route('index') }}" class="footer-link fw-bold">SYDNEY QUALITY MEATS:</a>
                    <a>CHECKOUT</a>
                </center>
            </div>
        </div>

    </div>
    <form action="{{ route('order') }} " method="post" id="payment-form">

        @csrf

        <div class="container my-5">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="section-title mb-4">BILLING DETAILS</h2>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" name="first_name" class="form-control form-field" placeholder="First name"
                                value="{{ auth()->check() ? auth()->user()->name : '' }}" />
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="last_name" class="form-control form-field"
                                placeholder="Last name" />
                        </div>
                    </div>

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <input type="text" name="country" class="form-control form-field"
                                placeholder="Country (optional)" />
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="address" class="form-control form-field"
                                placeholder="House number and street name" />
                        </div>
                    </div>


                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" name="suburb" class="form-control form-field" placeholder="Suburb" />
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="city" class="form-control form-field" placeholder="City" />
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" name="zip" class="form-control form-field"
                                placeholder="ZIP / Post Code" />
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="state" class="form-control form-field" placeholder="State" />
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="tel" name="phone" class="form-control form-field" placeholder="Phone"
                            value="{{ auth()->check() ? auth()->user()->phone : '' }}" />
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control form-field" placeholder="Email" 
                            value="{{ auth()->check() ? auth()->user()->email : '' }}"/>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <h2 class="section-title mb-4">ADDITIONAL INFORMATION</h2>
                    <textarea name="order_note" class="form-control form-field" rows="6"
                        placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                </div>
            </div>


            <hr class=" my-4" />
        </div>

        <div class="container my-5">
            <!-- Delivery Method Section -->
            <h2 class="section-title">DELIVERY METHOD</h2>
            <div class="custom-radio m-4">
                <div>
                    <input type="radio" value="home_delivery" id="homeDelivery" name="payment_method" class="radio-input"
                        checked>
                    <label for="homeDelivery" class="radio-label">Home Delivery</label>
                </div>
                <div>
                    <input type="radio" value="pickup" id="pickup" name="payment_method" class="radio-input">
                    <label for="pickup" class="radio-label">Pickup</label>
                </div>
            </div>

            <!-- Order Summary Section -->
            <div class="row mt-5 ">
                <div class="col-md-6">
                    <h2 class="section-title">YOUR ORDER</h2>
                    <table class="order-table table-borderless">
                        <thead>
                            <tr class="t-head">

                                <td class="text-center"><strong>PRODUCT</strong></td>
                                <td><strong>SUBTOTAL</strong></td>
                            </tr>
                        </thead>
                        <tbody class="t-body">
                            @if (session('cart'))
                                @foreach (session('cart') as $id => $details)
                                    <tr>
                                        <td class="text-center">{{ $details['name'] }} x {{ $details['weight'] }}</td>
                                        <input type="hidden" name="product_name" value="{{ $details['name'] }}">
                                        <td>${{ $details['price'] * $details['weight'] }}</td>
                                        <input type="hidden" name="price"
                                            value="{{ $details['price'] * $details['weight'] }}">
                                        <input type="hidden" name="weight" value="{{ $details['weight'] }}">
                                        <input type="hidden" name="deliverl_weight" value="{{ $details['weight'] }}">

                                    </tr>
                                @endforeach
                            @endif

                            @if (session('cart_total'))
                                <tr>
                                    <td class="text-center">Subtotal</td>
                                    <td>${{ session('cart_total') }}</td>
                                    <input type="hidden" name="total_price" value="{{ session('cart_total') }}">
                                </tr>
                                <tr>
                                    <td class="text-center">Total GST</td>
                                    <td>$23.00</td>
                                </tr>
                                <tr>
                                    <td class="text-center">Shipping Charges</td>
                                    <td>$12.00</td>
                                </tr>
                                <tr>
                                    <td class="text-center">Total</td>
                                    <td>${{ session('cart_total') + 35 }}</td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <!-- Payment Details Section -->
                    <div class="payment-section">
                        <h3 class="section-titles">PAYMENT DETAILS</h3>
                        <p class="text-muted">Pay securely with your credit card via Stripe.</p>

                        <div class="card-icons">

                        </div>

                        <div id="card-element">
                            <label class="mb-2 " style="font-weight: 600">Card information
                                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg"
                                    alt="Visa" style="height: 24px; width: 26px;">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg"
                                    alt="Mastercard" style="height: 24px; width: 26px;margin-right: 10px;">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/American_Express_logo_%282018%29.svg"
                                    style="height: 24px; width: 26px;" alt="American Express">
                            </label>
                            <input type="text" autocomplete='off' size='20' class="form-control form "
                                placeholder="1234 1234 1234 1234">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control form " placeholder="MM / YY">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" autocomplete='off' size='3' class="form-control form"
                                        placeholder="CVC">
                                </div>
                            </div>
                        </div>

                        <p class="privacy-notice">
                            Your personal data will be used to process your order and support your experience on this
                            website.
                        </p>
                        <input type="hidden" name="stripeToken" id="stripeToken">

                        <button type="button" onclick="createToken()" class="order-now">PLACE YOUR ORDER</button>
                    </div>
                </div>
            </div>

    </form>



    </div>

    <script src="https://js.stripe.com/acacia/stripe.js"></script>

    <script>
        var stripe = Stripe('{{ env('STRIPE_KEY') }}');

        var elements = stripe.elements();
        var cardElement = elements.create('card');
        cardElement.mount('#card-element');

        function createToken() {
            stripe.createToken(cardElement).then(function(result) {
                // console.log(result.token);
                if (result.token) {
                    document.getElementById('stripeToken').value = result.token.id;
                    // document.querySelector('form').submit();
                    document.getElementById('payment-form').submit();
                }
            });
        }
    </script>
@endsection
