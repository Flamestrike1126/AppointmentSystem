<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\BlockedDate;

class AppointmentController extends Controller
{
    /**
     * Show user's appointments page
     */
    <?php
// In DashboardController@index()
public function index()
{
    $services = DB::table('services')->get();
    $today = Carbon::today()->toDateString();
    
    $slotsTaken = DB::table('schedule')
        ->where('date', $today)
        ->whereRaw('LOWER(TRIM(status)) = ?', ['approved'])
        ->count();

    $totalSlots = 10;
    $slotsLeft = max(0, $totalSlots - $slotsTaken);

    // ADD THESE LINES:
    $pendingAppointment = \App\Models\Schedule::where('member_id', auth()->id())
        ->whereIn('payment_status', ['unpaid', 'pending_verification'])
        ->orderBy('created_at', 'desc')
        ->first();

    $blockedDates = \App\Models\BlockedDate::where('is_active', 1)->pluck('date')->toArray();
    $updates = DB::table('clinic_updates')->latest()->limit(5)->get();

    return view('dashboard', compact(
        'services', 'slotsTaken', 'slotsLeft', 'totalSlots', 
        'blockedDates', 'updates', 'pendingAppointment' // ADD THIS
    ));
}



    /**
     * Return booked times for a specific date (AJAX)
     */
    public function getBooked($date)
    {
        $bookedTimes = Schedule::where('date', $date)
            ->where('status', 'approved')
            ->pluck('Time')
            ->toArray();

        $slotsTaken = count($bookedTimes);
        $totalSlots = 10;

        return response()->json([
            'bookedTimes' => $bookedTimes,
            'slotsLeft'   => max(0, $totalSlots - $slotsTaken)
        ]);
    }

    /**
     * Store a new appointment
     */
    public function store(Request $request)
{
    $request->validate([
        'date'           => 'required|date',
        'Time'           => 'required|string',
        'contact_number' => 'required|string',
        'services'       => 'required|array|min:1',
        'services.*' => 'exists:services,service_id'

        
    ]);

    $user = Auth::user();
    $date = $request->date;

    // Blocked date check
    if (BlockedDate::where('date', $date)->exists()) {
        return $this->fail(
            'Appointment Failed',
            'The selected date is unavailable.',
            $request,
            $request->Time
        );
    }

    // Anti-spam: Check unpaid/pending booking
    $unpaidExists = Schedule::where('member_id', $user->id)
        ->whereIn('payment_status', ['unpaid','pending_verification'])
        ->exists();

    if ($unpaidExists) {
        return $this->fail(
            'Booking Failed',
            'You already have an unpaid or pending appointment. Complete payment first.',
            $request,
            $request->Time
        );
    }

    $time = date('H:i:s', strtotime($request->Time));

    // Already booked on same day
    $alreadyBooked = Schedule::where('member_id', $user->id)
        ->where('date', $date)
        ->exists();

    if ($alreadyBooked) {
        return $this->fail(
            'Appointment Failed',
            'You already have an appointment for this date.',
            $request,
            $time
        );
    }

    // Time slot taken
    $timeTaken = Schedule::where('date', $date)
        ->where('Time', $time)
        ->where('status', 'approved')
        ->exists();

    if ($timeTaken) {
        return $this->fail(
            'Appointment Failed',
            'This time slot is already taken.',
            $request,
            $time
        );
    }

    // Daily slot limit
    $slotsTaken = Schedule::where('date', $date)
        ->where('status', 'approved')
        ->count();

    if ($slotsTaken >= 10) {
        return $this->fail(
            'Appointment Failed',
            'No available slots for the selected date.',
            $request,
            $time
        );
    }

    
   
    // Generate reference code
    $referenceCode = 'APPT-' . strtoupper(uniqid());


    // Create appointment
    Schedule::create([
        'member_id'      => $user->id,
        'client_name'    => $user->name,
        'email'          => $user->email,
        'phone_number'   => $request->contact_number,
        'date'           => $date,
        'Time'           => $time,
        'services'       => json_encode($request->services),
        'status'         => 'pending',
        'is_read'        => 0,
        'reference_code' => $referenceCode,
        'payment_status' => 'unpaid',
    ]);

    return redirect()->back()->with('appointment_status', [
        'type'    => 'success',
        'title'   => 'Appointment Submitted',
        'message' => "Your appointment has been submitted. Use reference code <strong>{$referenceCode}</strong> to pay via GCash."
    ]);
}
public function uploadProof(Request $request)
{
    $request->validate([
        'reference_code' => 'required|exists:schedule,reference_code',
        'payment_proof'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);
    
   $appointment = Schedule::where('reference_code', $request->reference_code)
    ->where('member_id', Auth::id())
    ->firstOrFail();

    if ($request->hasFile('payment_proof')) {
        $path = $request->file('payment_proof')->store('payment_proofs','public');
        $appointment->payment_proof = $path;
    }

    $appointment->payment_status = 'pending_verification';
    $appointment->save();

    return redirect()->back()->with('appointment_status', [
        'type'    => 'success',
        'title'   => 'Payment Submitted',
        'message' => 'Your payment proof has been submitted. Admin will verify it shortly.'
    ]);
}

public function processPayment(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'Time' => 'required|string',
        'contact_number' => 'required|string',
        'services' => 'required|json',
        'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'reference_code' => 'required|string',
    ]);

