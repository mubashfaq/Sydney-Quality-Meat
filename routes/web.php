<?php

use App\Mail\RegistrationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OtpVerificationController;


// Route::get('/welcome', function (): View {
//     return view(view: 'welcome');
// });


Route::get('/test', function () {
    return view('welcome');
})->name('welcome');
Route::controller(OrderController::class)->group(function () {
    Route::post('order', 'store')->name('order');
    Route::get('/orderSuccess/{id}', 'orderSuccess')->name('orderSuccess');
});


Route::get('/index', [ProductController::class, 'index'])->name('index');
Route::get('/detail{id}', [ProductController::class, 'detail'])->name('detail');
Route::get('/shop', [ProductController::class, 'shop'])->name('shop');

Route::controller(CartController::class)->group(function () {
    Route::get('addToCart{id}', 'addToCart')->name('addToCart');
    Route::get('cart', 'cart')->name('cart');
    Route::post('updateWeight', 'updateWeight')
        ->name('updateWeight');
    Route::get('clearCart', 'clear')->name('clearCart');
    Route::post('removeCart', 'remove')->name('removeCart');
    Route::get('checkout', 'checkout')->name('checkout');

});




Route::get('/send-otp', [OtpVerificationController::class, 'sendOtp'])->name('send-otp');
Route::post('/verify-otp', [OtpVerificationController::class, 'verifyOtp'])->name('verify-otp');
// Route to resend OTP
Route::post('/resend-otp', [OtpVerificationController::class, 'resendOtp'])
    ->name('resend-otp');


Route::controller(CustomerController::class)->group(function () {
    Route::get('customer/signup', 'signUp')->name('customerSignUp');
    Route::post('customer/insert', 'store')->name('customerInsert');
    Route::get('customer/login', 'signIn')->name('customerLogin');
    Route::post('customer/login/view', 'loginCustomer')->name('loginCustomer');
    Route::get('customer/logout', 'logout')->name('customerLogout');
});
Route::get('/my-account', [CustomerController::class, 'myAccount'])
    ->name('myAccount')->middleware('customerAuth');
Route::get('/order-history', [CustomerController::class, 'orderHistory'])
    ->name('orderHistory')->middleware('customerAuth');
Route::get('/order-detail/{id}', [CustomerController::class, 'orderDetail'])
    ->name('orderDetail')->middleware('customerAuth');

// Google and Facebook Authentication
Route::get('auth/google', [UserController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [UserController::class, 'handleGoogleCallback']);

Route::get('/auth/facebook', [UserController::class, 'redirectToFacebook'])
    ->name('facebook.login');
Route::get('/auth/facebook/callback', [UserController::class, 'handleFacebookCallback']);


Route::controller(UserController::class)->group(function () {
    Route::get('/register', 'create')->name('register');
    Route::get('/login', 'login')->name('login');
    Route::post('insertUser', 'store')->name('insertUser');
    Route::post('loginUser', 'loginUser')->name('loginUser')
        ->middleware('throttle:2,1');
    Route::get('logoutUser', 'logoutUser')->name('logoutUser');



    Route::middleware('auth')->group(function () {
        Route::get('show', 'show')
            ->name('show');
        Route::get('profile', 'profile')->name('profile');
        Route::get('customer', 'customer')
            ->name('customer');
        Route::delete('userDelete{id}', 'delete')
            ->name('userDelete');
        Route::get('/userEdit{id}', 'edit')
            ->name('userEdit');
        Route::put('/userUpdate{id}', 'update')
            ->name('userUpdate');
    });
});


Route::controller(ProductController::class)->group(function () {

    Route::get('product', 'show')->name('product');
    Route::get('productCreate', 'create')->name('productCreate');
    Route::post('insertProduct', 'store')->name('insertProduct');
    Route::get('productEdit{id}', 'edit')->name('productEdit');
    Route::put('productUpdate{id}', 'update')->name('productUpdate');
    Route::delete('productDelete{id}', 'delete')->name('productDelete');
    Route::post('/update-stock', 'updateStock')->name('updateStock');

});


Route::controller(CategoryController::class)->group(function () {
    Route::get('category', 'category')->name('category');
    Route::get('categoryCreate', 'create')->name('categoryCreate');
    Route::post('categoryInsert', 'store')->name('categoryInsert');
    Route::get('categoryEdit{id}', 'edit')->name('categoryEdit');
    Route::put('categoryUpdate{id}', 'update')->name('categoryUpdate');
    Route::delete('categoryDelete{id}', 'destroy')->name('categoryDelete');
});