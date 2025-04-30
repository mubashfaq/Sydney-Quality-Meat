<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Mail\OtpMail;
use App\Jobs\SendEmailJob;
use Illuminate\Http\Request;
use App\Notifications\UserRegistered;
use App\Events\UserActivityEvent;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{

    public function show()
    {


        $users = User::whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        })->orderBy('id', 'desc')->paginate(5);
        return view('user.user_list', compact('users'));

    }

    public function customer()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('name', 'customer');
        })->orderBy('id', 'desc')->paginate(3);
        return view('user.customer', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('user.register', compact('roles'));

    }

    public function login()
    {
        return view('user.login');
    }

    public function store(Request $request)
    {
        // dd('asdf');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

        ]);

        $user->syncRoles($request->role);
        // event(new UserRegistered($user));
// dd($user);

        // Generate and send OTP
        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(1);
        $user->save();
        $details = [
            'email' => $user->email,
            'otp' => $otp,
        ];
        // dispatch(new SendEmailJob($details));
        // Send OTP email
        // Mail::to($user->email)->send(new OtpMail($otp));

        // Redirect to OTP verification page
        $user->notify(new UserRegistered($user));
        event(new UserActivityEvent('User registered: ' . $user->name));
        // dd('User registered: ' . $user->name);
        return redirect()->route('send-otp', ['email' => $user->email]);

    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();
        $user = User::updateOrCreate([
            'email' => $googleUser->getEmail(),
        ], [
            'name' => $googleUser->getName(),
            'google_id' => $googleUser->getId(),
        ]);

        Auth::login($user, true);
        return redirect()->route('show')->with('success', 'Login successful!');

    }

    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        $facebookUser = Socialite::driver('facebook')->user();
        $user = User::updateOrCreate([
            'email' => $facebookUser->getEmail(),
        ], [
            'name' => $facebookUser->getName(),
            'facebook_id' => $facebookUser->getId(),
        ]);

        Auth::login($user, true);
        return redirect()->route('show')->with('success', 'Login successful!');
    }

    public function loginUser(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // dd($credentials);


        if (Auth::attempt($credentials)) {
            event(new UserActivityEvent('User logged in: ' . Auth::user()->name));
            // dd('User logged in: ' . Auth::user()->name);
            return redirect()->route('show')->with('success', 'Login successful!');
        }

        return back()->with('error', 'Invalid credentials, please try again.');
    }



    public function delete($id)
    {

        User::where('id', $id)->delete();
        return redirect()->route('show')->with('success', 'User deleted successfully!');
        //
    }

    public function edit($id)
    {
        $user = User::where('id', $id)->first();
        $roles = Role::all();
        return view('user.user_edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user = User::find($id);
        $user->syncRoles($request->role);


        return redirect()->route('show')->with('success', 'User updated successfully!');
    }

    public function profile()
    {
        $roles = Role::pluck('name');
        return view('user.profile', compact('roles'));
    }

    public function logoutUser()
    {
        Auth::logout();
        return redirect()->route('login')->with('error', 'Logged out successfully!');
    }

}
