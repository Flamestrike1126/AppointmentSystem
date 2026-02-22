<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
{
   $request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
    'gender' => ['required', 'string', 'max:10'],
    'age' => ['required', 'integer', 'min:1'],
    'address' => ['required', 'string', 'max:255'],
    'contact_number' => ['required', 'string', 'max:15'],
], [
    'email.unique' => 'This email is already registered. Please log in instead.',
]);


    // ✅ SERVER-SIDE OTP verified check
    if (!Cache::get('otp_verified_'.$request->email)) {
        return back()
            ->withErrors(['email' => 'Please verify your email OTP before registering.'])
            ->withInput();
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'gender' => $request->gender,
        'age' => $request->age,
        'address' => $request->address,
        'contact_number' => $request->contact_number,
    ]);

    // ✅ clear the verified flag after account creation
    Cache::forget('otp_verified_'.$request->email);

    event(new Registered($user));
    Auth::login($user);

    return redirect(RouteServiceProvider::HOME);
}

    
}
