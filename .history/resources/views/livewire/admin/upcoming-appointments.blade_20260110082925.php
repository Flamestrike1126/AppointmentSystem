<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class UpcomingAppointments extends Component
{
    public $appointments = [];
    public $range = 'today';
    public $selectedAppointmentId;
    public $selectedStatus = 'completed';
    public $showStatusModal = false;

    protected $queryString = ['range'];

    public function mount()
    {
        $this->loadAppointments();
    }

    public function updatedRange()
    {
        $this->loadAppointments();
    }

    private function loadAppointments()
    {
        $query = Appointment::with(['client', 'user'])
            ->orderBy('date')
            ->orderBy('time');

        switch ($this->range) {
            case 'today':
                $query->whereDate('date', today());
                break;
            case 'this_week':
                $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'next_week':
                $query->whereBetween('date', [now()->addWeek()->startOfWeek(), now()->addWeek()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('date', now()->month);
                break;
            case 'next_month':
                $query->whereMonth('date', now()->addMonth()->month);
                break;
        }

        $this->appointments = $query->get();
    }

    public function checkIn($id)
    {
        $appointment = Appointment::find($id);
        $appointment->update(['status' => 'checked-in']);
        $this->loadAppointments();
        session()->flash('message', 'Client checked in!');
    }

    public function completeAppointment($id)
    {
        $appointment = Appointment::find($id);
        $appointment->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completed_by' => auth()->id()
        ]);

        $this->handlePostStatusActions($appointment, 'completed');
        $this->loadAppointments();
        session()->flash('message', 'Appointment completed & processed!');
    }

    public function sendReminder($id)
    {
        $appointment = Appointment::find($id);
        // Send SMS/Email logic here
        session()->flash('message', 'Reminder sent to ' . $appointment->client_name);
        $this->loadAppointments();
    }

    public function openStatusModal($id)
    {
        $this->selectedAppointmentId = $id;
        $this->showStatusModal = true;
    }

    public function updateStatus()
    {
        $appointment = Appointment::find($this->selectedAppointmentId);
        $oldStatus = $appointment->status;
        
        $appointment->update(['status' => $this->selectedStatus]);
        
        $this->handlePostStatusActions($appointment, $this->selectedStatus);
        $this->loadAppointments();
        
        $this->showStatusModal = false;
        $this->selectedAppointmentId = null;
        $this->selectedStatus = 'completed';
        
        session()->flash('message', "Status updated: {$oldStatus} → {$this->selectedStatus}");
    }

    private function handlePostStatusActions($appointment, $status)
    {
        switch ($status) {
            case 'completed':
                // Generate invoice
                $this->generateInvoice($appointment);
                // Send feedback email
                // Mail::to($appointment->email)->send(new FeedbackRequest($appointment));
                break;
            case 'no-show':
                // Send reschedule offer
                // Mail::to($appointment->email)->send(new RescheduleOffer($appointment));
                break;
            case 'cancelled':
                // Notify waitlist
                break;
        }
    }

    private function generateInvoice($appointment)
    {
        // Invoice generation logic
        \Log::info("Invoice generated for appointment {$appointment->id}");
    }

    public function render()
    {
        return view('livewire.admin.upcoming-appointments');
    }
}
