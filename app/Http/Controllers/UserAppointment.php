<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class Userappointment extends Controller
{
    public function index()
    {
        $appointments = Schedule::where('member_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('my_appointments.index', compact('appointments'));
    }

    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'notes'  => 'nullable|string|max:500',
        ]);

        $appointment = Schedule::where('id', $id)
            ->where('member_id', auth()->id())
            ->firstOrFail();

        // Build admin_comment text
        $comment = 'Cancelled by user: ' . $request->reason;

        if ($request->filled('notes')) {
            $comment .= ' | Notes: ' . $request->notes;
        }

        $appointment->update([
            'status'        => 'cancelled',
            'admin_comment' => $comment,
        ]);

        return redirect()
            ->route('my_appointments')
            ->with('success', 'Appointment cancelled successfully.');
    }
}
