<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;

class PendingAppointments extends Component
{
    public $appointments;
    public $declineId = null;
    public $admin_comment = '';

    protected $listeners = ['refreshAppointments' => '$refresh'];

    public function mount()
    {
        $this->loadAppointments();
    }

    public function loadAppointments()
    {
        $this->appointments = Schedule::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function openDecline($id)
    {
        $this->declineId = $id;
        $this->admin_comment = '';
    }

    public function approve($id)
    {
        $appointment = Schedule::findOrFail($id);
        $appointment->status = 'approved';
        $appointment->is_read = 1;
        $appointment->admin_comment = 'Approved by admin';
        $appointment->save();

        // Optional: send notification
        $user = User::find($appointment->member_id);
        if ($user) {
            $this->sendNotification($user, 'approved', $appointment->date, $appointment->Time);
        }

        session()->flash('success', 'Appointment approved successfully.');
        $this->loadAppointments();
    }

    public function decline()
    {
        $this->validate([
            'admin_comment' => 'required|string|max:255',
        ]);

        $appointment = Schedule::findOrFail($this->declineId);
        $appointment->status = 'declined';
        $appointment->admin_comment = $this->admin_comment;
        $appointment->is_read = 1;
        $appointment->save();

        $user = User::find($appointment->member_id);
        if ($user) {
            $this->sendNotification($user, 'declined', $appointment->date, $appointment->Time);
        }

        session()->flash('success', 'Appointment declined: ' . $this->admin_comment);
        $this->declineId = null;
        $this->admin_comment = '';
        $this->loadAppointments();
    }

    private function sendNotification($user, $type, $date, $time)
    {
        // Simple email/SMS logic
        $message = '';
        if ($type === 'approved') {
            $message = "Hello {$user->name}, your appointment is APPROVED for {$date} at {$time}.";
        } elseif ($type === 'declined') {
            $message = "Hello {$user->name}, your appointment was DECLINED for {$date} at {$time}.";
        }

        // EMAIL
        try {
            \Mail::raw($message, function($mail) use ($user, $type) {
                $mail->to($user->email)->subject("Appointment {$type}");
            });
        } catch (\Exception $e) {
            \Log::error('Email failed: ' . $e->getMessage());
        }

        // SMS (optional, your existing HTTPSMS code)
    }

    public function render()
    {
        return view('livewire.admin.pending-appointments');
    }
}
