<?php
// app/Livewire/Admin/BlockedDates.php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\BlockedDate;
use Livewire\Attributes\Layout;

#[Layout('admin.layouts.app')] // Ensure this layout exists
class BlockedDates extends Component
{
    public $date;
    public $reason;

    // Validation rules
    protected function rules()
    {
        return [
            'date'   => 'required|date|unique:blocked_dates,date',
            'reason' => 'nullable|string|max:255',
        ];
    }

    // Save a new blocked date
    public function save()
    {
        $this->validate();

        BlockedDate::create([
            'date'   => $this->date,
            'reason' => $this->reason,
        ]);

        $this->reset(['date', 'reason']);
        session()->flash('success', 'Date blocked successfully.');
    }

    // Delete a blocked date
    public function delete($id)
    {
        BlockedDate::findOrFail($id)->delete();
        session()->flash('success', 'Blocked date removed successfully.');
    }

    // Render the component
     public function render()
    {
        return view('livewire.admin.blocked-dates', [
            'blockedDates' => BlockedDate::orderBy('date')->get(),
        ])->layout('admin.layouts.app'); // <-- this tells Livewire to use your admin layout
    }
}
