@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* Professional Layout */
    .filters-wrapper { display: flex; gap: 10px; margin-bottom: 24px; overflow-x: auto; padding-bottom: 8px; }
    .filter-btn { 
        background: white; border: 1px solid #e2e8f0; padding: 10px 20px; border-radius: 14px; 
        font-size: 14px; font-weight: 600; color: #64748b; transition: all 0.2s; text-decoration: none;
    }
    .filter-active { background: #6366f1; color: #fff !important; border-color: #6366f1; }

    /* The Appointment Card */
    .appointment-card { background: white; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); overflow: hidden; }
    
    /* DROPDOWN AND BUTTON - FIXED POSITION */
    .status-select {
        width: 100%;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 14px;
        margin-bottom: 8px;
        background-color: #f8fafc;
    }
    .btn-update-appointment {
        width: 100%;
        background: #6366f1;
        color: white;
        padding: 10px;
        border-radius: 10px;
        font-weight: 700;
        text-align: center;
        border: none;
        transition: 0.2s;
        cursor: pointer;
    }
    .btn-update-appointment:hover { background: #4f46e5; transform: translateY(-1px); }
</style>

<div class="py-6">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Upcoming Appointments</h1>
        <p class="text-slate-500 font-medium">Manage your clinic schedule and update statuses below.</p>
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
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Patient Details</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Date & Time</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider" style="width: 250px;">Change Status</th>
                    <th class="px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-wider">Remind</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($appointments as $app)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-5">
                        <div class="font-bold text-slate-800 text-base">{{ $app->client_name ?? $app->user_name }}</div>
                        <div class="text-xs text-slate-500"><i class="fas fa-phone mr-1"></i> {{ $app->phone_number ?? $app->user_phone }}</div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                        <div class="text-xs text-indigo-600 font-bold uppercase">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                    </td>
                    
                    <td class="px-6 py-5">
                        <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                            @csrf @method('PUT')
                            <select name="status" class="status-select">
                                <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn-update-appointment">
                                Update Appointment
                            </button>
                        </form>
                    </td>

                    <td class="px-6 py-5 text-center">
                        <button class="p-3 rounded-full bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all border-none" onclick="sendReminder({{ $app->id }}, this)">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">No upcoming appointments.</td></tr>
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
            btn.classList.replace('text-indigo-600', 'text-green-600');
            setTimeout(() => { icon.className = 'fas fa-paper-plane'; btn.classList.replace('text-green-600', 'text-indigo-600'); }, 2000);
        }
    });
}
</script>
@endsection