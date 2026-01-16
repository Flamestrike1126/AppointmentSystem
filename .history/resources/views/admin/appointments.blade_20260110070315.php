@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* Filter & Layout styles */
    .filters-wrapper { display: flex; gap: 10px; margin-bottom: 24px; overflow-x: auto; padding-bottom: 8px; }
    .filter-btn { 
        background: white; border: 1px solid #e2e8f0; padding: 10px 20px; border-radius: 14px; 
        font-size: 14px; font-weight: 600; color: #64748b; transition: all 0.2s; text-decoration: none; white-space: nowrap;
    }
    .filter-active { background: #6366f1; color: #fff !important; border-color: #6366f1; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2); }

    /* Modern Table Design */
    .appointment-card { background: white; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); overflow: hidden; }
    
    /* Inline Form Styling */
    .inline-select {
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        font-size: 13px;
        font-weight: 600;
        outline: none;
        background-color: #f8fafc;
    }
    .btn-update-inline {
        background: #6366f1;
        color: white;
        padding: 6px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        transition: all 0.2s;
        border: none;
    }
    .btn-update-inline:hover { background: #4f46e5; transform: translateY(-1px); }
    
    .btn-reminder-circle {
        width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 50%; background: #eef2ff; color: #4f46e5; border: none; transition: 0.2s;
    }
    .btn-reminder-circle:hover { background: #4f46e5; color: white; }
</style>

<div class="py-6">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Clinic Schedule</h1>
        <p class="text-slate-500 font-medium">Update status directly in the list below.</p>
    </div>

    <div class="filters-wrapper">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
    </div>

    <div class="appointment-card">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Patient</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Schedule</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Set New Status</th>
                    <th class="px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-wider">Remind</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($appointments as $app)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-5">
                        <div class="font-bold text-slate-800">{{ $app->client_name ?? $app->user_name }}</div>
                        <div class="text-xs text-slate-500">{{ $app->phone_number ?? $app->user_phone }}</div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                        <div class="text-xs text-indigo-600 font-bold">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                    </td>
                    
                    <td class="px-6 py-5">
                        <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <select name="status" class="inline-select">
                                <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn-update-inline">Update</button>
                        </form>
                    </td>

                    <td class="px-6 py-5 text-center">
                        <button class="btn-reminder-circle" onclick="sendReminder({{ $app->id }}, this)">
                            <i class="fas fa-paper-plane text-[10px]"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function sendReminder(id, btn) {
    if(!confirm('Send reminder?')) return;
    const icon = btn.querySelector('i');
    icon.className = 'fas fa-spinner fa-spin';
    
    fetch(`{{ url('admin/appointments') }}/${id}/reminder`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            icon.className = 'fas fa-check';
            btn.style.background = '#d1fae5';
            setTimeout(() => { icon.className = 'fas fa-paper-plane'; btn.style.background = ''; }, 2000);
        }
    });
}
</script>
@endsection