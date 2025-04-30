<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OtpVerificationController extends Controller
{
    public function sendOtp(Request $request)
    {

        return view('auth.verify_otp', ['email' => $request->email]);
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        if ($user->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid OTP.']);
        }

        if (Carbon::parse($user->otp_expires_at)->isPast()) {
            return back()->withErrors(['otp' => 'OTP has expired.']);
        }

        // Mark email as verified and clear OTP
        $user->email_verified_at = now();
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();


        return redirect()->route('login')->with('success', 'Email verified successfully!');
    }

    public function resendOtp(Request $request)
    {
        // Validate the email
        $request->validate([
            'email' => 'required|email',
        ]);

        // Find the user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        // Check if OTP is expired
        if (Carbon::parse($user->otp_expires_at)->isPast()) {
            // OTP expired, generate and send new OTP
            $otp = rand(100000, 999999);
            $user->otp = $otp;
            $user->otp_expires_at = Carbon::now()->addMinutes(5); 
            $user->save();

            // Send the OTP to the user's email
            Mail::to($user->email)->send(new OtpMail($otp));

            return back()->with('info', 'A new OTP has been sent to your email.');
        }

        return back()->withErrors(['otp' => 'OTP is still valid. Please enter it.']);
    }

}
