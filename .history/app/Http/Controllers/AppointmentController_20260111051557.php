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
    public function index()
    {
        $services = DB::table('services')->get();

        $today = Carbon::today()->toDateString();

        $slotsTaken = Schedule::where('date', $today)
            ->where('status', 'approved')
            ->count();

        $totalSlots = 10;
        $slotsLeft = max(0, $totalSlots - $slotsTaken);

        return view('appointments.index', compact(
            'services',
            'slotsTaken',
            'slotsLeft',
            'totalSlots'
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
            'services'       => 'required|array|min:1'
        ]);

        $user = Auth::user();
        $date = $request->date;
        $time = date('H:i:s', strtotime($request->Time));

        /*
        |--------------------------------------------------------------------------
        | Check: User already booked on same day
        |--------------------------------------------------------------------------
        */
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

        /*
        |--------------------------------------------------------------------------
        | Check: Time already taken
        |--------------------------------------------------------------------------
        */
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

        /*
        |--------------------------------------------------------------------------
        | Check: Daily slot limit
        |--------------------------------------------------------------------------
        */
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

        /*
        |--------------------------------------------------------------------------
        | Create appointment
        |--------------------------------------------------------------------------
        */
        Schedule::create([
            'member_id'    => $user->id,
            'client_name'  => $user->name,
            'email'        => $user->email,
            'phone_number' => $request->contact_number,
            'date'         => $date,
            'Time'         => $time,
            'services'     => json_encode($request->services),
            'status'       => 'pending',
            'is_read'      => 0
        ]);

        return redirect()->back()->with('appointment_status', [
            'type'    => 'success',
            'title'   => 'Appointment Submitted',
            'message' => 'Your appointment has been submitted and is pending approval.'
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
    public function getBooked($date)
{
    $blockedDates = BlockedDate::pluck('date')->toArray();

    // Fetch already booked appointments for the selected date
    $booked = Appointment::whereDate('date', $date)->pluck('time')->toArray();

    return response()->json([
        'blockedDates' => $blockedDates,
        'bookedTimes' => $booked,
    ]);
}
}
