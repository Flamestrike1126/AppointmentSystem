<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class Userappointment extends Controller
{
    private const RESCHEDULE_WINDOW_DAYS = 7;
    private const REFUND_CUTOFF_HOURS = 24;
    private const REFUND_ABUSE_LIMIT = 2;

    public function index()
    {
        $appointments = Schedule::where('member_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        // Backfill missing claim codes only for approved/processed refund states.
        $appointments->each(function (Schedule $appointment) {
            $needsClaimCode = (
                in_array($appointment->payment_status, ['refund_for_claim', 'refund_claim_expired', 'refunded'], true)
            ) && !$this->extractRefundClaimCode($appointment->admin_comment);

            if ($needsClaimCode) {
                $code = $this->generateRefundClaimCode();
                $appointment->admin_comment = trim(($appointment->admin_comment ?? '') . ' | REFUND_CODE:' . $code);
                $appointment->save();
            }
        });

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

    $isClinicFaultCase = (
        in_array($appointment->status, ['declined', 'cancelled'], true)
        && $appointment->decline_type === 'clinic_fault'
    );

    $canReschedule = in_array($appointment->status, ['pending', 'approved'])
        || (
            $isClinicFaultCase
            && in_array($appointment->payment_status, ['paid', 'verified'])
            && is_null($appointment->refunded_at)
        );

    $isClinicFaultReschedule = (
        $isClinicFaultCase
        && in_array($appointment->payment_status, ['paid', 'verified'])
        && is_null($appointment->refunded_at)
    );

    if (!$canReschedule) {
        return back()->with('error', 'You cannot reschedule this appointment.');
    }

    // User-initiated reschedule policy:
    // - one request per appointment
    // - one request every 7 days across account
    // Clinic-fault reschedules are exempt from these limits.
    if (!$isClinicFaultReschedule && !is_null($appointment->reschedule_requested_at)) {
        return back()->with('error', 'You can only request one reschedule per appointment.');
    }

    $recentRescheduleCount = Schedule::where('member_id', Auth::id())
        ->whereNotNull('reschedule_requested_at')
        ->where(function ($q) {
            $q->whereNull('decline_type')
              ->orWhere('decline_type', '!=', 'clinic_fault');
        })
        ->where('reschedule_requested_at', '>=', now()->subDays(self::RESCHEDULE_WINDOW_DAYS))
        ->count();

    if (!$isClinicFaultReschedule && $recentRescheduleCount >= 1) {
        return back()->with('error', 'You can only request one reschedule every 7 days.');
    }

    $appointment->update([
        'status' => 'reschedule_requested',
        'reschedule_date' => $request->reschedule_date,
        'reschedule_time' => $request->reschedule_time,
        'reschedule_reason' => $request->reason,
        'reschedule_notes' => $request->notes,
        'reschedule_requested_at' => now(),
    ]);

    $this->notifyUserForAction($appointment->fresh(), 'reschedule_requested');

    return back()->with('success', 'Reschedule request submitted. Please wait for approval.');
}



    public function cancel(Request $request, $id)
    {
        $appointment = Schedule::where('id', $id)
            ->where('member_id', auth()->id())
            ->firstOrFail();

        if (!in_array($appointment->status, ['pending', 'approved', 'reschedule_requested'], true)) {
            return back()->with('error', 'This appointment can no longer be cancelled.');
        }

        $isUnpaidLike = in_array($appointment->payment_status, ['unpaid', 'pending_payment', 'pending_verification'], true);

        // For unpaid/pending payment appointments, allow direct cancel without reason form.
        if ($isUnpaidLike) {
            DB::table('failed_schedules')->insert([
                'member_id'     => $appointment->member_id,
                'email'         => $appointment->email,
                'client_name'   => $appointment->client_name,
                'phone_number'  => $appointment->phone_number,
                'date'          => $appointment->date,
                'Time'          => $appointment->Time,
                'status'        => 'failed',
                'is_read'       => 0,
                'services'      => $appointment->services,
                'admin_comment' => 'Cancelled before payment by user.',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            $appointment->delete();

            return redirect()
                ->route('my_appointments')
                ->with('success', 'Unpaid appointment cancelled.');
        }

        $request->validate([
            'reason' => 'required|string|max:255',
            'notes'  => 'nullable|string|max:500',
        ]);

        $isPaid = in_array($appointment->payment_status, ['paid', 'verified'], true);
        $scheduleAt = $this->parseScheduleAt($appointment);
        $isLateCancel = $scheduleAt ? now()->greaterThan($scheduleAt->copy()->subHours(self::REFUND_CUTOFF_HOURS)) : false;
        $usedReschedule = !is_null($appointment->reschedule_requested_at);

        // Build admin_comment text
        $comment = 'Cancelled by user: ' . $request->reason;

        if ($request->filled('notes')) {
            $comment .= ' | Notes: ' . $request->notes;
        }

        if ($isPaid) {
            if ($usedReschedule) {
                $comment .= ' | Policy: Non-refundable (reschedule already used).';
            } elseif ($isLateCancel) {
                $comment .= ' | Policy: Non-refundable (cancelled within 24 hours).';
            } else {
                $comment .= ' | Policy: User may request refund (subject to review).';
            }
        }

        $recentAbuseCount = Schedule::where('member_id', Auth::id())
            ->where('status', 'cancelled')
            ->whereIn('payment_status', ['paid', 'verified'])
            ->where('updated_at', '>=', now()->subDays(30))
            ->count();

        if ($recentAbuseCount >= self::REFUND_ABUSE_LIMIT) {
            $comment .= ' | Warning: Repeated cancellation activity detected.';
        }

        $appointment->update([
            'status'        => 'cancelled',
            'decline_type'  => null,
            'admin_comment' => $comment,
        ]);

        $this->notifyUserForAction($appointment->fresh(), 'cancelled');

        return redirect()
            ->route('my_appointments')
            ->with('success', 'Appointment cancelled successfully. Refund is subject to policy review.');
    }
    public function requestRefund($id)
{
    $appointment = Schedule::where('id', $id)
        ->where('member_id', auth()->id())
        ->firstOrFail();

    $isPaid = in_array($appointment->payment_status, ['paid', 'verified'], true);
    $isClinicFaultDecline = $appointment->status === 'declined' && $appointment->decline_type === 'clinic_fault';
    $isCancelled = $appointment->status === 'cancelled';
    $hasUsedReschedule = !is_null($appointment->reschedule_requested_at);
    $scheduleAt = $this->parseScheduleAt($appointment);
    $isLateCancel = $scheduleAt ? now()->greaterThan($scheduleAt->copy()->subHours(self::REFUND_CUTOFF_HOURS)) : false;
    $recentRefundRequests = Schedule::where('member_id', auth()->id())
        ->whereNotNull('refund_requested_at')
        ->where('refund_requested_at', '>=', now()->subDays(30))
        ->count();

    if (!$isPaid || !is_null($appointment->refunded_at)) {
        return back()->with('error', 'Refund request is not allowed for this appointment.');
    }

    if ($recentRefundRequests >= self::REFUND_ABUSE_LIMIT) {
        $warning = trim(($appointment->admin_comment ?? '') . ' | Warning: Multiple refund requests in 30 days.');
        $appointment->update(['admin_comment' => $warning]);
        return back()->with('error', 'Refund request is temporarily restricted due to repeated requests.');
    }

    if ($isCancelled && $hasUsedReschedule) {
        return back()->with('error', 'Refund is not allowed because reschedule was already used.');
    }

    if ($isCancelled && $isLateCancel) {
        return back()->with('error', 'Refund is not allowed for cancellations made within 24 hours of schedule.');
    }

    if (!($isClinicFaultDecline || $isCancelled)) {
        return back()->with('error', 'Refund request is not allowed for this appointment status.');
    }

    if ($appointment->refund_requested_at) {
        return back()->with('success', 'Refund request already submitted. Please wait for admin confirmation.');
    }

    $policyNote = trim(($appointment->admin_comment ?? '') . ' | Refund requested by user. Waiting for admin approval. Refund method: In-clinic cash payout only after approval.');

    $appointment->update([
        'refund_requested_at' => now(),
        'admin_comment' => $policyNote,
    ]);

    return back()->with('success', 'Refund request submitted. Please wait for admin approval. Claim code will be provided once approved.');
}

    private function parseScheduleAt(Schedule $appointment): ?Carbon
    {
        if (empty($appointment->date) || empty($appointment->Time)) {
            return null;
        }

        try {
            return Carbon::parse($appointment->date . ' ' . $appointment->Time);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function generateRefundClaimCode(): string
    {
        return 'RFC-' . Str::upper(Str::random(8));
    }

    private function extractRefundClaimCode(?string $adminComment): ?string
    {
        if (!$adminComment) {
            return null;
        }

        if (preg_match('/REFUND_CODE:([A-Z0-9-]+)/', $adminComment, $matches)) {
            return $matches[1] ?? null;
        }

        return null;
    }

    private function notifyUserForAction(Schedule $appointment, string $type): void
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        $scheduleDate = $appointment->date
            ? Carbon::parse($appointment->date)->format('M d, Y')
            : 'N/A';
        $scheduleTime = $appointment->Time
            ? Carbon::parse($appointment->Time)->format('h:i A')
            : 'N/A';
        $newDate = $appointment->reschedule_date
            ? Carbon::parse($appointment->reschedule_date)->format('M d, Y')
            : 'N/A';
        $newTime = $appointment->reschedule_time
            ? Carbon::parse($appointment->reschedule_time)->format('h:i A')
            : 'N/A';

        $message = match ($type) {
            'reschedule_requested' =>
                "Hello {$user->name}, your reschedule request was submitted.\nOriginal: {$scheduleDate} {$scheduleTime}\nRequested: {$newDate} {$newTime}\nStatus: Waiting for admin approval.",
            'cancelled' =>
                "Hello {$user->name}, your appointment cancellation was submitted successfully.\nSchedule: {$scheduleDate} {$scheduleTime}\nPlease check your account for refund/reschedule policy details.",
            default => null,
        };

        if (!$message) {
            return;
        }

        $toEmail = $appointment->email ?: $user->email;
        if ($toEmail) {
            try {
                Mail::raw($message, function ($m) use ($toEmail) {
                    $m->to($toEmail)->subject('Appointment Update');
                });
            } catch (\Throwable $e) {
                Log::error('Userappointment mail notification failed', [
                    'schedule_id' => $appointment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $phone = $appointment->phone_number ?: ($user->contact_number ?? null);
        if ($phone) {
            $smsTo = preg_replace('/^09/', '+639', $phone);
            try {
                Http::withHeaders([
                    'x-api-key' => env('HTTPSMS_API_KEY'),
                    'Content-Type' => 'application/json',
                ])->post('https://api.httpsms.com/v1/messages/send', [
                    'from' => env('HTTPSMS_FROM_NUMBER'),
                    'to' => $smsTo,
                    'content' => $message,
                ]);
            } catch (\Throwable $e) {
                Log::error('Userappointment SMS notification failed', [
                    'schedule_id' => $appointment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

}
