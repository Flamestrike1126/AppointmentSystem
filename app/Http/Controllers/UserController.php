<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PosTransaction;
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

    $transactions = PosTransaction::query()
        ->with(['user', 'items'])
        ->where(function ($q) use ($user, $id) {
            $q->where('user_id', $id);

            if (!empty($user->email)) {
                $q->orWhere('customer_email', $user->email);
            }

            if (!empty($user->contact_number)) {
                $q->orWhere('customer_phone', $user->contact_number);
            }

            if (!empty($user->name)) {
                // Legacy walk-in records may have only a customer name.
                $q->orWhere(function ($nameMatch) use ($user) {
                    $nameMatch->whereNull('user_id')
                        ->whereNull('customer_email')
                        ->whereNull('customer_phone')
                        ->where('customer_name', $user->name);
                });
            }
        })
        ->latest('id')
        ->get();

    // Build product labels in bulk so purchase items are readable.
    $allItems = $transactions->pluck('items')->flatten(1);
    $groupedIds = [
        'frames' => $allItems->filter(fn ($i) => ($i->source ?? 'products') === 'frames')->pluck('product_id')->unique()->values(),
        'lenses' => $allItems->filter(fn ($i) => ($i->source ?? 'products') === 'lenses')->pluck('product_id')->unique()->values(),
        'services' => $allItems->filter(fn ($i) => ($i->source ?? 'products') === 'services')->pluck('product_id')->unique()->values(),
        'products' => $allItems->filter(fn ($i) => !in_array(($i->source ?? 'products'), ['frames', 'lenses', 'services'], true))->pluck('product_id')->unique()->values(),
    ];

    $labels = [
        'frames' => DB::table('frames')
            ->whereIn('id', $groupedIds['frames'])
            ->get()
            ->mapWithKeys(fn ($row) => [(int) $row->id => trim(($row->brand ?? '') . ' - ' . ($row->type ?? ''), ' -') ?: 'Frame #' . $row->id]),
        'lenses' => DB::table('lenses')
            ->whereIn('id', $groupedIds['lenses'])
            ->get()
            ->mapWithKeys(fn ($row) => [(int) $row->id => trim(($row->brand ?? '') . ' - ' . ($row->type ?? ''), ' -') ?: 'Lens #' . $row->id]),
        'services' => DB::table('services')
            ->whereIn('id', $groupedIds['services'])
            ->get()
            ->mapWithKeys(fn ($row) => [(int) $row->id => (string) ($row->service_name ?? ('Service #' . $row->id))]),
        'products' => DB::table('products')
            ->whereIn('id', $groupedIds['products'])
            ->get()
            ->mapWithKeys(fn ($row) => [(int) $row->id => (string) ($row->name ?? ('Item #' . $row->id))]),
    ];

    $transactions->each(function ($tx) use ($labels) {
        $tx->items->each(function ($item) use ($labels) {
            $source = strtolower((string) ($item->source ?? 'products'));
            if (!in_array($source, ['frames', 'lenses', 'services', 'products'], true)) {
                $source = 'products';
            }

            $itemId = (int) ($item->product_id ?? 0);
            $item->display_name = $labels[$source][$itemId] ?? ('Item #' . $itemId);
        });
    });

    $paidTotalSpent = (float) $transactions
        ->where('payment_status', 'paid')
        ->sum(fn ($tx) => (float) ($tx->final_amount ?? 0));

    return view('admin.users_show_table', compact(
        'user',
        'schedules',
        'transactions',
        'paidTotalSpent'
    ));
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
