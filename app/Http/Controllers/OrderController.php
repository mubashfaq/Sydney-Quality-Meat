<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderMeta;
use Illuminate\Http\Request;

class OrderController extends Controller
{
  public function store(Request $request )
  {

    // Validate incoming request data
    // $request->validate([
    //     'first_name' => 'required|string',
    //     'last_name' => 'required|string',
    //     'email' => 'required|email',
    //     'phone' => 'required|string',
    //     'address' => 'required|string',
    //     'city' => 'required|string',
    //     'state' => 'required|string',
    //     'country' => 'nullable|string',
    //     'zip' => 'required|string',
    //     'suburb' => 'nullable|string',
    //     'order_note' => 'nullable|string',
    //     'payment_method' => 'required|string|in:cod,stripe', // Validate allowed methods
    // ]);

    // Retrieve cart details
    $cart = session('cart', []);
    $subtotal = session('cart_total', 0);
    $totalGST = 23.00;
    $deliveryCharges = 12.00;
    $total = $subtotal + $totalGST + $deliveryCharges;

    if (empty($cart)) {
      // dd('Your cart is empty!');
      return back()->with('error', 'Your cart is empty!');
    }



    // Create order record
    $order = Order::create([
      'user_id' => auth()->id() ?? 0, // Store as null if not logged in
      'first_name' => $request->first_name,
      'last_name' => $request->last_name,
      'email' => $request->email,
      'phone' => $request->phone,
      'address' => $request->address,
      'city' => $request->city,
      'state' => $request->state,
      'country' => $request->country,
      'zip' => $request->zip,
      'suburb' => $request->suburb,
      'order_note' => $request->order_note,
      'payment_status' => 'pending',
      'order_status' => 'pending',
      'subtotal' => $subtotal,
      'total_GST' => $totalGST,
      'total' => $total,
      'stripe_payment_method_id' => null,
      'stripe_customer_id' => null,
      'payment_method' => $request->payment_method,
      'delivery_charges' => $deliveryCharges,
      'deliverd_price' => null,
    ]);

    // Store order meta (each product in cart)
    foreach ($cart as $id => $details) {
      OrderMeta::create([
        'order_id' => $order->id,
        'product_id' => $id,
        'product_name' => $details['name'],
        'weight' => $details['weight'],
        'deliverl_weight' => $details['weight'], // Ensure correct weight
        'price' => $details['price'],
        'total_price' => $details['price'] * $details['weight'],
      ]);
    }

    $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
    $charge = $stripe->charges->create([
      'amount' => $total * 100,
      'currency' => 'usd',
      'source' => $request->stripeToken,
      'description' => "Payment for Order #{$order->id}",
      'receipt_email' => $request->email,
      // 'status' => 'paid',
    ]);

    // dd($charge);



    // Update order with Stripe payment details
    $order->update([
      'stripe_payment_method_id' => $charge->id,
      'stripe_customer_id' => $charge->customer ?? null,
      'payment_status' => $charge->status, // Update payment status
    ]);

    $message = "Order placed successfully! Payment Completed.";


    // Clear cart session after order placement
    session()->forget(['cart', 'cart_total']);



    return redirect()->route('orderSuccess',['id' => $order->id])->with('toast', [
      'message' => $message,
      'type' => 'success',
      'duration' => 3000
    ]);


  }

  public function orderSuccess($id)
  {
    $order = Order::findOrFail($id);
    $detail = OrderMeta::where('order_id', $order->id)->get();
    return view('main.order-success', compact('order', 'detail'));
  }
}
