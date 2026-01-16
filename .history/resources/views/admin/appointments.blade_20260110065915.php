@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* Clean, modern filter pills */
    .filters-wrapper { 
        display: flex; 
        gap: 10px; 
        margin-bottom: 24px; 
        overflow-x: auto;
        padding-bottom: 5px;
    }
    .filter-btn { 
        background: white; 
        border: 1px solid #e2e8f0; 
        padding: 10px 20px; 
        border-radius: 14px; 
        font-size: 14px; 
        font-weight: 500;
        color: #64748b; 
        transition: all 0.2s; 
        text-decoration: none; 
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .filter-btn:hover { 
        border-color: #6366f1;
        color: #6366f1;
    }
    .filter-active { 
        background: #6366f1; 
        color: #fff !important; 
        border-color: #6366f1; 
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
    }

    /* Soft, readable Status Badges */
    .status-pill { 
        padding: 6px 12px; 
        border-radius: 10px; 
        font-weight: 700; 
        font-size: 12px; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex; 
        align-items: center;
        gap: 6px;
    }
    .status-completed, .status-done { background: #ecfdf5; color: #059669; }
    .status-no-show { background: #fff7ed; color: #ea580c; }
    .status-cancelled, .status-declined { background: #fef2f2; color: #dc2626; }
    .status-rescheduled, .status-approved, .status-confirmed { background: #eff6ff; color: #2563eb; }
    .status-pending { background: #fefce8; color: #a16207; }

    /* Modern Table Design */
    .appointment-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .dark .appointment-card {
        background: #1e293b;
        border-color: #334155;
    }

    .table thead th {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        font-weight: 700;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px;
    }
    .dark .table thead th { background: #0f172a; border-color: #334155; }

    .service-badge {
        background: #f1f5f9;
        color: #475569;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Action Buttons */
    .action-btn {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: all 0.2s;
        border: none;
    }
    .btn-reminder { background: #eef2ff; color: #4f46e5; }
    .btn-reminder:hover { background: #4f46e5; color: white; }
    .btn-edit { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0 !important; }
    .btn-edit:hover { background: #e2e8f0; }

    /* For non-techy readability */
    .client-name { font-weight: 700; color: #1e293b; font-size: 15px; }
    .dark .client-name { color: #f1f5f9; }
    .contact-info { font-size: 13px; color: #64748b; }
</style>

<div class="py-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Upcoming Appointments</h1>
            <p class="text-slate-500 text-sm">Review and manage your clinic schedule</p>
        </div>
        
        <div class="relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" placeholder="Find a patient..." class="pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none w-full md:w-64">
        </div>
    </div>

    <div class="filters-wrapper">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">
            <i class="fas fa-calendar-day mr-2"></i> Today
        </a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=next_week" class="filter-btn {{ request('range') == 'next_week' ? 'filter-active' : '' }}">Next Week</a>
        <a href="?range=this_month" class="filter-btn {{ request('range') == 'this_month' ? 'filter-active' : '' }}">This Month</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
    </div>

    <div class="appointment-card overflow-hidden">
        <div class="table-responsive">
            <table class="table mb-0 w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-6">Client Details</th>
                        <th class="px-6">Services</th>
                        <th class="px-6">Appointment Date</th>
                        <th class="px-6">Status</th>
                        <th class="px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($appointments as $app)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="client-name">{{ $app->client_name ?? $app->user_name }}</div>
                            <div class="contact-info">
                                <i class="far fa-envelope mr-1 text-slate-300"></i> {{ $app->email ?? $app->user_email }} <br>
                                <i class="fas fa-phone-alt mr-1 text-slate-300"></i> {{ $app->phone_number ?? $app->user_phone }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php $services = json_decode($app->services, true) ?? []; @endphp
                            <div class="flex flex-wrap gap-1">
                                @forelse($services as $service)
                                    <span class="service-badge">{{ $service }}</span>
                                @empty
                                    <span class="text-slate-400 text-xs italic">No services listed</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-700 dark:text-slate-200">
                                {{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}
                            </div>
                            <div class="text-xs text-indigo-600 font-semibold uppercase tracking-wider">
                                <i class="far fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="status-pill
                                @if($app->status == 'completed' || $app->status == 'done') status-completed
                                @elseif(str_contains($app->status, 'no-show') || $app->status == 'did not attend') status-no-show
                                @elseif($app->status == 'cancelled' || $app->status == 'declined') status-declined
                                @elseif(in_array($app->status, ['approved', 'confirmed', 'rescheduled'])) status-approved
                                @else status-pending
                                @endif">
                                <i class="fas fa-circle text-[6px]"></i>
                                {{ ucfirst(str_replace(['-', '_', 'did not attend'], ' ', $app->status)) }}
                            </span>
                            @if($app->admin_comment)
                                <div class="mt-1 text-[11px] text-slate-400 max-w-[150px] truncate" title="{{ $app->admin_comment }}">
                                    Note: {{ $app->admin_comment }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <button class="action-btn btn-reminder" onclick="sendReminder({{ $app->id }})" title="Send SMS Reminder">
                                    <i class="fas fa-bell"></i>
                                </button>
                                <button class="action-btn btn-edit" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" title="Change Status">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST" class="w-full">
                                @csrf
                                @method('PUT')
                                <div class="modal-content border-0 rounded-[24px] shadow-2xl">
                                    <div class="modal-header border-0 p-6 pb-0">
                                        <h5 class="font-bold text-xl">Update Progress</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-6">
                                        <div class="mb-4">
                                            <label class="block text-sm font-bold text-slate-700 mb-2">Current Status</label>
                                            <select name="status" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none" required onchange="toggleCommentField(this, {{ $app->id }})">
                                                <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                                <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done / Completed</option>
                                                <option value="did not attend" {{ $app->status == 'did not attend' ? 'selected' : '' }}>Did Not Attend</option>
                                                <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </div>

                                        <div id="commentField{{ $app->id }}" style="display: {{ $app->status == 'declined' ? 'block' : 'none' }};">
                                            <label class="block text-sm font-bold text-slate-700 mb-2">Message to Client</label>
                                            <textarea name="admin_comment" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500" rows="3" placeholder="Tell the client why this was declined...">{{ $app->admin_comment }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-6 pt-0">
                                        <button type="button" class="px-6 py-3 font-bold text-slate-500" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <i class="fas fa-calendar-times text-4xl mb-3 opacity-20"></i>
                            <p>No appointments found for this period.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Refined Reminder JS
function sendReminder(appointmentId) {
    if (confirm('Send a friendly reminder to this client?')) {
        const btn = event.currentTarget;
        const originalIcon = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(`{{ url('admin/appointments') }}/${appointmentId}/reminder`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-check"></i>';
                btn.classList.replace('btn-reminder', 'bg-green-500');
                btn.style.color = 'white';
            } else {
                alert('Oops! ' + data.error);
                btn.innerHTML = originalIcon;
                btn.disabled = false;
            }
        })
        .catch(error => {
            btn.innerHTML = originalIcon;
            btn.disabled = false;
        });
    }
}

function toggleCommentField(select, id) {
    const field = document.getElementById(`commentField${id}`);
    field.style.display = (select.value === 'declined') ? 'block' : 'none';
}
</script>
@endsection