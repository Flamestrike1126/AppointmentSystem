<?php

namespace App\Livewire\Admin;

use App\Models\Schedule;  // ← Use Schedule model
use Livewire\Component;
use Carbon\Carbon;

class UpcomingAppointments extends Component
{
    public $schedules = [];  // ← Changed from appointments
    public $range = 'today';
    public $selectedScheduleId;
    public $selectedStatus = 'completed';
    public $showStatusModal = false;

    protected $queryString = ['range'];

    public function mount()
    {
        $this->loadSchedules();  // ← Changed method name
    }

    public function updatedRange()
    {
        $this->loadSchedules();
    }

    private function loadSchedules()  // ← Changed from loadAppointments
    {
        $query = Schedule::orderBy('date')
            ->orderBy('Time');  // ← Note: your column is 'Time' (capital T)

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

        $this->schedules = $query->get();  // ← Changed variable name
    }

    public function checkIn($id)
    {
        $schedule = Schedule::find($id);
        $schedule->update(['status' => 'checked-in']);
        $this->loadSchedules();
        session()->flash('message', 'Client checked in!');
    }

    public function completeAppointment($id)
    {
        $schedule = Schedule::find($id);  // ← Use Schedule
        $schedule->update([
            'status' => 'completed',
            'admin_comment' => 'Completed by ' . auth()->user()->name
        ]);

        $this->loadSchedules();
        session()->flash('message', 'Appointment completed!');
    }

    public function sendReminder($id)
    {
        $schedule = Schedule::find($id);
        session()->flash('message', 'Reminder sent to ' . $schedule->client_name);
        $this->loadSchedules();
    }

    public function openStatusModal($id)
    {
        $this->selectedScheduleId = $id;
        $this->showStatusModal = true;
    }

    public function updateStatus()
    {
        $schedule = Schedule::find($this->selectedScheduleId);
        $schedule->update(['status' => $this->selectedStatus]);
        $this->loadSchedules();
        $this->showStatusModal = false;
        session()->flash('message', 'Status updated!');
    }

    public function render()
    {
        return view('livewire.admin.upcoming-appointments');
    }
}
