<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
   public function send(Request $request)
{
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    $email = $request->email;

    // ✅ If email already registered, don't send OTP
    if (User::where('email', $email)->exists()) {
        return response()->json([
            'message' => 'This email is already registered. Please log in instead.'
        ], 422);
    }

    // 🚫 Prevent spam (1 minute lock)
    if (Cache::has('otp_resend_lock_'.$email)) {
        return response()->json([
            'message' => 'Please wait 60 seconds before requesting another OTP.'
        ], 429);
    }

    $otp = (string) random_int(100000, 999999);

    Cache::put('otp_'.$email, $otp, now()->addMinutes(5));
    Cache::put('otp_resend_lock_'.$email, true, now()->addSeconds(60));

    Mail::to($email)->send(new SendOtpMail((int)$otp));

    return response()->json(['message' => 'OTP sent successfully']);
}

    public function verify(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp'   => ['required', 'digits:6'],
        ]);

        $storedOtp = Cache::get('otp_'.$request->email);

        if (!$storedOtp) {
            return response()->json(['message' => 'OTP expired or not found'], 400);
        }

        if ($storedOtp !== $request->otp) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        Cache::put('otp_verified_'.$request->email, true, now()->addMinutes(10));
        Cache::forget('otp_'.$request->email);

        return response()->json(['message' => 'OTP verified']);
    }
}
