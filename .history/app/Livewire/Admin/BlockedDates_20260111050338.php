<?php
// app/Livewire/Admin/BlockedDates.php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\BlockedDate;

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

        BlockedDate::create([
            'date'   => $this->date,
            'reason' => $this->reason,
        ]);

        $this->reset(['date', 'reason']);
        session()->flash('success', 'Date blocked successfully.');
    }

    public function delete($id)
    {
        BlockedDate::findOrFail($id)->delete();
    }

   class BlockedDates extends Component
{
    public function render()
    {
        return view('livewire.admin.blocked-dates')
            ->layout('admin.layouts.app');
    }
}

}
