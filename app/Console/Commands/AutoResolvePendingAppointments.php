<?php

namespace App\Console\Commands;

use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AutoResolvePendingAppointments extends Command
{
    protected $signature = 'appointments:auto-resolve-pending';
    protected $description = 'Auto-decline stale pending reviews and notify admins for manual follow-up.';

    public function handle(): int
    {
        $now = now();
        $pendingTtlCutoff = $now->copy()->subHours(24);

        $pending = Schedule::query()
            ->where('status', 'pending')
            ->orderBy('date')
            ->orderBy('Time')
            ->get();

        $resolvedPendingCount = 0;

        foreach ($pending as $appointment) {
            if (!$appointment->created_at || $appointment->created_at->gt($pendingTtlCutoff)) {
                continue;
            }

            $resolvedPendingCount++;
            $this->autoResolveStalePending($appointment);
        }

        $this->notifyAdminsOfPending($pending, $now);

        $this->info("Auto-resolve scan complete. Stale pending resolved: {$resolvedPendingCount}.");

        return self::SUCCESS;
    }

    private function autoResolveStalePending(Schedule $appointment): void
    {
        $isPaid = in_array($appointment->payment_status, ['paid', 'verified'], true);
        $claimCode = $this->extractRefundClaimCode($appointment->admin_comment);

        if (!$claimCode && $isPaid) {
            $claimCode = $this->generateRefundClaimCode();
        }

        $comment = trim(($appointment->admin_comment ?? '') . ' | Auto-declined: pending exceeded 24 hours without admin review.');
        if ($isPaid) {
            $comment .= ' | Auto refund request created (subject to admin review).';
            $comment .= ' | REFUND_CODE:' . $claimCode;
        } else {
            $comment .= ' | No refund (payment not completed).';
        }

        $updates = [
            'status' => 'declined',
            'decline_type' => 'clinic_fault',
            'admin_comment' => $comment,
            'is_read' => 0,
        ];

        if ($isPaid) {
            $updates['refund_requested_at'] = $appointment->refund_requested_at ?: now();
        }

        $appointment->update($updates);

        $this->notifyUserAutoResolution($appointment->fresh(), $isPaid, $claimCode);
    }

    private function notifyAdminsOfPending($pendingAppointments, Carbon $now): void
    {
        $stale = $pendingAppointments->filter(function (Schedule $appointment) use ($now) {
            $scheduleAt = $this->parseScheduleAt($appointment);
            if (!$scheduleAt) {
                return false;
            }
            return $scheduleAt->greaterThan($now) && $appointment->created_at && $appointment->created_at->lt($now->copy()->subHours(2));
        });

        if ($stale->isEmpty()) {
            return;
        }

        $admins = User::query()->where('role', 'admin')->get();
        if ($admins->isEmpty()) {
            return;
        }

        $list = $stale->take(5)->map(function (Schedule $appointment) {
            $date = $appointment->date ? Carbon::parse($appointment->date)->format('M d, Y') : 'N/A';
            $time = $appointment->Time ? Carbon::parse($appointment->Time)->format('h:i A') : 'N/A';
            $name = $appointment->client_name ?: 'Client';
            return "{$name} ({$date} {$time})";
        })->implode(', ');

        $message = "Admin alert: You have {$stale->count()} pending appointment(s) waiting for action. Oldest unresolved examples: {$list}.";
        $throttleKey = 'admin_pending_alert_' . $now->format('YmdH');

        if (!Cache::add($throttleKey, 1, now()->addHour())) {
            return;
        }

        foreach ($admins as $admin) {
            if (!empty($admin->email)) {
                try {
                    Mail::raw($message, function ($mail) use ($admin) {
                        $mail->to($admin->email)->subject('Pending appointments need review');
                    });
                } catch (\Throwable $e) {
                    Log::error('Admin pending alert email failed', [
                        'admin_id' => $admin->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            $phone = $admin->contact_number ?? null;
            if ($phone) {
                $to = preg_match('/^09\d{9}$/', $phone) ? '+63' . substr($phone, 1) : $phone;
                try {
                    Http::withHeaders([
                        'x-api-key' => env('HTTPSMS_API_KEY'),
                        'Content-Type' => 'application/json',
                    ])->post('https://api.httpsms.com/v1/messages/send', [
                        'from' => env('HTTPSMS_FROM_NUMBER'),
                        'to' => $to,
                        'content' => $message,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Admin pending alert sms failed', [
                        'admin_id' => $admin->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    private function notifyUserAutoResolution(Schedule $appointment, bool $isPaid, ?string $claimCode): void
    {
        $name = $appointment->client_name ?: 'Customer';
        $scheduleAt = $this->parseScheduleAt($appointment);
        $date = $scheduleAt ? $scheduleAt->format('M d, Y') : 'N/A';
        $time = $scheduleAt ? $scheduleAt->format('h:i A') : 'N/A';

        $message = $isPaid
            ? "Hello {$name}, your pending appointment ({$date} {$time}) was auto-declined after 24 hours without admin review. A refund request was automatically created. You may also submit a free reschedule request. Claim reference: {$claimCode}."
            : "Hello {$name}, your pending appointment ({$date} {$time}) was auto-declined after 24 hours without admin review.";

        $toEmail = $appointment->email;
        if ($toEmail) {
            try {
                Mail::raw($message, function ($mail) use ($toEmail) {
                    $mail->to($toEmail)->subject('Appointment auto-resolution update');
                });
            } catch (\Throwable $e) {
                Log::error('Auto-resolve user email failed', [
                    'schedule_id' => $appointment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $phone = $appointment->phone_number;
        if ($phone) {
            $to = preg_match('/^09\d{9}$/', $phone) ? '+63' . substr($phone, 1) : $phone;
            try {
                Http::withHeaders([
                    'x-api-key' => env('HTTPSMS_API_KEY'),
                    'Content-Type' => 'application/json',
                ])->post('https://api.httpsms.com/v1/messages/send', [
                    'from' => env('HTTPSMS_FROM_NUMBER'),
                    'to' => $to,
                    'content' => $message,
                ]);
            } catch (\Throwable $e) {
                Log::error('Auto-resolve user sms failed', [
                    'schedule_id' => $appointment->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private function parseScheduleAt(Schedule $appointment): ?Carbon
    {
        if (!$appointment->date || !$appointment->Time) {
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
}
