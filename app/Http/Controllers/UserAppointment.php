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
    public function reschedule(Request $request, $id)
{
    $request->validate([
        'reschedule_date' => 'required|date',
        'reschedule_time' => 'required',
        'reason'          => 'required|string|max:255',
        'notes'           => 'nullable|string|max:500',
    ]);

    $appointment = Schedule::where('id', $id)
        ->where('member_id', auth()->id())
        ->firstOrFail();

    if (!in_array($appointment->status, ['pending', 'approved'])) {
        return back()->with('error', 'You cannot reschedule this appointment.');
    }

    $appointment->update([
        'status' => 'reschedule_requested',
        'reschedule_date' => $request->reschedule_date,
        'reschedule_time' => $request->reschedule_time,
        'reschedule_reason' => $request->reason,
        'reschedule_notes' => $request->notes,
        'reschedule_requested_at' => now(),
    ]);

    return back()->with('success', 'Reschedule request submitted. Please wait for approval.');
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
