<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdminNotificationController extends Controller
{
    /**
     * Send SMS & Email instantly
     */
    public function sendInstant($user, $type, $appointmentDate, $appointmentTime)
    {
        // --- MESSAGE TEMPLATES ---
        switch ($type) {
            case 'approved':
                $subject = 'Appointment Approved';
                $message = "Hello {$user->name}, your appointment has been approved on {$appointmentDate} at {$appointmentTime}. Please arrive 10 minutes early.";
                break;
            case 'rejected':
                $subject = 'Appointment Rejected';
                $message = "Hello {$user->name}, your appointment on {$appointmentDate} at {$appointmentTime} was rejected. Please contact us for details.";
                break;
            case 'completed':
                $subject = 'Appointment Completed';
                $message = "Hello {$user->name}, thank you for visiting EyeOpticare!";
                break;
            default:
                return false;
        }

        // --- SEND EMAIL ---
        try {
            Mail::raw($message, function ($mail) use ($user, $subject) {
                $mail->to($user->email)
                     ->subject($subject);
            });
            Log::info("Email sent to {$user->email} for {$type}");
        } catch (\Exception $e) {
            Log::error("Email failed to {$user->email}: " . $e->getMessage());
        }

        // --- SEND SMS ---
        $phone = $user->contact_number;
        if (preg_match('/^09\d{9}$/', $phone)) {
            $phone = '+63' . substr($phone, 1);
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => env('HTTPSMS_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.httpsms.com/v1/messages/send', [
                'from' => env('HTTPSMS_FROM_NUMBER'),
                'to' => $phone,
                'content' => $message,
            ]);

            Log::info("SMS sent to {$phone} for {$type}", ['response' => $response->body()]);
        } catch (\Exception $e) {
            Log::error("SMS failed to {$phone}: " . $e->getMessage());
        }

        return true;
    }
}
