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
    public $verifyPaymentId = null;
    public $admin_comment = '';
    public $notification = null;
    public $notificationType = '';
    public $reschedId = null;
    public $declineReason = '';
    public $filter = 'all'; // all | payment | reschedule



    public function mount()
    {
        $this->loadAppointments();
    }
    public function setFilter($filter)
{
    $allowed = ['all', 'payment', 'reschedule'];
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

    if ($this->filter === 'payment') {
        $query->where('schedule.status', 'pending');
    } elseif ($this->filter === 'reschedule') {
        $query->where('schedule.status', 'reschedule_requested');
    } else {
        $query->whereIn('schedule.status', ['pending', 'reschedule_requested']);
    }

    $this->appointments = $query->get();
}



    /* ===============================
       VERIFY PAYMENT (POP-UP ACTIONS)
       =============================== */

    public function openVerifyPayment($id)
    {
        $this->verifyPaymentId = $id;
    }

    public function verifyPaymentApprove()
    {
        $appointment = Schedule::findOrFail($this->verifyPaymentId);

        $appointment->update([
            'payment_status' => 'verified',
            'status' => 'approved',
            'is_read' => 1,
            'admin_comment' => 'Payment verified and approved',
        ]);

        $this->notify($appointment, 'approved');

        $this->verifyPaymentId = null;
        $this->loadAppointments();
        $this->showNotification('Payment verified and appointment approved!', 'success');
    }

    public function verifyPaymentDecline()
    {
        $this->validate([
            'admin_comment' => 'required|string|max:255'
        ]);

        $appointment = Schedule::findOrFail($this->verifyPaymentId);

        $appointment->update([
            'payment_status' => 'declined',
            'status' => 'declined',
            'is_read' => 1,
            'admin_comment' => $this->admin_comment,
        ]);

        $this->notify($appointment, 'declined');

        $this->verifyPaymentId = null;
        $this->admin_comment = '';
        $this->loadAppointments();
        $this->showNotification('Payment declined.', 'error');
    }

    /* ===============================
       NOTIFICATIONS
       =============================== */

    private function notify($appointment, $type)
    {
        $user = User::find($appointment->member_id);
        if (!$user) return;

        $message = match ($type) {
            'approved' =>
                "Hello {$user->name}, your appointment has been APPROVED.\n📅 {$appointment->date}\n🕒 {$appointment->Time}",
            'declined' =>
                "Hello {$user->name}, your appointment was DECLINED.\nReason: {$appointment->admin_comment}",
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
            Log::error('SMS error: ' . $e->getMessage());
        }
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
    public function openReschedule($id)
{
    $this->reschedId = $id;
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

    $this->reschedId = null;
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

    $this->reschedId = null;
    $this->declineReason = '';
    $this->loadAppointments();
    $this->showNotification('Reschedule request declined.', 'error');
}

}
