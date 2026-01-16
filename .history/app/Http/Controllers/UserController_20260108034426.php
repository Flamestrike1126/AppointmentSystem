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
}
