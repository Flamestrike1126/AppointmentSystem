{{-- resources/views/livewire/appointment/create.blade.php --}}
<div>
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <input type="date"
           wire:model="date"
           class="form-control"
           x-data
           x-on:change="
                if (@js($blockedDates).includes($event.target.value)) {
                    alert('This date is blocked.');
                    $event.target.value = '';
                }
           ">

    @error('date') <small class="text-danger">{{ $message }}</small> @enderror

    <button wire:click="submit" class="btn btn-primary mt-3">
        Book Appointment
    </button>
</div>
