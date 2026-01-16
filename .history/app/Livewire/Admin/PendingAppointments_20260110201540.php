<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PendingAppointments extends Component
{
    public $appointments = [];

    public function mount()
    {
        $this->appointments = DB::table('schedule')
            ->leftJoin('users', 'schedule.member_id', '=', 'users.id')
            ->where('schedule.status', 'pending')
            ->orderByDesc('schedule.created_at')
            ->select(
                'schedule.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.contact_number as user_phone'
            )
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.pending-appointments');
    }
}
