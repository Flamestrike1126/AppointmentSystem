<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\BlockedDate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    private const SAME_DAY_MIN_LEAD_HOURS = 2;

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

        $blockedDates = BlockedDate::pluck('date')->toArray();
        $updates = DB::table('clinic_updates')->latest()->limit(5)->get();

        return view('my_appointments.index', compact(
            'services',
            'slotsTaken',
            'slotsLeft',
            'totalSlots',
            'blockedDates',
            'updates'
        ));
    }

    /**
     * Return booked times for a specific date (AJAX)
     */
    public function getBooked($date)
    {
        $bookedTimes = Schedule::where('date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('Time')
            ->toArray();

        $bookedTimesDisplay = collect($bookedTimes)->map(function ($time) {
            try {
                return Carbon::parse($time)->format('g:i A');
            } catch (\Throwable $e) {
                return $time;
            }
        })->values()->toArray();

        $sameDayBlockedTimes = [];
        $cutoffLabel = null;
        try {
            $targetDate = Carbon::parse($date)->toDateString();
            if ($targetDate === now()->toDateString()) {
                $cutoff = now()->addHours(self::SAME_DAY_MIN_LEAD_HOURS);
                $slotTimes = ['8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM', '1:00 PM', '2:00 PM', '3:00 PM', '4:00 PM', '5:00 PM'];
                foreach ($slotTimes as $slot) {
                    $slotDateTime = Carbon::parse($targetDate . ' ' . $slot);
                    if ($slotDateTime->lt($cutoff)) {
                        $sameDayBlockedTimes[] = $slot;
                    }
                }
                $cutoffLabel = $cutoff->format('g:i A');
            }
        } catch (\Throwable $e) {
            $sameDayBlockedTimes = [];
            $cutoffLabel = null;
        }

        $slotsTaken = count($bookedTimes);
        $totalSlots = 10;

        return response()->json([
            'bookedTimes' => $bookedTimes,
            'bookedTimesDisplay' => $bookedTimesDisplay,
            'slotsLeft'   => max(0, $totalSlots - $slotsTaken),
            'sameDayBlockedTimes' => $sameDayBlockedTimes,
            'cutoffLabel' => $cutoffLabel,
        ]);
    }

    /**
     * Store a new appointment (NO PAYMONGO — your old flow)
     */
    public function store(Request $request)
    {
        $request->validate([
            'date'           => 'required|date|after_or_equal:today',
            'Time'           => 'required|string',
            'contact_number' => 'required|string',
            'services'       => 'required|array|min:1',
            'services.*'     => 'exists:services,service_id'
        ]);

        $user = Auth::user();
        $date = $request->date;

        if (BlockedDate::where('date', $date)->exists()) {
            return $this->fail('Appointment Failed', 'The selected date is unavailable.', $request, $request->Time);
        }

        $unpaidExists = Schedule::where('member_id', $user->id)
            ->whereIn('payment_status', ['unpaid','pending_verification','pending_payment','paid'])


            ->exists();

        if ($unpaidExists) {
            return $this->fail(
                'Booking Failed',
                'You already have an unpaid/pending appointment. Go to My Appointments and click Pay Now or Resume Payment to continue.',
                $request,
                $request->Time
            );
        }

        $time = date('H:i:s', strtotime($request->Time));

        $timingError = $this->validateRequestedScheduleTiming($date, $request->Time);
        if ($timingError) {
            return $this->fail('Appointment Failed', $timingError, $request, $time);
        }

        $alreadyBooked = Schedule::where('member_id', $user->id)
            ->where('date', $date)
            ->exists();

        if ($alreadyBooked) {
            return $this->fail('Appointment Failed', 'You already have an appointment for this date.', $request, $time);
        }

        $timeTaken = Schedule::where('date', $date)
            ->where('Time', $time)
            ->where('status', 'approved')
            ->exists();

        if ($timeTaken) {
            return $this->fail('Appointment Failed', 'This time slot is already taken.', $request, $time);
        }

        $slotsTaken = Schedule::where('date', $date)
            ->where('status', 'approved')
            ->count();

        if ($slotsTaken >= 10) {
            return $this->fail('Appointment Failed', 'No available slots for the selected date.', $request, $time);
        }

        $referenceCode = 'APPT-' . strtoupper(uniqid());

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
            'updated_at'    => now(),
        ]);

        return redirect()->back()->with('appointment_status', [
            'type'    => 'failed',
            'title'   => $title,
            'message' => $message,
        ]);
    }

    /**
     * ✅ Create PayMongo Checkout session (AJAX JSON)
     */
    public function createPaymongoCheckout(Request $request)
    {
        // MUST return JSON always (to avoid "<script>" HTML issues)
        try {
            $request->validate([
                'date' => 'required|date|after_or_equal:today',
                'Time' => 'required|string',
                'contact_number' => 'required|string',
                'services' => 'required', // you send JSON string, we validate below
                'notes' => 'nullable|string',
                'policy_agreed' => 'accepted',
            ]);

            $user = Auth::user();
            if (!$user) {
                return response()->json(['message' => 'Not authenticated.'], 401);
            }

            $date = $request->date;
            $time = date('H:i:s', strtotime($request->Time));

            $timingError = $this->validateRequestedScheduleTiming($date, $request->Time);
            if ($timingError) {
                return response()->json(['message' => $timingError], 422);
            }

            // services could be JSON string OR array, normalize it
            $services = $request->services;
            if (is_string($services)) {
                $decoded = json_decode($services, true);
                if (!is_array($decoded)) {
                    return response()->json(['message' => 'Invalid services payload (must be JSON array).'], 422);
                }
                $services = $decoded;
            }
            if (!is_array($services) || count($services) < 1) {
                return response()->json(['message' => 'Select at least 1 service.'], 422);
            }

            // Validations
            if (BlockedDate::where('date', $date)->exists()) {
                return response()->json(['message' => 'Date unavailable.'], 422);
            }

            $unpaidExists = Schedule::where('member_id', $user->id)
                ->whereIn('payment_status', ['unpaid', 'pending_verification', 'pending_payment'])
                ->exists();

            if ($unpaidExists) {
                return response()->json([
                    'message' => 'You already have an unpaid/pending appointment. Please go to My Appointments and tap Pay Now or Resume Payment.',
                ], 422);
            }

            $alreadyBooked = Schedule::where('member_id', $user->id)
                ->where('date', $date)
                ->exists();

            if ($alreadyBooked) {
                return response()->json(['message' => 'Already booked this date.'], 422);
            }

            $timeTaken = Schedule::where('date', $date)
                ->where('Time', $time)
                ->whereIn('status', ['pending', 'approved'])
                ->exists();

            if ($timeTaken) {
                return response()->json(['message' => 'Time slot taken.'], 422);
            }

            $slotsTaken = Schedule::where('date', $date)
                ->whereIn('status', ['pending', 'approved'])
                ->count();

            if ($slotsTaken >= 10) {
                return response()->json(['message' => 'No slots available.'], 422);
            }

            $secret = config('services.paymongo.secret');
            if (!$secret) {
                Log::error('PAYMONGO SECRET NULL', [
                    'env' => env('PAYMONGO_SECRET_KEY'),
                    'config' => config('services.paymongo.secret')
                ]);

                return response()->json([
                    'message' => 'PAYMONGO_SECRET_KEY missing or config not loaded.',
                ], 500);
            }

            // Create appointment first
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

            // PayMongo checkout payload (temporary test amount: PHP 1.00)
            $payload = [
                "data" => [
                    "attributes" => [
                        "description" => "Reservation Fee for " . $user->name,
                        "payment_method_types" => ["qrph"],
                        "line_items" => [
                            [
                                "name" => "Reservation Fee",
                                "quantity" => 1,
                                "amount" => 100, // PHP 1.00 (centavos)
                                "currency" => "PHP",
                            ]
                        ],
                        "success_url" => route('payment.success') . "?ref=" . $referenceCode,
                        "cancel_url"  => route('payment.cancel') . "?ref=" . $referenceCode,
                        "metadata" => [
                            "reference_code" => (string) $referenceCode,
                            "schedule_id"    => (string) $appointment->id,
                            "member_id"      => (string) $user->id,
                        ],
                    ]
                ]
            ];

            $resp = Http::withBasicAuth($secret, '')
                ->acceptJson()
                ->asJson()
                ->post('https://api.paymongo.com/v1/checkout_sessions', $payload);

            if (!$resp->successful()) {
    Log::error('PAYMONGO FULL ERROR', [
        'status' => $resp->status(),
        'body' => $resp->body(),
    ]);

    $appointment->delete();

    return response()->json([
        'message' => 'PayMongo error creating checkout.',
        'details' => $resp->body(), // raw response
    ], 422);
}


            $checkoutId  = data_get($resp->json(), 'data.id');
            $checkoutUrl = data_get($resp->json(), 'data.attributes.checkout_url');

            $appointment->paymongo_checkout_id = $checkoutId;
            $appointment->save();

            return response()->json([
                'checkout_url' => $checkoutUrl,
                'reference_code' => $referenceCode,
            ]);
        } catch (\Throwable $e) {
            Log::error('createPaymongoCheckout exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Server error creating checkout.',
            ], 500);
        }
    }

    /**
     * ✅ Success URL (Fallback):
     * - Webhook is the REAL truth
     * - But if webhook is delayed, we verify the checkout session via PayMongo API using ref
     */
    public function paymentSuccess(Request $request)
{
    $ref = $request->query('ref');
    Log::info('PAYMENT SUCCESS HIT', ['ref' => $ref]);

    if ($ref) {
        $appointment = \App\Models\Schedule::where('reference_code', $ref)->first();

        if (!$appointment) {
            Log::error('PAYMENT SUCCESS: appointment not found', ['ref' => $ref]);
        } else {
            Log::info('PAYMENT SUCCESS: appointment found', [
                'id' => $appointment->id,
                'payment_status' => $appointment->payment_status,
                'checkout_id' => $appointment->paymongo_checkout_id,
            ]);

            // Try to verify from PayMongo API and update DB
            $this->verifyAndMarkPaidIfPossible($appointment);

            // Reload from DB to confirm
            $appointment->refresh();

            Log::info('PAYMENT SUCCESS AFTER VERIFY', [
                'id' => $appointment->id,
                'payment_status' => $appointment->payment_status,
            ]);
        }
    }

    return redirect()->route('my_appointments')
        ->with('success', 'Payment completed. If it does not reflect yet, please refresh in a few seconds.');
}


    public function paymentCancel(Request $request)
    {
        $ref = $request->query('ref');

        if ($ref) {
            // optional: mark as cancelled/failed
            try {
                $appointment = Schedule::where('reference_code', $ref)->first();
                if ($appointment && $appointment->payment_status === 'pending_payment') {
                    $appointment->update([
                        'payment_status' => 'unpaid',
                        'admin_comment' => 'Payment cancelled on PayMongo checkout.',
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('paymentCancel update failed', ['ref' => $ref, 'err' => $e->getMessage()]);
            }
        }

        return redirect()->route('my_appointments')->with('error', 'Payment cancelled.');
    }

    public function resumePayment($id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $appointment = Schedule::where('id', $id)
            ->where('member_id', $user->id)
            ->firstOrFail();

        if (!in_array($appointment->payment_status, ['unpaid', 'pending_payment', 'pending_verification'], true)) {
            return redirect()->route('my_appointments')
                ->with('error', 'This appointment is not eligible for payment retry.');
        }

        if ($appointment->status !== 'pending') {
            return redirect()->route('my_appointments')
                ->with('error', 'Only pending appointments can be paid.');
        }

        $secret = config('services.paymongo.secret');
        if (!$secret) {
            Log::error('resumePayment: PAYMONGO secret missing');
            return redirect()->route('my_appointments')
                ->with('error', 'Payment gateway is not configured. Please contact admin.');
        }

        try {
            // Try to reuse existing active checkout first.
            if (!empty($appointment->paymongo_checkout_id)) {
                $check = Http::withBasicAuth($secret, '')
                    ->acceptJson()
                    ->get("https://api.paymongo.com/v1/checkout_sessions/{$appointment->paymongo_checkout_id}");

                if ($check->successful()) {
                    $data = $check->json();
                    $checkoutUrl = data_get($data, 'data.attributes.checkout_url');
                    $checkoutStatus = data_get($data, 'data.attributes.status');
                    $intentStatus = data_get($data, 'data.attributes.payment_intent.attributes.status');

                    if ($intentStatus === 'succeeded') {
                        $this->verifyAndMarkPaidIfPossible($appointment);
                        return redirect()->route('my_appointments')->with('success', 'Payment already completed.');
                    }

                    if ($checkoutUrl && ($checkoutStatus === 'active' || $checkoutStatus === null)) {
                        if ($appointment->payment_status !== 'pending_payment') {
                            $appointment->update(['payment_status' => 'pending_payment']);
                        }
                        return redirect()->away($checkoutUrl);
                    }
                }
            }

            // Create a fresh checkout if previous one is missing/inactive.
            $payload = [
                "data" => [
                    "attributes" => [
                        "description" => "Reservation Fee for " . ($appointment->client_name ?: $user->name),
                        "payment_method_types" => ["qrph"],
                        "line_items" => [[
                            "name" => "Reservation Fee",
                            "quantity" => 1,
                            "amount" => 100,
                            "currency" => "PHP",
                        ]],
                        "success_url" => route('payment.success') . "?ref=" . $appointment->reference_code,
                        "cancel_url"  => route('payment.cancel') . "?ref=" . $appointment->reference_code,
                        "metadata" => [
                            "reference_code" => (string) $appointment->reference_code,
                            "schedule_id"    => (string) $appointment->id,
                            "member_id"      => (string) $user->id,
                        ],
                    ]
                ]
            ];

            $resp = Http::withBasicAuth($secret, '')
                ->acceptJson()
                ->asJson()
                ->post('https://api.paymongo.com/v1/checkout_sessions', $payload);

            if (!$resp->successful()) {
                Log::error('resumePayment: PayMongo create checkout failed', [
                    'schedule_id' => $appointment->id,
                    'status' => $resp->status(),
                    'body' => $resp->body(),
                ]);
                return redirect()->route('my_appointments')
                    ->with('error', 'Unable to create payment checkout. Please try again.');
            }

            $checkoutId  = data_get($resp->json(), 'data.id');
            $checkoutUrl = data_get($resp->json(), 'data.attributes.checkout_url');

            $appointment->update([
                'paymongo_checkout_id' => $checkoutId,
                'payment_status' => 'pending_payment',
                'admin_comment' => 'Payment checkout reopened by user on ' . now()->format('M d, Y h:i A'),
            ]);

            if (!$checkoutUrl) {
                return redirect()->route('my_appointments')
                    ->with('error', 'Checkout URL was not returned by payment gateway.');
            }

            return redirect()->away($checkoutUrl);
        } catch (\Throwable $e) {
            Log::error('resumePayment exception', [
                'schedule_id' => $appointment->id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('my_appointments')
                ->with('error', 'Could not resume payment. Please try again.');
        }
    }

    /**
     * ✅ PayMongo Webhook Notification
     */
    public function paymongoWebhook(Request $request)
{
    Log::info('PAYMONGO WEBHOOK HIT', [
        'headers' => $request->headers->all(),
        'body' => $request->all(),
    ]);

    $webhookSecret = config('services.paymongo.webhook_secret');
    $signatureHeader = $request->header('Paymongo-Signature');

    if (!$signatureHeader || !$webhookSecret) {
        Log::error('Missing webhook signature or secret');
        return response('Missing signature/secret', 400);
    }

    $payload = $request->getContent();

    // Parse signature
    $parts = collect(explode(',', $signatureHeader))
        ->map(fn($p) => trim($p))
        ->mapWithKeys(function ($p) {
            [$k, $v] = array_pad(explode('=', $p, 2), 2, null);
            return [$k => $v];
        });

    $timestamp = $parts->get('t');
    $v1 = $parts->get('v1');

    $signedPayload = $timestamp . '.' . $payload;
    $computed = hash_hmac('sha256', $signedPayload, $webhookSecret);

    if (!hash_equals($computed, $v1)) {
        Log::error('Webhook signature invalid');
        return response('Invalid signature', 401);
    }

    $eventType = $request->input('data.attributes.type');

    Log::info('Webhook event type: ' . $eventType);
    Log::info('Webhook event type received:', ['type' => $eventType]);

    if (in_array($eventType, [
    'checkout_session.payment.paid',
    'checkout_session.paid',
    'payment.paid'
], true))
 {

        // THIS IS THE IMPORTANT FIX
        $checkoutId = $request->input('data.attributes.data.id');

        Log::info('Checkout ID from webhook: ' . $checkoutId);

        if (!$checkoutId) {
            Log::error('Checkout ID missing in webhook');
            return response('ok', 200);
        }

        $appointment = \App\Models\Schedule::where('paymongo_checkout_id', $checkoutId)->first();

        if (!$appointment) {
            Log::error('Appointment not found for checkout ID: ' . $checkoutId);
            return response('ok', 200);
        }

        // ✅ ONLY mark as paid
        $appointment->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'admin_comment' => 'Paid via PayMongo webhook',
        ]);

        Log::info('Appointment marked as PAID: ID ' . $appointment->id);
    }

    return response('ok', 200);
}


    /**
     * Fallback verification using PayMongo API (called by success_url handler)
     */
    private function verifyAndMarkPaidIfPossible(\App\Models\Schedule $appointment): void
{
    $secret = config('services.paymongo.secret');
    if (!$secret) {
        \Log::error('VERIFY FAILED: secret missing');
        return;
    }

    if (!$appointment->paymongo_checkout_id) {
        \Log::error('VERIFY FAILED: missing checkout id');
        return;
    }

    $resp = \Illuminate\Support\Facades\Http::withBasicAuth($secret, '')
        ->acceptJson()
        ->get("https://api.paymongo.com/v1/checkout_sessions/{$appointment->paymongo_checkout_id}");

    if (!$resp->successful()) {
        \Log::error('VERIFY FAILED: API not successful', [
            'response' => $resp->body()
        ]);
        return;
    }

    $data = $resp->json();

    // 🔥 THIS IS THE IMPORTANT LINE
    $intentStatus = data_get($data, 'data.attributes.payment_intent.attributes.status');

    \Log::info('PAYMENT INTENT STATUS', [
        'checkout_id' => $appointment->paymongo_checkout_id,
        'intent_status' => $intentStatus,
    ]);

    if ($intentStatus === 'succeeded') {
        $paymentId =
            data_get($data, 'data.attributes.payments.0.id')
            ?? data_get($data, 'data.attributes.payment_intent.attributes.latest_payment_attempt.data.attributes.payment_id')
            ?? data_get($data, 'data.attributes.payment_intent.attributes.latest_payment_attempt.data.id');

        $paymentIntentId =
            data_get($data, 'data.attributes.payment_intent.id')
            ?? data_get($data, 'data.attributes.payment_intent.attributes.id');

        $appointment->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'paymongo_payment_id' => $paymentId ?: $appointment->paymongo_payment_id,
            'paymongo_payment_intent_id' => $paymentIntentId ?: $appointment->paymongo_payment_intent_id,
            'admin_comment' => 'Paid via PayMongo (verified via payment intent)',
        ]);
    }
}

    private function validateRequestedScheduleTiming(string $date, string $time): ?string
    {
        try {
            $requestedAt = Carbon::parse($date . ' ' . $time);
        } catch (\Throwable $e) {
            return 'Invalid appointment time selected.';
        }

        $now = now();
        if ($requestedAt->lessThanOrEqualTo($now)) {
            return 'You cannot book an appointment in the past.';
        }

        if ($requestedAt->isSameDay($now)) {
            $minimumAllowed = $now->copy()->addHours(self::SAME_DAY_MIN_LEAD_HOURS);
            if ($requestedAt->lt($minimumAllowed)) {
                return 'Same-day bookings must be at least 2 hours in advance.';
            }
        }

        return null;
    }
}
