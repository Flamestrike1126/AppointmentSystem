<?php

namespace App\Console\Commands;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ManageRefundClaims extends Command
{
    protected $signature = 'appointments:manage-refund-claims';
    protected $description = 'Send refund-claim reminders and auto-expire unclaimed refund payouts.';

    public function handle(): int
    {
        $now = now();
        $firstReminderHours = max(1, (int) env('REFUND_CLAIM_FIRST_REMINDER_HOURS', 24));
        $finalReminderHours = max(1, (int) env('REFUND_CLAIM_REMINDER_HOURS', 24));

        /** @var EloquentCollection<int, Schedule> $active */
        $active = Schedule::query()
            ->where('payment_status', 'refund_for_claim')
            ->whereNotNull('refund_claim_expires_at')
            ->get();

        $expiredCount = 0;
        $firstReminderCount = 0;
        $finalReminderCount = 0;

        /** @var Schedule $appointment */
        foreach ($active as $appointment) {
            if (!$appointment->refund_claim_approved_at) {
                $fallbackApprovedAt = $appointment->updated_at ?: $appointment->created_at ?: $now;
                $appointment->refund_claim_approved_at = $fallbackApprovedAt;
                $appointment->save();
            }

            if ($appointment->refund_claim_expires_at && $appointment->refund_claim_expires_at->lessThanOrEqualTo($now)) {
                $expiresAt = $appointment->refund_claim_expires_at;
                $note = trim(
                    ($appointment->admin_comment ?? '') .
                    ' | Refund claim expired on ' . ($expiresAt ? $expiresAt->format('Y-m-d H:i:s') : $now->format('Y-m-d H:i:s')) . '.'
                );

                $appointment->update([
                    'payment_status' => 'refund_claim_expired',
                    'admin_comment' => $note,
                ]);

                $this->notifyUser($appointment->fresh(), 'expired');
                $expiredCount++;
                continue;
            }

            $firstReminderDueAt = $appointment->refund_claim_approved_at
                ? $appointment->refund_claim_approved_at->copy()->addHours($firstReminderHours)
                : null;

            if (
                $firstReminderDueAt
                && is_null($appointment->refund_claim_first_reminder_sent_at)
                && $firstReminderDueAt->lessThanOrEqualTo($now)
            ) {
                $this->notifyUser($appointment, 'first_24h');
                $appointment->update([
                    'refund_claim_first_reminder_sent_at' => now(),
                ]);
                $firstReminderCount++;
            }

            $finalReminderDueAt = $appointment->refund_claim_expires_at
                ? $appointment->refund_claim_expires_at->copy()->subHours($finalReminderHours)
                : null;

            if (
                $finalReminderDueAt
                && is_null($appointment->refund_claim_reminder_sent_at)
                && $finalReminderDueAt->lessThanOrEqualTo($now)
            ) {
                $this->notifyUser($appointment, 'final_reminder');
                $appointment->update([
                    'refund_claim_reminder_sent_at' => now(),
                ]);
                $finalReminderCount++;
            }
        }

        $this->info(
            "Refund claim maintenance complete. First reminders: {$firstReminderCount}, final reminders: {$finalReminderCount}, expired: {$expiredCount}."
        );

        return self::SUCCESS;
    }

    private function notifyUser(Schedule $appointment, string $type): void
    {
        $user = $appointment->member_id ? User::find($appointment->member_id) : null;
        $name = $appointment->client_name ?: ($user?->name ?? 'Customer');
        $expiresAt = $appointment->refund_claim_expires_at;
        $expiresText = $expiresAt ? $expiresAt->format('M d, Y h:i A') : 'N/A';
        $claimCode = $this->extractRefundClaimCode($appointment->admin_comment) ?: 'N/A';

        $message = null;
        switch ($type) {
            case 'first_24h':
                $message = "Hello {$name}, reminder: your refund claim code {$claimCode} is approved for in-clinic payout. Please keep this code. Claim deadline: {$expiresText}.";
                break;
            case 'final_reminder':
                $message = "Hello {$name}, final reminder: your refund claim code {$claimCode} is nearing expiry. Please claim it at the clinic cashier before {$expiresText}.";
                break;
            case 'expired':
                $message = "Hello {$name}, your refund claim code {$claimCode} has expired because it was not claimed before {$expiresText}. Please go to the clinic and talk to the admin so they can still process it.";
                break;
        }

        if ($message === null) {
            return;
        }

        $toEmail = $appointment->email ?: ($user?->email ?? null);
        if ($toEmail) {
            try {
                Mail::raw($message, function ($mail) use ($toEmail, $type) {
                    $subject = 'Refund claim update';
                    switch ($type) {
                        case 'first_24h':
                            $subject = 'Refund claim reminder';
                            break;
                        case 'final_reminder':
                            $subject = 'Final refund claim reminder';
                            break;
                        case 'expired':
                            $subject = 'Refund claim expired';
                            break;
                    }
                    $mail->to($toEmail)->subject($subject);
                });
            } catch (\Throwable $e) {
                Log::error('Refund claim email failed', [
                    'schedule_id' => $appointment->id,
                    'type' => $type,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $phone = $appointment->phone_number ?: ($user?->contact_number ?? null);
        $this->sendHttpsms($phone, $message, [
            'schedule_id' => $appointment->id,
            'type' => $type,
        ]);
    }

    private function sendHttpsms(?string $rawPhone, string $message, array $context = []): void
    {
        $to = $this->normalizeSmsPhone($rawPhone);
        $from = trim((string) env('HTTPSMS_FROM_NUMBER'));

        if (!$to) {
            Log::warning('Refund claim SMS skipped: invalid recipient phone', array_merge($context, [
                'raw_phone' => $rawPhone,
            ]));
            return;
        }

        if ($from === '') {
            Log::error('Refund claim SMS skipped: missing HTTPSMS_FROM_NUMBER', array_merge($context, [
                'to' => $to,
            ]));
            return;
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => env('HTTPSMS_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.httpsms.com/v1/messages/send', [
                'from' => $from,
                'to' => $to,
                'content' => $message,
            ]);

            if (!$response->successful()) {
                Log::error('Refund claim SMS failed', array_merge($context, [
                    'to' => $to,
                    'from' => $from,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]));
                return;
            }

            Log::info('Refund claim SMS accepted', array_merge($context, [
                'to' => $to,
                'from' => $from,
                'status' => $response->status(),
            ]));
        } catch (\Throwable $e) {
            Log::error('Refund claim SMS exception: ' . $e->getMessage(), array_merge($context, [
                'to' => $to,
                'from' => $from,
            ]));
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
