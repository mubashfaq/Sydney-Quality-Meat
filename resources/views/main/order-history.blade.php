@extends('layouts.banner')
@section('title', 'Order History')
@section('banner')
    <style>
        .main-div {
            position: relative;
            background: #f6f2ec;
            padding: 452px 60px 60.73px;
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

        .row-spacing {
            height: 50px;
            margin-top: 20px;
        }

        .table-spacing {
            border-collapse: separate;
            border-spacing: 0 10px;
        }
    </style>

    <div class="container m-5 main-div">
        <div class="sub-div">
            <div style="position: relative" class="container">
                <div class="row p-5">
                    <h2>Order History</h2>
                    <div class="col-md-12">
                        @if ($orders->isEmpty())
                            <p>You have no orders yet.</p>
                        @else
                            <table class="table table-spacing">
                                <thead>
                                    <tr class="text-center">
                                        <th>Order ID</th>
                                        <th>Product Name</th>
                                        <th>Date</th>
                                        <th>Ordered Price</th>
                                        <th>Payment Status</th>
                                        <th>Delivery Method</th>
                                        <th>Order Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        @foreach ($order->orderMeta as $meta)
                                            <tr class="row-spacing ">
                                                <td>{{ $order->id }}</td>
                                                <td>{{ $meta->product_name }}</td>
                                                <td class="text-align-left">{{ $order->created_at }}</td>
                                                <td>$ {{ $order->total }}</td>
                                                <td class="text-capitalize">{{ $order->payment_status }}</td>
                                                <td class="text-capitalize">{{ $order->payment_method }}</td>
                                                <td class="text-capitalize">{{ $order->order_status }}</td>
                                                <td><a href="{{ route('orderDetail', $order->id) }}" class="order-now">View
                                                        Details</a></td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
