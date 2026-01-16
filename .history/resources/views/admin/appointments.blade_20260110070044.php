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
        padding-bottom: 8px;
    }
    .filter-btn { 
        background: white; 
        border: 1px solid #e2e8f0; 
        padding: 10px 20px; 
        border-radius: 14px; 
        font-size: 14px; 
        font-weight: 600;
        color: #64748b; 
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); 
        text-decoration: none; 
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .filter-btn:hover { 
        border-color: #6366f1;
        color: #6366f1;
        transform: translateY(-1px);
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
        font-size: 11px; 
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
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
    }

    .table thead th {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        font-weight: 700;
        color: #94a3b8;
        border-bottom: 1px solid #f1f5f9;
        padding: 18px 24px;
    }

    .service-badge {
        background: #f1f5f9;
        color: #475569;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
    }

    /* Action Buttons */
    .btn-reminder { 
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eef2ff; 
        color: #4f46e5; 
        transition: all 0.2s;
        border: none;
    }
    .btn-reminder:hover:not(:disabled) { 
        background: #4f46e5; 
        color: white; 
        transform: scale(1.05);
    }
    .btn-reminder:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Typography for non-techies */
    .client-name { font-weight: 700; color: #1e293b; font-size: 15px; margin-bottom: 2px; }
    .contact-info { font-size: 13px; color: #64748b; line-height: 1.4; }
</style>

<div class="py-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Clinic Schedule</h1>
            <p class="text-slate-500 font-medium">Manage and remind your upcoming visitors.</p>
        </div>
        
        <div class="relative group">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
            <input type="text" placeholder="Search by name..." class="pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none w-full md:w-72 transition-all shadow-sm">
        </div>
    </div>

    <div class="filters-wrapper">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">
            <i class="far fa-calendar-check mr-2"></i> Today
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
                        <th class="px-6">Patient Info</th>
                        <th class="px-6">Requested Services</th>
                        <th class="px-6">Appointment Slot</th>
                        <th class="px-6">Status</th>
                        <th class="px-6 text-center">Remind</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($appointments as $app)
                    <tr class="hover:bg-slate-50/80 transition-all">
                        <td class="px-6 py-5">
                            <div class="client-name">{{ $app->client_name ?? $app->user_name }}</div>
                            <div class="contact-info">
                                <span class="block"><i class="far fa-envelope mr-2 text-slate-300"></i>{{ $app->email ?? $app->user_email }}</span>
                                <span class="block mt-0.5"><i class="fas fa-phone-alt mr-2 text-slate-300"></i>{{ $app->phone_number ?? $app->user_phone }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            @php $services = json_decode($app->services, true) ?? []; @endphp
                            <div class="flex flex-wrap gap-1.5">
                                @forelse($services as $service)
                                    <span class="service-badge">{{ $service }}</span>
                                @empty
                                    <span class="text-slate-400 text-xs italic">Consultation</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="font-bold text-slate-800">
                                {{ \Carbon\Carbon::parse($app->date)->format('D, M d, Y') }}
                            </div>
                            <div class="text-[13px] text-indigo-600 font-bold mt-1 flex items-center">
                                <i class="far fa-clock mr-1.5"></i> {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                            </div>
                        </td>
                        <td class="px-6 py-5">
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
                                <div class="mt-2 text-[11px] text-slate-400 italic">
                                    "{{ Str::limit($app->admin_comment, 40) }}"
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-5 text-center">
                            <button class="btn-reminder" onclick="sendReminder({{ $app->id }}, this)" title="Send Notification Reminder">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="far fa-calendar-times text-2xl text-slate-400"></i>
                                </div>
                                <h3 class="text-slate-900 font-bold">No appointments found</h3>
                                <p class="text-slate-500 text-sm">There is nothing scheduled for this time range.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function sendReminder(appointmentId, button) {
    if (confirm('Send an automated reminder to this client?')) {
        const icon = button.querySelector('i');
        button.disabled = true;
        
        // Visual feedback for non-techy user
        const originalContent = icon.className;
        icon.className = 'fas fa-spinner fa-spin';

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
                icon.className = 'fas fa-check';
                button.style.background = '#d1fae5';
                button.style.color = '#059669';
                setTimeout(() => {
                    icon.className = originalContent;
                    button.style.background = '';
                    button.style.color = '';
                    button.disabled = false;
                }, 3000);
            } else {
                alert('Oops! ' + (data.error || 'Check connection'));
                icon.className = originalContent;
                button.disabled = false;
            }
        })
        .catch(error => {
            icon.className = originalContent;
            button.disabled = false;
            alert('Communication Error');
        });
    }
}
</script>
@endsection