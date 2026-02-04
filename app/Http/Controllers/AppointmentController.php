<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\BlockedDate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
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
    
    // Fetch blocked dates
    $blockedDates = BlockedDate::pluck('date')->toArray();
    $updates = DB::table('clinic_updates')->latest()->limit(5)->get();
    return view('appointments.index', compact(
        'services',
        'slotsTaken',
        'slotsLeft',
        'totalSlots',
        'blockedDates', // pass to view
        'updates'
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
public function getUserEvents()
{
    // Fetch appointments for the logged-in user
    $appointments = \App\Models\Schedule::where('member_id', auth()->id())->get();

    $events = $appointments->map(function ($app) {
        return [
            'title' => 'Appointment: ' . $app->status,
            'start' => $app->date . 'T' . $app->Time, // Ensure format is YYYY-MM-DDTHH:MM:SS
            'color' => $app->status === 'approved' ? '#10b981' : '#f59e0b',
        ];
    });

    return response()->json($events);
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
    public function createPaymongoCheckout(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'Time' => 'required|string',
        'contact_number' => 'required|string',
        'services' => 'required|json',
        'notes' => 'nullable|string',
    ]);

    $user = Auth::user();
    $date = $request->date;
    $services = json_decode($request->services, true);
    $time = date('H:i:s', strtotime($request->Time));

    // ✅ SAME VALIDATIONS YOU ALREADY USE
    if (BlockedDate::where('date', $date)->exists()) {
        return response()->json(['message' => 'Date unavailable.'], 422);
    }

    $unpaidExists = Schedule::where('member_id', $user->id)
        ->whereIn('payment_status', ['unpaid','pending_verification','pending_payment'])
        ->exists();

    if ($unpaidExists) {
        return response()->json(['message' => 'You already have an unpaid/pending appointment.'], 422);
    }

    $alreadyBooked = Schedule::where('member_id', $user->id)
        ->where('date', $date)
        ->exists();

    if ($alreadyBooked) {
        return response()->json(['message' => 'Already booked this date.'], 422);
    }

    // IMPORTANT: right now you only block approved slots.
    // To prevent double booking while someone is paying, include pending too:
    $timeTaken = Schedule::where('date', $date)
        ->where('Time', $time)
        ->whereIn('status', ['pending', 'approved'])
        ->exists();

    if ($timeTaken) {
        return response()->json(['message' => 'Time slot taken.'], 422);
    }

    $slotsTaken = Schedule::where('date', $date)
        ->whereIn('status', ['pending','approved'])
        ->count();

    if ($slotsTaken >= 10) {
        return response()->json(['message' => 'No slots available.'], 422);
    }

    // ✅ Create schedule FIRST (pending payment)
    $referenceCode = 'APPT-' . Str::upper(Str::random(12));

    $appointment = Schedule::create([
        'member_id'      => $user->id,
        'client_name'    => $user->name,
        'email'          => $user->email,
        'phone_number'   => $request->contact_number,
        'date'           => $date,
        'Time'           => $time,
        'services'       => json_encode($services),
        'status'         => 'pending',
        'is_read'        => 0,
        'reference_code' => $referenceCode,
        'payment_status' => 'pending_payment',
        'payment_proof'  => null,
    ]);

    // ✅ PayMongo Checkout Session (₱50 => 5000 centavos)
    $secret = config('services.paymongo.secret');

    $payload = [
        "data" => [
            "attributes" => [
                "description" => "Reservation Fee",
                "payment_method_types" => ["gcash"],
                "line_items" => [
                    [
                        "name" => "Reservation Fee",
                        "quantity" => 1,
                        "amount" => 5000,
                        "currency" => "PHP",
                    ]
                ],
                "success_url" => config('app.url') . "/payment/success?ref=" . $referenceCode,
                "cancel_url"  => config('app.url') . "/payment/cancel?ref=" . $referenceCode,
                "metadata" => [
                    "reference_code" => $referenceCode,
                    "schedule_id" => $appointment->id,
                    "member_id" => $user->id,
                ],
            ]
        ]
    ];

    $resp = Http::withBasicAuth($secret, '')
        ->acceptJson()
        ->asJson()
        ->post('https://api.paymongo.com/v1/checkout_sessions', $payload);

    if (!$resp->successful()) {
        // rollback created appointment if checkout fails
        $appointment->delete();

        return response()->json([
            'message' => 'PayMongo error creating checkout.',
            'details' => $resp->json(),
        ], 422);
    }

    $checkoutId = data_get($resp->json(), 'data.id');
    $checkoutUrl = data_get($resp->json(), 'data.attributes.checkout_url');

    $appointment->paymongo_checkout_id = $checkoutId;
    $appointment->save();

    return response()->json([
        'checkout_url' => $checkoutUrl,
        'reference_code' => $referenceCode,
    ]);
}
public function paymentSuccess(Request $request)
{
    // NOTE: success_url does NOT guarantee paid; webhook is the source of truth.
    return redirect()->route('my_appointments')->with('appointment_status', [
        'type' => 'success',
        'title' => 'Payment Processing',
        'message' => 'We received your checkout result. Please wait for confirmation.'
    ]);
}

public function paymentCancel(Request $request)
{
    return redirect()->route('appointments.index')->with('appointment_status', [
        'type' => 'failed',
        'title' => 'Payment Cancelled',
        'message' => 'You cancelled the payment.'
    ]);
}
public function paymongoWebhook(Request $request)
{
    // PayMongo sends a signature header. We verify it.
    $webhookSecret = config('services.paymongo.webhook_secret');
    $signatureHeader = $request->header('Paymongo-Signature');

    if (!$signatureHeader || !$webhookSecret) {
        return response('Missing webhook signature/secret', 400);
    }

    $payload = $request->getContent();

    // PayMongo format is usually: "t=timestamp,v1=signature"
    $parts = collect(explode(',', $signatureHeader))
        ->map(fn($p) => trim($p))
        ->mapWithKeys(function ($p) {
            [$k, $v] = array_pad(explode('=', $p, 2), 2, null);
            return [$k => $v];
        });

    $timestamp = $parts->get('t');
    $v1 = $parts->get('v1');

    if (!$timestamp || !$v1) {
        return response('Invalid signature header', 400);
    }

    $signedPayload = $timestamp . '.' . $payload;
    $computed = hash_hmac('sha256', $signedPayload, $webhookSecret);

    if (!hash_equals($computed, $v1)) {
        return response('Invalid signature', 401);
    }

    $event = $request->input('data.attributes.type');

    // We only care about "checkout_session.payment.paid"
    if ($event === 'checkout_session.payment.paid') {
        $checkoutId = $request->input('data.attributes.data.id'); // checkout session id
        $paymentIntentId = $request->input('data.attributes.data.attributes.payment_intent.id');
        $referenceCode = $request->input('data.attributes.data.attributes.metadata.reference_code');

        // Find schedule by checkout_id or ref
        $appointment = Schedule::where('paymongo_checkout_id', $checkoutId)
            ->orWhere('reference_code', $referenceCode)
            ->first();

        if ($appointment) {
            $appointment->payment_status = 'paid';
            $appointment->paymongo_payment_intent_id = $paymentIntentId;
            $appointment->paid_at = now();
            $appointment->save();
        }
    }

    return response('ok', 200);
}

    
}