    $user = Auth::user();
    $date = $request->date;
    $services = json_decode($request->services, true);
    $time = date('H:i:s', strtotime($request->Time));

    // ✅ COPY ALL VALIDATION FROM store()
    if (BlockedDate::where('date', $date)->exists()) {
        return $this->fail('Appointment Failed', 'Date unavailable.', $request, $time);
    }

    $unpaidExists = Schedule::where('member_id', $user->id)
        ->whereIn('payment_status', ['unpaid','pending_verification'])->exists();
    if ($unpaidExists) {
        return $this->fail('Booking Failed', 'Complete existing payment first.', $request, $time);
    }

    $alreadyBooked = Schedule::where('member_id', $user->id)->where('date', $date)->exists();
    if ($alreadyBooked) {
        return $this->fail('Appointment Failed', 'Already booked this date.', $request, $time);
    }

    $timeTaken = Schedule::where('date', $date)->where('Time', $time)->where('status', 'approved')->exists();
    if ($timeTaken) {
        return $this->fail('Appointment Failed', 'Time slot taken.', $request, $time);
    }

    $slotsTaken = Schedule::where('date', $date)->where('status', 'approved')->count();
    if ($slotsTaken >= 10) {
        return $this->fail('Appointment Failed', 'No slots available.', $request, $time);
    }

    // ✅ SAVE WITH PAYMENT PROOF
    $path = $request->file('payment_proof')->store('payment_proofs', 'public');

    Schedule::create([
        'member_id' => $user->id,
        'client_name' => $user->name,
        'email' => $user->email,
        'phone_number' => $request->contact_number,
        'date' => $date,
        'Time' => $time,
        'services' => json_encode($services),
        'status' => 'pending',
        'is_read' => 0,
        'reference_code' => $request->reference_code,
        'payment_status' => 'pending_verification',
        'payment_proof' => $path,
    ]);

    return redirect()->back()->with('appointment_status', [
        'type' => 'success',
        'title' => '✅ Success!',
        'message' => "Appointment & payment submitted! Ref: <strong>{$request->reference_code}</strong>"
    ]);
}

    /**
     * Handle failed appointment attempts
     */
    private function fail($title, $message, Request $request, $time)
    {
        $user = Auth::user();

        DB::table('failed_schedules')->insert([
            'member_id'     => $user->id,
            'email'         => $user->email,
            'client_name'   => $user->name,
            'phone_number'  => $request->contact_number,
            'date'          => $request->date,
            'Time'          => $time,
            'status'        => 'failed',
            'is_read'       => 0,
            'services'      => json_encode($request->services),
            'admin_comment' => $message,
            'created_at'    => now(),
            'updated_at'    => now()
        ]);

        return redirect()->back()->with('appointment_status', [
            'type'    => 'failed',
            'title'   => $title,
            'message' => $message
        ]);
    }
    
}
