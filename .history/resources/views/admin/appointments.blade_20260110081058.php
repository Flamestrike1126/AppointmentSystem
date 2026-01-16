@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
/* NO HORIZONTAL SCROLL - FULLY VISIBLE + CENTER ALIGNED */
.filters-wrapper { 
    display: flex; gap: 6px; margin-bottom: 20px; flex-wrap: wrap; 
    justify-content: center;
}
.filter-btn { 
    background: #f9fafb; border: 1px solid #d1d5db; padding: 6px 12px; 
    border-radius: 9999px; font-size: 12px; color: #374151; transition: all 0.2s; 
    text-decoration: none; white-space: nowrap; flex-shrink: 0;
}
.filter-btn:hover { background: #e5e7eb; }
.filter-active { background: #3b82f6 !important; color: #fff !important; border-color: #3b82f6 !important; }

.status-pill { 
    padding: 4px 8px; border-radius: 9999px; font-weight: 600; font-size: 11px; display: inline-block; 
    white-space: nowrap; margin: 0 auto; display: block; text-align: center;
}
.status-completed { background: #d1fae5; color: #065f46; }
.status-no-show { background: #fef3c7; color: #78350f; }
.status-cancelled { background: #fee2e2; color: #991b1b; }
.status-rescheduled { background: #dbeafe; color: #1e40af; }
.status-pending { background: #fef3c7; color: #92400e; }
.status-approved { background: #dbeafe; color: #1e40af; }
.status-confirmed { background: #dbeafe; color: #1e40af; }
.status-done { background: #d1fae5; color: #065f46; }
.status-did-not-attend { background: #fef3c7; color: #78350f; }
.status-declined { background: #fee2e2; color: #991b1b; }

.service-badge {
    background: #dbeafe !important; color: #1e40af !important; padding: 2px 6px !important;
    border-radius: 12px !important; font-size: 10px !important; font-weight: 500 !important;
    white-space: nowrap; display: inline-block; margin-right: 2px !important;
}

.icon-btn {
    width: 28px !important; height: 28px !important; padding: 0 !important; border-radius: 6px !important;
    display: flex !important; align-items: center !important; justify-content: center !important;
    font-size: 14px !important; line-height: 1 !important; border: none !important; flex-shrink: 0;
}
.icon-btn-primary { background: #0d6efd !important; color: white !important; }
.icon-btn-primary:hover { background: #0b5ed7 !important; }
.icon-btn-outline { background: transparent !important; border: 1px solid #0d6efd !important; color: #0d6efd !important; }
.icon-btn-outline:hover { background: #0d6efd !important; color: white !important; }

/* PERFECTLY ALIGNED CENTER TABLE */
.table-container {
    overflow: visible !important; width: 100%; 
}
.table-container table {
    width: 100% !important; table-layout: fixed; border-collapse: collapse;
}
.table-container th, .table-container td {
    padding: 10px 4px !important; font-size: 13px; 
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    text-align: center !important; vertical-align: middle !important;
}
.table-container th:nth-child(1), .table-container td:nth-child(1) { width: 12%; } /* Client */
.table-container th:nth-child(2), .table-container td:nth-child(2) { width: 18%; } /* Email */
.table-container th:nth-child(3), .table-container td:nth-child(3) { width: 12%; } /* Phone */
.table-container th:nth-child(4), .table-container td:nth-child(4) { width: 18%; } /* Services */
.table-container th:nth-child(5), .table-container td:nth-child(5) { width: 10%; } /* Date */
.table-container th:nth-child(6), .table-container td:nth-child(6) { width: 10%; } /* Time */
.table-container th:nth-child(7), .table-container td:nth-child(7) { width: 12%; } /* Status */
.table-container th:nth-child(8), .table-container td:nth-child(8) { width: 8%; } /* Actions */

/* SERVICE BADGES CENTER */
.services-cell { display: flex !important; justify-content: center !important; align-items: center !important; flex-wrap: wrap; gap: 2px !important; }
</style>

<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col items-center">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-6">Upcoming Appointments</h1>
        
        <!-- CENTERED FILTERS -->
        <div class="filters-wrapper">
            <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
            <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
            <a href="?range=next_week" class="filter-btn {{ request('range') == 'next_week' ? 'filter-active' : '' }}">Next Week</a>
            <a href="?range=this_month" class="filter-btn {{ request('range') == 'this_month' ? 'filter-active' : '' }}">This Month</a>
            <a href="?range=next_month" class="filter-btn {{ request('range') == 'next_month' ? 'filter-active' : '' }}">Next Month</a>
            <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All</a>
        </div>
    </div>

    <!-- PERFECTLY CENTERED TABLE -->
    <div class="table-container bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-visible mx-auto max-w-full">
        <table class="w-full">
            <thead class="bg-slate-50 dark:bg-slate-700/50 border-b-2 border-slate-200 dark:border-slate-600">
                <tr>
                    <th>Client</th><th>Email</th><th>Phone</th><th>Services</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($appointments as $app)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-all duration-200">
                    <td class="font-semibold text-slate-900 dark:text-white" title="{{ $app->client_name ?? $app->user_name }}">
                        {{ Str::limit($app->client_name ?? $app->user_name, 10) }}
                    </td>
                    <td class="text-slate-600 dark:text-slate-300" title="{{ $app->email ?? $app->user_email }}">
                        {{ Str::limit($app->email ?? $app->user_email, 16) }}
                    </td>
                    <td class="text-slate-600 dark:text-slate-300" title="{{ $app->phone_number ?? $app->user_phone }}">
                        {{ Str::limit($app->phone_number ?? $app->user_phone, 10) }}
                    </td>
                    <td class="services-cell">
                        @php $services = json_decode($app->services, true) ?? []; @endphp
                        @forelse(array_slice($services, 0, 2) as $service)
                            <span class="service-badge">{{ Str::limit($service, 6) }}</span>
                        @empty
                            <span class="text-slate-400 text-xs px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-700">None</span>
                        @endforelse
                        @if(count($services) > 2)
                            <span class="text-xs text-slate-400 font-bold">+{{ count($services)-2 }}</span>
                        @endif
                    </td>
                    <td class="font-bold text-slate-900 dark:text-white">
                        {{ \Carbon\Carbon::parse($app->date)->format('M d') }}
                    </td>
                    <td class="font-bold text-slate-900 dark:text-white">
                        {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                    </td>
                    <td>
                        <span class="status-pill
                            @if($app->status == 'completed' || $app->status == 'done') status-completed
                            @elseif(str_contains($app->status, 'no-show') || $app->status == 'did not attend') status-no-show
                            @elseif($app->status == 'cancelled') status-cancelled
                            @elseif($app->status == 'rescheduled') status-rescheduled
                            @elseif($app->status == 'declined') status-declined
                            @elseif(in_array($app->status, ['approved', 'confirmed'])) status-approved
                            @else status-pending @endif">
                            {{ Str::limit(str_replace(['-', '_', 'did not attend'], ' ', $app->status), 6) }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center justify-center gap-1">
                            <button class="icon-btn icon-btn-primary" onclick="sendReminder({{ $app->id }})" title="Send Reminder">
                                🔔
                            </button>
                            <button class="icon-btn icon-btn-outline" onclick="openStatusModal({{ $app->id }})" title="Update Status">
                                ✏️
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-16 text-slate-500 dark:text-slate-400">
                        <i class="fas fa-calendar-times text-4xl mb-4 opacity-50 block mx-auto"></i>
                        <div class="space-y-1">
                            <p class="text-lg font-semibold">No upcoming appointments</p>
                            <p class="text-sm">Check back later for new bookings</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function sendReminder(id) {
    if(confirm('Send reminder SMS?')) {
        fetch(`/admin/appointments/${id}/reminder`, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')}
        }).then(r=>r.json()).then(d=>alert(d.success?'✅ Sent!':'❌ '+d.error));
    }
}

function openStatusModal(id) {
    const modal = document.createElement('div');
    modal.id = 'statusModal';
    modal.className = 'fixed inset-0 z-[9999] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4';
    modal.innerHTML = `
        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-2xl w-full max-w-sm mx-4 max-h-[85vh] overflow-y-auto border border-slate-200 dark:border-slate-700">
            <form action="/admin/appointments/${id}/status" method="POST" class="p-6">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                <input type="hidden" name="_method" value="PUT">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Update Status</h3>
                    <button type="button" onclick="document.getElementById('statusModal')?.remove()" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Status</label>
                        <select name="status" class="w-full p-3 border border-slate-300 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-800 focus:ring-2 focus:ring-blue-500" required>
                            <option value="">Select...</option>
                            <option value="approved">✅ Approved</option>
                            <option value="declined">❌ Declined</option>
                            <option value="done">✓ Done</option>
                            <option value="did not attend">⏰ Did Not Attend</option>
                            <option value="cancelled">✖ Cancelled</option>
                        </select>
                    </div>
                    <div id="commentField" style="display:none;">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Reason</label>
                        <textarea name="admin_comment" class="w-full p-3 border border-slate-300 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-800 resize-vertical" rows="3" maxlength="255"></textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                    <button type="button" onclick="document.getElementById('statusModal')?.remove()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 rounded-xl font-semibold dark:bg-slate-700 dark:hover:bg-slate-600">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-semibold shadow-sm">Update</button>
                </div>
            </form>
        </div>
    `;
    document.body.appendChild(modal);
    
    modal.querySelector('select').onchange = function() {
        document.getElementById('commentField').style.display = this.value === 'declined' ? 'block' : 'none';
    };
    modal.onclick = (e) => e.target === modal && modal.remove();
}
</script>
@endsection
