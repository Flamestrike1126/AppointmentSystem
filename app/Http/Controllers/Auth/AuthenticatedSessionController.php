<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login form.
     */
    public function create()
    {
        return view('auth.login'); // Make sure this view exists
    }

    /**
     * Handle an incoming authentication request.
     */
    /**
 * Handle an incoming authentication request.
 */
public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');
    $remember = $request->boolean('remember');

    // First attempt authentication
    if (!Auth::attempt($credentials, $remember)) {
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    // Get the authenticated user
    $user = Auth::user();

    // **NEW: Check if user is restricted**
    if ($user->isRestricted()) {
        // Log them out immediately
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return back()->withErrors([
            'email' => 'Your account is currently restricted. Please contact administrator.',
        ])->withInput($request->only('email'));
    }

    // Regenerate session for successful login
    $request->session()->regenerate();

    // If remember was not selected, clear any old recaller cookie/token.
    if (! $remember) {
        $guard = Auth::guard();
        if (method_exists($guard, 'getRecallerName')) {
            Cookie::queue(Cookie::forget($guard->getRecallerName()));
        }
        $user->setRememberToken(null);
        $user->save();
    }

    // Role-based redirect
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('dashboard');
}

    /**
     * Log the user out and invalidate the session.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
