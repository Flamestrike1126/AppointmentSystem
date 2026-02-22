<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\BlockedDate;
use App\Models\ClinicUpdate;     // ✅ add
use Carbon\Carbon;              // ✅ add

class BlockedDates extends Component
{
    public $date;
    public $reason;

    protected function rules()
    {
        return [
            'date'   => 'required|date|unique:blocked_dates,date',
            'reason' => 'nullable|string|max:255',
        ];
    }

    public function save()
    {
        $this->validate();

        $blocked = BlockedDate::create([
            'date'   => $this->date,
            'reason' => $this->reason,
        ]);

        // ✅ Also add to Clinic Updates (NOT Livewire page, just DB insert)
        $prettyDate = Carbon::parse($blocked->date)->format('M d, Y');

        ClinicUpdate::create([
            'title'   => "Clinic closed on {$prettyDate}",
            'content' => "Appointments are not available on {$prettyDate}."
                       . ($blocked->reason ? "\nReason: {$blocked->reason}" : ""),
            'read_by' => [], // ✅ important since your model has read_by
        ]);

        $this->reset(['date', 'reason']);
        session()->flash('success', 'Date blocked successfully (posted to Clinic Updates).');
    }

    public function delete($id)
    {
        $item = BlockedDate::findOrFail($id);

        // OPTIONAL: also post when unblocking
        $prettyDate = Carbon::parse($item->date)->format('M d, Y');

        $item->delete();

        ClinicUpdate::create([
            'title'   => "Clinic reopened on {$prettyDate}",
            'content' => "Appointments are available again for {$prettyDate}.",
            'read_by' => [],
        ]);
    }

    public function render()
    {
        return view('livewire.admin.blocked-dates', [
            'blockedDates' => BlockedDate::orderBy('date')->get(),
        ]);
    }
}
