{{-- resources/views/livewire/admin/blocked-dates.blade.php --}}
<div>
    <h4 class="mb-3">Blocked Dates</h4>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="date" wire:model.defer="date" class="form-control">
            @error('date') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-5">
            <input type="text" wire:model.defer="reason" class="form-control" placeholder="Reason (optional)">
        </div>

        <div class="col-md-3">
            <button class="btn btn-danger w-100">Block Date</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Reason</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blockedDates as $item)
                <tr>
                    <td>{{ $item->date->format('M d, Y') }}</td>
                    <td>{{ $item->reason ?? '—' }}</td>
                    <td>
                        <button wire:click="delete({{ $item->id }})"
                                class="btn btn-sm btn-outline-danger">
                            Unblock
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No blocked dates</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
