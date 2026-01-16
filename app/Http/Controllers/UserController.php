<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // Show user profile
   public function show($id)
{
    $user = User::findOrFail($id);
    
    // Get schedules for this user (using member_id = user id)
    $schedules = DB::table('schedule')
        ->where('member_id', $id)
        ->orWhere('email', $user->email)
        ->orderBy('date', 'desc')
        ->orderBy('Time', 'desc')
        ->get();
    
    $transactions = collect([]);
    
    return view('admin.users_show_table', compact('user', 'schedules', 'transactions'));
}



    // Reset password manually
    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Log reset
        DB::table('password_reset_logs')->insert([
            'admin_id' => Auth::id(),
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Password has been reset successfully.');
    }
    // In UserController.php
public function restrict(Request $request, $id)
{
    $request->validate([
        'type' => 'required|in:temporary,permanent',
        'days' => 'required_if:type,temporary|integer|min:1|max:365',
        'reason' => 'required|string|max:255'
    ]);

    $user = User::findOrFail($id);

    if ($request->type === 'temporary') {
        $days = (int) $request->days;
        $user->update([
            'is_blocked' => true,
            'blocked_until' => now()->addDays($days),
            'blocked_reason' => $request->reason,
        ]);
    } else {
        $user->update([
            'is_blocked' => true,
            'blocked_until' => null, // null = permanent
            'blocked_reason' => $request->reason,
        ]);
    }

    return back()->with('success', 'User restricted successfully.');
}

public function unblock($id)
{
    $user = User::findOrFail($id);
    
    $user->update([
        'is_blocked' => false,
        'blocked_until' => null,
        'blocked_reason' => null,
    ]);
    
    return back()->with('success', 'User unblocked successfully.');
}


}
