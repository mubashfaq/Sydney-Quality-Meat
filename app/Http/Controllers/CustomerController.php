<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{

    public function signUp()
    {
        return view('main.register');
    }

    public function signIn()
    {
        return view('main.signin');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'required|numeric',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'role' => 'customer',
            'phone' => $request->phone,
            'business_name' => $request->business_name,
            'business_email' => $request->business_email,
            'business_phone' => $request->business_phone,
            'business_address' => $request->business_address,
        ]);

        return redirect()->route('shop')->with('toast', [
            'message' => 'Welcome to Sydney Quality Meat!',
            'type' => 'success',
            'duration' => 3000
        ]);
    }

    public function loginCustomer(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);



        if (Auth::attempt($request->only('email', 'password'))) {
            // dd($credentials);

            session()->flash('toast', [
                'message' => 'Login Successful! 
                Welcome to Sydney Quality Meat!',
                'type' => 'success',
                'duration' => 3000
            ]);

            // dd($credentials);
            return redirect()->route('shop');
        }

        return back()->with('toast', [
            'message' => 'Login Failed!',
            'type' => 'error',
            'duration' => 3000
        ]);
    }

    public function logout()
    {
        Auth::logout();
        session()->flash('toast', [
            'message' => 'Logout Successful!',
            'type' => 'success',
            'duration' => 3000
        ]);
        return redirect()->route('shop');
    }

    public function myAccount()
    {
        $user = Auth::user();
        return view('main.my-account', compact('user'));
    }

    public function orderHistory()
    {
        $user = Auth::user();
        $orders = $user->orders()->with('orderMeta')->get();
        return view('main.order-history', compact('orders'));
    }

    public function orderDetail($id)
    {
        // $user = Auth::user();
        $order = Order::with('orderMeta')->find($id);
        return view('main.order-detail', compact('order'));
    }
}
