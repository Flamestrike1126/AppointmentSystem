<?php
// app/Livewire/Admin/PendingAppointments.php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PendingAppointments extends Component
{
    public $appointments = [];

    // existing
    public $verifyPaymentId = null;
    public $admin_comment = '';
    public $notification = null;
    public $notificationType = '';
    public $reschedId = null;
    public $declineReason = '';
    public $filter = 'all'; // all | payment | reschedule | refunds

    // NEW: decline modal
    public $declineId = null;
    public $decline_type = 'user_fault';
    public $decline_comment = '';

    // NEW: refund modal/action
    public $refundId = null;
    public $refund_note = '';
    public $refund_review_confirmed = false;
    public $refund_preview = null;

    public function mount()
    {
        $this->loadAppointments();
    }

    public function setFilter($filter)
    {
        $allowed = ['all', 'payment', 'reschedule', 'refunds'];
        $this->filter = in_array($filter, $allowed) ? $filter : 'all';
        $this->loadAppointments();
    }

    public function loadAppointments()
    {
        $query = DB::table('schedule')
            ->leftJoin('users', 'schedule.member_id', '=', 'users.id')
            ->select(
                'schedule.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.contact_number as user_phone'
            )
            ->orderBy('schedule.created_at', 'desc');
    if ($this->declineId || $this->refundId || $this->reschedId) {
        return;
    }

        if ($this->filter === 'payment') {
            // Appointments that need admin decision (paid but pending)
            $query->where('schedule.status', 'pending')
                  ->whereIn('schedule.payment_status', ['paid', 'verified', 'pending_verification']);
        } elseif ($this->filter === 'reschedule') {
            $query->where('schedule.status', 'reschedule_requested');
        } elseif ($this->filter === 'refunds') {
            // Refund requests OR clinic-fault declines eligible for refund (admin may initiate)
            $query->where(function ($q) {
                $q->whereNotNull('schedule.refund_requested_at')
                  ->whereNotIn('schedule.payment_status', ['refunded', 'refund_claim_expired'])
                  ->orWhere(function ($qq) {
                      $qq->where('schedule.status', 'declined')
                         ->where('schedule.decline_type', 'clinic_fault')
                         ->whereIn('schedule.payment_status', ['paid', 'verified'])
                         ->whereNull('schedule.refunded_at');
                  });
            });
        } else {
            // "All": payment decisions + reschedules + refunds
            $query->where(function ($q) {
                $q->orWhere(function ($qq) {
                    $qq->where('schedule.status', 'pending')
                       ->whereIn('schedule.payment_status', ['paid', 'verified', 'pending_verification']);
                })
                ->orWhere('schedule.status', 'reschedule_requested')
                ->orWhere(function ($qq) {
                    $qq->whereNotNull('schedule.refund_requested_at')
                       ->whereNotIn('schedule.payment_status', ['refunded', 'refund_claim_expired'])
                       ->orWhere(function ($qqq) {
                           $qqq->where('schedule.status', 'declined')
                               ->where('schedule.decline_type', 'clinic_fault')
                               ->whereIn('schedule.payment_status', ['paid', 'verified'])
                               ->whereNull('schedule.refunded_at');
                       });
                });
            });
        }

        $this->appointments = $query->get();
    }

    /* ===============================
       APPROVE / DECLINE (NEW FLOW)
       =============================== */

    public function approveAppointment($id)
    {
        $appointment = Schedule::findOrFail($id);

        if ($appointment->status !== 'pending') {
            $this->showNotification('Appointment is not pending anymore.', 'error');
            return;
        }

        if (!in_array($appointment->payment_status, ['paid', 'verified'])) {
            $this->showNotification('Cannot approve: payment is not marked paid.', 'error');
            return;
        }

        $appointment->update([
            'status' => 'approved',
            'is_read' => 1,
            'admin_comment' => 'Approved by admin',
        ]);

        $this->notify($appointment, 'approved');

        $this->loadAppointments();
        $this->showNotification('Appointment approved.', 'success');
    }

    public function openDecline($id)
    {
        $this->declineId = $id;
        $this->decline_type = 'user_fault';
        $this->decline_comment = '';
    }

    public function closeDecline()
    {
        $this->declineId = null;
        $this->decline_comment = '';
        $this->decline_type = 'user_fault';
    }

    public function submitDecline()
    {
        $this->validate([
            'decline_type' => 'required|in:clinic_fault,user_fault',
            'decline_comment' => 'required|string|max:255',
        ]);

        $appointment = Schedule::findOrFail($this->declineId);

        if ($appointment->status !== 'pending') {
            $this->showNotification('Appointment is not pending anymore.', 'error');
            return;
        }

        if (!in_array($appointment->payment_status, ['paid', 'verified'])) {
            $this->showNotification('Cannot decline: payment is not marked paid.', 'error');
            return;
        }

        $appointment->update([
            'status' => 'declined',
            'decline_type' => $this->decline_type,
            'admin_comment' => $this->decline_comment,
            'is_read' => 1,
            // IMPORTANT: payment_status remains paid/verified. No refund by default.
        ]);

        $this->notify($appointment, 'declined');

        $this->closeDecline();
        $this->loadAppointments();
        $this->showNotification('Appointment declined.', 'success');
    }

    /* ===============================
       RESCHEDULE (EXISTING)
       =============================== */

    public function openReschedule($id)
    {
        $this->reschedId = $id;
        $this->declineReason = '';
    }

    public function closeReschedule()
    {
        $this->reschedId = null;
        $this->declineReason = '';
    }

    public function approveReschedule()
    {
        $appointment = Schedule::findOrFail($this->reschedId);

        $appointment->update([
            'date' => $appointment->reschedule_date,
            'Time' => $appointment->reschedule_time,
            'status' => 'approved',
            'admin_comment' => 'Reschedule approved',

            // clear reschedule request
            'reschedule_date' => null,
            'reschedule_time' => null,
            'reschedule_reason' => null,
            'reschedule_notes' => null,
            'reschedule_requested_at' => null,
        ]);

        $this->closeReschedule();
        $this->loadAppointments();
        $this->showNotification('Reschedule approved and applied.', 'success');
    }

    public function declineReschedule()
    {
        $this->validate([
            'declineReason' => 'required|string|max:255',
        ]);

        $appointment = Schedule::findOrFail($this->reschedId);

        $appointment->update([
            'status' => 'approved',
            'admin_comment' => 'Reschedule declined: ' . $this->declineReason,

            // clear reschedule request
            'reschedule_date' => null,
            'reschedule_time' => null,
            'reschedule_reason' => null,
            'reschedule_notes' => null,
            'reschedule_requested_at' => null,
        ]);

        $this->closeReschedule();
        $this->loadAppointments();
        $this->showNotification('Reschedule request declined.', 'error');
    }

    /* ===============================
       REFUNDS (ADMIN SIDE)
       =============================== */

    public function openRefund($id)
    {
        $appointment = Schedule::findOrFail($id);

        $this->refundId = $id;
        $this->refund_note = '';
        $this->refund_review_confirmed = false;
        $this->refund_preview = [
            'id' => $appointment->id,
            'client_name' => $appointment->client_name,
            'date' => $appointment->date,
            'time' => $appointment->Time,
            'status' => $appointment->status,
            'refund_requested_at' => $appointment->refund_requested_at,
            'admin_comment' => $appointment->admin_comment,
            'refund_code' => $this->extractRefundClaimCode($appointment->admin_comment),
        ];
    }

    public function closeRefund()
    {
        $this->refundId = null;
        $this->refund_note = '';
        $this->refund_review_confirmed = false;
        $this->refund_preview = null;
    }

    private function refundAllowed(Schedule $appointment): bool
    {
        return (
                !is_null($appointment->refund_requested_at)
                || ($appointment->status === 'declined' && $appointment->decline_type === 'clinic_fault')
            )
            && in_array($appointment->payment_status, ['paid', 'verified'])
            && is_null($appointment->refunded_at);
    }

    public function processRefund()
    {
        $appointment = Schedule::findOrFail($this->refundId);

        if (!$this->refundAllowed($appointment)) {
            $this->showNotification('Refund not allowed for this appointment.', 'error');
            return;
        }

        if (!$this->refund_review_confirmed) {
            $this->showNotification('Please review and confirm the cancellation reason first.', 'error');
            return;
        }

        $refundCode = $this->extractRefundClaimCode($appointment->admin_comment);
        if (!$refundCode) {
            $refundCode = 'RFC-' . strtoupper(substr(md5((string) now()->timestamp . '-' . $appointment->id), 0, 8));
        }

        $note = trim(
            ($appointment->admin_comment ?? '')
            . ' | REFUND_CODE:' . $refundCode
            . ' | Refund approved for in-clinic payout. '
            . ($this->refund_note ?: '')
        );

        $appointment->update([
            'payment_status' => 'refund_for_claim',
            'admin_comment' => $note,
            'refund_claim_approved_at' => now(),
            'refund_claim_expires_at' => now()->addDays($this->refundClaimExpiryDays()),
            'refund_claim_first_reminder_sent_at' => null,
            'refund_claim_reminder_sent_at' => null,
        ]);

        $this->notify($appointment, 'refund_ready_for_claim');
        $this->closeRefund();
        $this->loadAppointments();
        $this->showNotification('Refund approved for in-clinic payout. User must present their refund claim code.', 'success');
    }

    public function markRefundClaimed($id)
    {
        $appointment = Schedule::findOrFail($id);

        if ($appointment->payment_status !== 'refund_for_claim') {
            $this->showNotification('This refund is not in claim-ready status.', 'error');
            return;
        }

        if ($appointment->refund_claim_expires_at && now()->greaterThan($appointment->refund_claim_expires_at)) {
            $expiredNote = trim(($appointment->admin_comment ?? '') . ' | Refund claim expired on ' . $appointment->refund_claim_expires_at->format('Y-m-d H:i:s') . '.');
            $appointment->update([
                'payment_status' => 'refund_claim_expired',
                'admin_comment' => $expiredNote,
            ]);
            $this->loadAppointments();
            $this->showNotification('Refund claim has expired and can no longer be marked as claimed.', 'error');
            return;
        }

        $note = trim(($appointment->admin_comment ?? '') . ' | Cash released at clinic cashier on ' . now()->format('Y-m-d H:i:s') . '.');

        $appointment->update([
            'payment_status' => 'refunded',
            'refunded_at' => now(),
            'admin_comment' => $note,
            'refund_claim_approved_at' => null,
            'refund_claim_expires_at' => null,
            'refund_claim_first_reminder_sent_at' => null,
            'refund_claim_reminder_sent_at' => null,
        ]);

        $this->notify($appointment, 'refunded');
        $this->loadAppointments();
        $this->showNotification('Refund marked as claimed and cash released.', 'success');
    }

    private function hydratePaymentIdsFromCheckout(Schedule $appointment): void
    {
        if (!$appointment->paymongo_checkout_id) {
            return;
        }

        $secret = config('services.paymongo.secret') ?: env('PAYMONGO_SECRET_KEY');
        if (!$secret) {
            return;
        }

        try {
            $resp = Http::withBasicAuth($secret, '')
                ->acceptJson()
                ->get("https://api.paymongo.com/v1/checkout_sessions/{$appointment->paymongo_checkout_id}");

            if (!$resp->successful()) {
                Log::warning('Checkout fetch failed while hydrating refund payment ID', [
                    'schedule_id' => $appointment->id,
                    'checkout_id' => $appointment->paymongo_checkout_id,
                    'status' => $resp->status(),
                ]);
                return;
            }

            $data = $resp->json();

            $paymentId =
                data_get($data, 'data.attributes.payments.0.id')
                ?? data_get($data, 'data.attributes.payment_intent.attributes.latest_payment_attempt.data.attributes.payment_id')
                ?? data_get($data, 'data.attributes.payment_intent.attributes.latest_payment_attempt.data.id');

            $paymentIntentId =
                data_get($data, 'data.attributes.payment_intent.id')
                ?? data_get($data, 'data.attributes.payment_intent.attributes.id');

            $updates = [];
            if ($paymentId) {
                $updates['paymongo_payment_id'] = $paymentId;
            }
            if ($paymentIntentId) {
                $updates['paymongo_payment_intent_id'] = $paymentIntentId;
            }

            if (!empty($updates)) {
                $appointment->update($updates);
            }
        } catch (\Throwable $e) {
            Log::error('Hydrate payment IDs from checkout failed', [
                'schedule_id' => $appointment->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function extractRefundClaimCode(?string $comment): ?string
    {
        if (!$comment) {
            return null;
        }

        if (preg_match('/REFUND_CODE:([A-Z0-9-]+)/', $comment, $matches)) {
            return $matches[1] ?? null;
        }

        return null;
    }

    private function refundClaimExpiryDays(): int
    {
        return max(1, (int) env('REFUND_CLAIM_EXPIRY_DAYS', 7));
    }

    /* ===============================
       NOTIFICATIONS (UPDATED)
       =============================== */

    private function notify($appointment, $type)
    {
        $user = User::find($appointment->member_id);
        if (!$user) return;
        $claimCode = $this->extractRefundClaimCode($appointment->admin_comment);

        $message = match ($type) {
            'approved' =>
                "Hello {$user->name}, your appointment has been APPROVED.\n📅 {$appointment->date}\n🕒 {$appointment->Time}",

            'declined' => $appointment->decline_type === 'clinic_fault'
                ? "Hello {$user->name}, your appointment was DECLINED due to a clinic schedule change.\nComment: {$appointment->admin_comment}\nYou may reschedule for free or request a refund."
                : "Hello {$user->name}, your appointment was DECLINED.\nReason: {$appointment->admin_comment}\nReservation fee is non-refundable.",

            'refunded' =>
                "Hello {$user->name}, your reservation fee has been REFUNDED.\nRef: #{$appointment->reference_code}",
            'refund_ready_for_claim' =>
                "Hello {$user->name}, your refund request is APPROVED.\nYour REFUND CLAIM CODE: " . ($claimCode ?: 'N/A') . "\nPlease visit the clinic and present this code for payout.",

            default => null,
        };

        if (!$message) return;

        // Email
        try {
            Mail::raw($message, function ($m) use ($user) {
                $m->to($user->email)->subject('Appointment Update');
            });
        } catch (\Exception $e) {
            Log::error('Mail error: ' . $e->getMessage());
        }

        // SMS
        $phone = $this->normalizeSmsPhone($user->contact_number ?? null);
        $from = trim((string) env('HTTPSMS_FROM_NUMBER'));

        if (!$phone) {
            Log::warning('Refund/status SMS skipped: invalid recipient phone', [
                'schedule_id' => $appointment->id ?? null,
                'user_id' => $user->id ?? null,
                'raw_phone' => $user->contact_number ?? null,
                'type' => $type,
            ]);
            return;
        }

        if ($from === '') {
            Log::error('Refund/status SMS skipped: HTTPSMS_FROM_NUMBER missing', [
                'schedule_id' => $appointment->id ?? null,
                'user_id' => $user->id ?? null,
                'to' => $phone,
                'type' => $type,
            ]);
            return;
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => env('HTTPSMS_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.httpsms.com/v1/messages/send', [
                'from' => $from,
                'to' => $phone,
                'content' => $message,
            ]);

            if (!$response->successful()) {
                Log::error('HTTPSMS send failed', [
                    'schedule_id' => $appointment->id ?? null,
                    'user_id' => $user->id ?? null,
                    'type' => $type,
                    'to' => $phone,
                    'from' => $from,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return;
            }

            Log::info('HTTPSMS send accepted', [
                'schedule_id' => $appointment->id ?? null,
                'user_id' => $user->id ?? null,
                'type' => $type,
                'to' => $phone,
                'from' => $from,
                'status' => $response->status(),
            ]);
        } catch (\Exception $e) {
            Log::error('SMS error: ' . $e->getMessage(), [
                'schedule_id' => $appointment->id ?? null,
                'user_id' => $user->id ?? null,
                'type' => $type,
                'to' => $phone,
                'from' => $from,
            ]);
        }
    }

    private function normalizeSmsPhone(?string $rawPhone): ?string
    {
        if (!$rawPhone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (!$digits) {
            return null;
        }

        if (preg_match('/^09\d{9}$/', $digits)) {
            return '+63' . substr($digits, 1);
        }

        if (preg_match('/^9\d{9}$/', $digits)) {
            return '+63' . $digits;
        }

        if (preg_match('/^63\d{10}$/', $digits)) {
            return '+' . $digits;
        }

        return null;
    }

    /* ===============================
       UI NOTIFICATIONS
       =============================== */

    public function showNotification($message, $type = 'success')
    {
        $this->notification = $message;
        $this->notificationType = $type;
        $this->dispatch('notification-shown');
    }

    public function clearNotification()
    {
        $this->notification = null;
        $this->notificationType = '';
    }

    public function render()
    {
        return view('livewire.admin.pending-appointments');
    }
}
