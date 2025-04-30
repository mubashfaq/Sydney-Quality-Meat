<?php

namespace App\Http\Controllers;

use Stripe\Charge;
use Stripe\Stripe;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            return redirect()->back()->with('toast', [
                'message' => 'Product already in cart!',
                'type' => 'error',
                'duration' => 3000
            ]);
        } else {
            Log::debug($cart);
            $cart[$id] = [
                "id" => $product->id,
                "name" => $product->name,
                "image" => $product->image,
                "quantity" => 1, // Default quantity
                "price" => $product->price, // Price per kg
                "weight" => $product->weight, // Default weight from DB
                "total_price" => $product->price * $product->weight // Calculate total price
            ];
        }

        // Calculate grand total
        $grandTotal = array_sum(array_column($cart, 'total_price'));

        session()->put('cart', $cart);
        session()->put('cart_total', $grandTotal); // Store grand total separately

        // dd(session()->get('cart_total'));

        return redirect()->back()->with('toast', [
            'message' => 'Product added to cart successfully!',
            'type' => 'success',
            'duration' => 3000
        ]);

    }





    public function cart()
    {
        return view('main.cart');
    }


    public function updateWeight(Request $request)
    {

        $cart = session()->get('cart', []);

        if (isset($cart[$request->id])) {
            $cart[$request->id]['weight'] = $request->weight;
            $cart[$request->id]['total_price'] = $cart[$request->id]['weight'] * $cart[$request->id]['price']; // Update total price
            session()->put('cart', $cart);

            // Recalculate grand total
            $grandTotal = array_sum(array_column($cart, 'total_price'));
            session()->put('cart_total', $grandTotal);
        }

        return response()->json([
            'success' => true,
            'new_price' => number_format($cart[$request->id]['total_price'], 2),
            'grand_total' => number_format(session('cart_total', 0), 2)
        ]);
    }

    // Remove item from cart
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);

            // Recalculate grand total
            $grandTotal = array_sum(array_column($cart, 'total_price'));
            session()->put('cart_total', $grandTotal);

            return response()->json([
                'success' => true,
                'message' => 'Product removed from cart successfully!',
                'grand_total' => number_format($grandTotal, 2)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Product not found in cart!'
        ]);
    }


    // Clear cart
    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('toast', [
            'message' => 'Cart cleared successfully!',
            'type' => 'success',
            'duration' => 3000
        ]);
    }

    public function checkout()
    {
        $user = auth()->user();
        return view('main.checkout',compact('user'));
    }

    

}
