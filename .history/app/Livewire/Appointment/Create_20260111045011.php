<?php

// app/Livewire/Appointment/Create.php
namespace App\Livewire\Appointment;

use Livewire\Component;
use App\Models\BlockedDate;
use App\Models\Appointment;

class Create extends Component
{
    public $date;
    public array $blockedDates = [];

    public function mount()
    {
        $this->blockedDates = BlockedDate::where('is_active', true)
            ->pluck('date')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->toArray();
    }

    public function submit()
    {
        $this->validate([
            'date' => [
                'required',
                'date',
                function ($attr, $value, $fail) {
                    if (BlockedDate::where('date', $value)->exists()) {
                        $fail('Selected date is unavailable.');
                    }
                }
            ],
        ]);

        Appointment::create([
            'date' => $this->date,
            // add other appointment fields here
        ]);

        session()->flash('success', 'Appointment booked successfully.');
        $this->reset('date');
    }

    public function render()
    {
        return view('livewire.appointment.create');
    }
}
