<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Schedule;
use App\Models\User;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';
    protected $description = 'Send appointment reminders: midnight daily blast + 2-hours-before (no DB changes)';

    public function handle(): int
    {
        $now = now();
        $today = $now->toDateString();

        // ✅ Eloquent query so we get Schedule models
        $base = Schedule::query()
            ->whereIn('status', ['approved', 'confirmed'])
            ->where('payment_status', 'paid')
            ->whereDate('date', $today);

        /**
         * A) MIDNIGHT DAILY BLAST (send ALL today's appointments)
         * Window: 00:00–00:02 to ensure it runs even with 1-minute scheduler tick.
         */
        $midnightStart = Carbon::parse($today . ' 00:00:00');
        $midnightEnd   = Carbon::parse($today . ' 00:02:00');

        if ($now->between($midnightStart, $midnightEnd)) {
            $blastKey = "reminder:dailyblast:" . $today;

            if (Cache::add($blastKey, 1, now()->addDays(2))) {
                $apps = (clone $base)->get();

                foreach ($apps as $appt) {
                    $this->notify($appt, 'dailyblast');
                }

                $this->info("✅ Midnight daily blast sent for {$today} ({$apps->count()} appointments).");
            } else {
                $this->info("⏭ Daily blast already sent for {$today}.");
            }
        }

        /**
         * B) 2-HOURS-BEFORE reminder per appointment
         * ✅ Correct logic: compare NOW to (appointment_time - 2 hours)
         * Window: ±5 minutes around trigger time.
         */
        $todays = (clone $base)->get();

        foreach ($todays as $appt) {
            try {
                $apptDateTime = Carbon::parse($appt->date . ' ' . $appt->Time);
            } catch (\Throwable $e) {
                Log::warning("Cannot parse datetime for schedule #{$appt->id} (date={$appt->date}, Time={$appt->Time})");
                continue;
            }

            $triggerAt = $apptDateTime->copy()->subHours(2);
            $windowStart = $triggerAt->copy()->subMinutes(5);
            $windowEnd   = $triggerAt->copy()->addMinutes(5);

            if ($now->between($windowStart, $windowEnd)) {
                $key = "reminder:2h:{$appt->id}:" . $apptDateTime->format('Y-m-d_H:i');

                if (Cache::add($key, 1, now()->addDays(2))) {
                    $this->notify($appt, '2h');
                    $this->info("✅ 2-hour reminder sent for appointment #{$appt->id}");
                } else {
                    $this->info("⏭ 2-hour reminder already sent for appointment #{$appt->id}");
                }
            }
        }

        return self::SUCCESS;
    }

    /**
     * ✅ Safe: accepts Schedule model or stdClass (converts if needed)
     */
    private function notify($appt, string $type): void
    {
        if (!($appt instanceof Schedule)) {
            if (!isset($appt->id)) return;
            $appt = Schedule::find($appt->id);
            if (!$appt) return;
        }

        $now = now();

        $user = $appt->member_id ? User::find($appt->member_id) : null;

        // Prefer schedule table fields first (because you have these columns)
        $name  = $appt->client_name ?? $user?->name ?? 'Customer';
        $email = $appt->email ?? $user?->email;
        $phone = $appt->phone_number ?? $user?->contact_number;

        $dateFormatted = Carbon::parse($appt->date)->format('M d, Y');

        // Appointment datetime (for formatting + expected send time in message)
        $appointmentDateTime = null;
        $appointmentTimeFormatted = (string) $appt->Time;

        try {
            $appointmentDateTime = Carbon::parse($appt->date . ' ' . $appt->Time);
            $appointmentTimeFormatted = $appointmentDateTime->format('g:i A');
        } catch (\Throwable $e) {
            // keep raw string time
        }

        // Expected send time (for debugging)
        if ($type === '2h' && $appointmentDateTime) {
            $expectedSend = $appointmentDateTime->copy()->subHours(2)->format('M d, Y g:i A');
            $whenText = 'in about 2 hours';
        } else {
            $expectedSend = Carbon::parse($appt->date . ' 00:00:00')->format('M d, Y g:i A');
            $whenText = 'today';
        }

        $currentSystemTime = $now->format('M d, Y g:i A');

        $subject = "⏰ Appointment Reminder (DEBUG MODE)";
        $message =
            "Hello {$name},\n\n" .
            "This is a reminder that you have an appointment {$whenText}.\n\n" .
            "📅 Appointment Date: {$dateFormatted}\n" .
            "🕒 Appointment Time: {$appointmentTimeFormatted}\n\n" .
            "🧠 System Current Time: {$currentSystemTime}\n" .
            "🎯 Expected Send Time: {$expectedSend}\n";

        // ✅ EMAIL
        if (!empty($email)) {
            try {
                Mail::raw($message, fn($mail) => $mail->to($email)->subject($subject));
            } catch (\Throwable $e) {
                Log::error("Email failed for schedule #{$appt->id}: " . $e->getMessage());
            }
        }

        // ✅ SMS (HTTPSMS)
        $this->sendHttpsms($phone, $message, [
            'schedule_id' => $appt->id,
            'mode' => $type,
        ]);
    }

    private function sendHttpsms(?string $rawPhone, string $message, array $context = []): void
    {
        $to = $this->normalizeSmsPhone($rawPhone);
        $from = trim((string) env('HTTPSMS_FROM_NUMBER'));

        if (!$to) {
            Log::warning('Reminder SMS skipped: invalid recipient phone', array_merge($context, [
                'raw_phone' => $rawPhone,
            ]));
            return;
        }

        if ($from === '') {
            Log::error('Reminder SMS skipped: missing HTTPSMS_FROM_NUMBER', array_merge($context, [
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
                Log::error('Reminder SMS failed', array_merge($context, [
                    'to' => $to,
                    'from' => $from,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]));
                return;
            }

            Log::info('Reminder SMS accepted', array_merge($context, [
                'to' => $to,
                'from' => $from,
                'status' => $response->status(),
            ]));
        } catch (\Throwable $e) {
            Log::error('Reminder SMS exception: ' . $e->getMessage(), array_merge($context, [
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
}
