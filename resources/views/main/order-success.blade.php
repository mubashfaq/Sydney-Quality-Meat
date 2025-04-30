@extends('layouts.user_app')

@section('content')
    <style>
        /* Custom CSS */
        /* Plus Jakarta Sans Font */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');


        .thank-you-header {
            color: #7a7373;
            font-size: 16px;
            /* font-weight: 400; */
            font-family: "Plus Jakarta Sans", sans-serif;
            margin-bottom: 1.5rem;
        }

        .info-label {
            color: #7a7373;
            font-size: 16px;
            font-weight: 400;
            font-family: "Plus Jakarta Sans", sans-serif;
            text-transform: capitalize;
        }

        .info-value {
            font-weight: 700;
            font-size: 16px;
            font-family: "Plus Jakarta Sans", sans-serif;
            text-transform: capitalize;
        }

        .order-details-header {
            font-weight: 700;
            text-transform: uppercase;
            margin: 2rem 0 1rem 0;
            font-size: 1.25rem;
            letter-spacing: -0.025em;
        }

        .table th {
            font-weight: 700;
        }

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
    </style>
    </head>

    <body>

        <div class="container-fluid banner ">

            <div class="banner-content  text-center pt-5 ">
                <h1 class="display-4 fw-bold mt-1">THANK YOU</h1>
                <div class="d-flex justify-content-center align-items-center fw-bold ">
                    <center>
                        <a href="{{ route('index') }}" class="footer-link fw-bold">SYDNEY QUALITY MEATS:</a>
                        <a>THANK YOU</a>
                    </center>
                </div>
            </div>

        </div>

        <div class="container py-5">
            <div class="row ">
                <div class="col-12 col-lg-8">
                    {{-- @foreach ($orders as $order) --}}
                    <!-- Thank you message -->
                    <h1 class="thank-you-header">Thank you. Your order has been received.</h1>

                    <!-- Order information -->
                    <div class="mb-4 mt-2">
                        <div class="mb-2">
                            <span class="info-label">Total:</span>
                            <span class="info-value">${{ $order->total }}.00</span>
                        </div>

                        <div class="mb-2">
                            <span class="info-label">Payment Method:</span>
                            <span class="info-value">Card</span>
                        </div>
                        <div class="mb-2">
                            <span class="info-label">Delivery Method:</span>
                            <span class="info-value">
                                {{ $order->payment_method == 'home_delivery' ? 'Home Delivery' : 'Pickup' }}

                            </span>
                        </div>
                    </div>


                </div>

                <!-- Order details -->
                <h2 class="order-details-header">ORDER DETAILS</h2>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="bg-light">
                                <th class="text-start">PRODUCT</th>
                                <th class="text-end">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detail as $item)
                                <tr>
                                    <td>{{ $item->product_name }} × {{ $item->weight }}</td>
                                    <td class="text-end">${{ $item->price }}</td>
                                </tr>
                            @endforeach

                            <tr>
                                <td><strong>Subtotal:</strong></td>
                                <td class="text-end">${{ $order->subtotal }}.00 </td>
                            </tr>
                            <tr>
                                <td><strong>Shipping:</strong></td>
                                <td class="text-end">$0.00</td>
                            </tr>
                            <tr>
                                <td><strong>GST:</strong></td>
                                <td class="text-end">$0.00</td>
                            </tr>
                            <tr>
                                <td><strong>Total:</strong></td>
                                <td class="text-end"><strong>$2,500.00</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                {{-- @endforeach --}}

            </div>
        </div>
        </div>
    @endsection
