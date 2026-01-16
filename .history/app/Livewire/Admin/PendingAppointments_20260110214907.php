<?php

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
    public $declineId = null;
    public $admin_comment = '';
    public $notification = null; // Add notification property
    public $notificationType = ''; // Add notification type

    public function mount()
    {
        $this->loadAppointments();
    }

    public function loadAppointments()
    {
        $this->appointments = DB::table('schedule')
            ->leftJoin('users', 'schedule.member_id', '=', 'users.id')
            ->select(
                'schedule.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.contact_number as user_phone'
            )
            ->where('schedule.status', 'pending')
            ->orderBy('schedule.created_at', 'desc')
            ->get();
    }

    public function approve($id)
    {
        $appointment = Schedule::findOrFail($id);
        $appointment->update([
            'status' => 'approved',
            'is_read' => 1,
            'admin_comment' => 'Approved by admin'
        ]);

        $this->notify($appointment, 'approved');
        $this->loadAppointments();
        
        // Show success popup
        $this->showNotification('Appointment approved successfully!', 'success');
    }

    public function openDecline($id)
    {
        $this->declineId = $id;
        $this->admin_comment = '';
    }

    public function decline()
    {
        $this->validate([
            'admin_comment' => 'required|string|max:255'
        ]);

        $appointment = Schedule::findOrFail($this->declineId);
        $appointment->update([
            'status' => 'declined',
            'admin_comment' => $this->admin_comment,
            'is_read' => 1
        ]);

        $this->notify($appointment, 'declined');

        $this->declineId = null;
        $this->admin_comment = '';
        $this->loadAppointments();

        // Show success popup
        $this->showNotification('Appointment declined successfully!', 'error');
    }

    private function notify($appointment, $type)
    {
        $user = User::find($appointment->member_id);
        if (!$user) return;

        $message = match ($type) {
            'approved' =>
                "Hello {$user->name}, your appointment is APPROVED!\n📅 {$appointment->date}\n🕒 {$appointment->Time}",
            'declined' =>
                "Hello {$user->name}, your appointment was declined.\nReason: {$appointment->admin_comment}",
            default => null
        };

        if (!$message) return;

        // EMAIL
        try {
            Mail::raw($message, fn ($m) => $m->to($user->email)->subject('Appointment Update'));
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        // SMS
        $phone = preg_replace('/^09/', '+639', $user->contact_number);
        try {
            Http::withHeaders([
                'x-api-key' => env('HTTPSMS_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.httpsms.com/v1/messages/send', [
                'from' => env('HTTPSMS_FROM_NUMBER'),
                'to' => $phone,
                'content' => $message,
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    // Method to show notification popup
    public function showNotification($message, $type = 'success')
    {
        $this->notification = $message;
        $this->notificationType = $type;
        
        // Auto-clear notification after 3 seconds
        $this->dispatch('notification-shown');
    }

    // Method to clear notification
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
