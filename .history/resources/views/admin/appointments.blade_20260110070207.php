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

    /* Modern Status Pills */
    .status-pill { padding: 6px 12px; border-radius: 10px; font-weight: 700; font-size: 11px; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px; }
    .status-completed { background: #ecfdf5; color: #059669; }
    .status-pending { background: #fefce8; color: #a16207; }
    .status-approved { background: #eff6ff; color: #2563eb; }
    .status-declined { background: #fef2f2; color: #dc2626; }

    /* Action Buttons */
    .action-group { display: flex; justify-content: center; gap: 8px; }
    .btn-action {
        width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;
        border-radius: 10px; transition: all 0.2s; border: none; cursor: pointer;
    }
    .btn-reminder { background: #eef2ff; color: #4f46e5; }
    .btn-status { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0 !important; }
    .btn-status:hover { background: #6366f1; color: white; border-color: #6366f1 !important; }

    .appointment-card { background: white; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
</style>

<div class="py-6">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Clinic Schedule</h1>
        <p class="text-slate-500 font-medium">View details and update appointment status below.</p>
    </div>

    <div class="filters-wrapper">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
    </div>

    <div class="appointment-card overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Patient</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Schedule</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-center text-[11px] font-bold text-slate-400 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($appointments as $app)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $app->client_name ?? $app->user_name }}</div>
                        <div class="text-xs text-slate-500">{{ $app->phone_number ?? $app->user_phone }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                        <div class="text-xs text-indigo-600 font-bold">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="status-pill {{ $app->status == 'approved' ? 'status-approved' : ($app->status == 'declined' ? 'status-declined' : 'status-pending') }}">
                            {{ ucfirst($app->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="action-group">
                            <button class="btn-action btn-reminder" onclick="sendReminder({{ $app->id }}, this)" title="Send Reminder">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                            <button class="btn-action btn-status" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" title="Change Status">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-[20px] shadow-2xl">
                            <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-0 p-6 pb-0">
                                    <h5 class="font-bold text-xl">Update Status</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-6">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Change Status to:</label>
                                    <select name="status" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 mb-4" onchange="toggleComment({{ $app->id }}, this.value)">
                                        <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                        <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done / Completed</option>
                                        <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>

                                    <div id="commentBox{{ $app->id }}" style="display: {{ $app->status == 'declined' ? 'block' : 'none' }}">
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Reason (Optional)</label>
                                        <textarea name="admin_comment" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500" rows="3">{{ $app->admin_comment }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 p-6 pt-0">
                                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200">Update Appointment</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleComment(id, value) {
    document.getElementById(`commentBox${id}`).style.display = (value === 'declined') ? 'block' : 'none';
}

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