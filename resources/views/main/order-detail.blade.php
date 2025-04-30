@extends('layouts.banner')
@section('title', 'Order Detail')
@section('banner')
    <style>
        .main-div {
            position: relative;
            background: #f6f2ec;
            padding: 812px 60px 60.73px;
        }

        .sub-div {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("{{ asset('storage/images/multiple/login-bg-1.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            mix-blend-mode: multiply;
        }

        .container h2 {
            font-size: 35px;
            font-weight: 500;
            color: rgb(164, 30, 34);
            line-height: 42px;
        }

        .personal-details-col {
            font-weight: 500;
            border: 1px solid #000;
            border-radius: 8px;
            margin-right: 10px;
        }

        .personal-details-col h5 {
            margin-bottom: 15px;
            font-size: 30px;
            color: rgb(33, 37, 41);
            line-height: 36px;
        }

        .personal-details-col p {
            font-weight: 400;
            color: rgb(33, 37, 41);
        }
    </style>
    <div class="container m-5 main-div">
        <div class="sub-div">
            <div style="position: relative" class="container">
                <div class="row p-5">
                    <h2>Order Detail</h2>
                    <div class="row mt-3">
                        <div class="col-lg-5 p-3 mx-4 personal-details-col">
                            <h5>Invoice Details</h5>
                            <p><strong>Invoice</strong> : INV-OS-{{ $order->id }}</p>
                            <p><strong>Delivery Method</strong> : <span class="text-capitalize">
                                    {{ $order->payment_method }}</span></p>
                            <p><strong>Order Status</strong> :
                                <span
                                    class="btn btn-sm text-capitalize text-light
                                          @if ($order->order_status == 'pending') btn-warning 
                                          @elseif($order->order_status == 'cancel') btn-danger 
                                          @elseif($order->order_status == 'succeed') btn-success 
                                          @else btn-secondary @endif
                                      ">
                                    {{ $order->order_status }}
                                </span>
                            </p>

                            <p><strong>Date </strong> : {{ $order->created_at }}</p>
                        </div>
                        <div class="col-lg-5 p-3 personal-details-col">
                            <h5>Customer Details</h5>
                            <p><strong>Name</strong> : {{ $order->first_name }}</p>
                            <p><strong>Email</strong> : {{ $order->email }}</p>
                            <p><strong>Phone</strong> : {{ $order->phone }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-5 p-3 m-4 personal-details-col">
                            <h5>Shipping Details</h5>
                            <p><strong>Address</strong> : {{ $order->address }} ,{{ $order->city }} ,{{ $order->state }}
                            </p>
                        </div>
                        <div class="col-lg-5 p-3 my-4 personal-details-col">
                            <h5>Payment Details</h5>
                            <p><strong>Payment Method</strong> : Card</p>
                            <p><strong>Payment Status</strong> :
                                <span
                                    class="btn btn-sm text-capitalize text-light
                                    @if ($order->payment_status == 'pending') btn-warning 
                                    @elseif($order->payment_status == 'succeeded') btn-success 
                                    @else btn-secondary @endif
                                ">
                                    {{ $order->payment_status }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-10 p-3 m-4 personal-details-col">
                            <h5>Order Items</h5>
                            <table class="table">
                                <thead>
                                    <tr class="text-center">
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Ordered Weight(KG)</th>
                                        <th>Item Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderMeta as $meta)
                                        <tr class="text-center">
                                            <td>{{ $meta->product_name }} </td>
                                            <td>$ {{ $meta->total_price }} </td>
                                            <td>{{ $meta->weight }} </td>
                                            <td>$ {{ $order->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
