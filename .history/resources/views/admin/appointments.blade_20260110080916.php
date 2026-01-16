@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
.filters-wrapper { 
    display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; 
}
.filter-btn { 
    background: #f9fafb; border: 1px solid #d1d5db; padding: 8px 16px; 
    border-radius: 9999px; font-size: 13px; color: #374151; transition: all 0.2s; 
    text-decoration: none; white-space: nowrap;
}
.filter-btn:hover { background: #e5e7eb; }
.filter-active { 
    background: #3b82f6 !important; color: #fff !important; border-color: #3b82f6 !important; 
}

.status-pill { 
    padding: 5px 10px; border-radius: 9999px; font-weight: 600; font-size: 13px; display: inline-block; 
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
    background: #dbeafe !important; color: #1e40af !important; padding: 4px 10px !important;
    border-radius: 16px !important; font-size: 12px !important; font-weight: 500 !important;
    white-space: nowrap; display: inline-block; margin-right: 4px !important; margin-bottom: 2px !important;
}

.icon-btn {
    width: 32px !important; height: 32px !important; padding: 0 !important; border-radius: 6px !important;
    display: flex !important; align-items: center !important; justify-content: center !important;
    font-size: 16px !important; line-height: 1 !important; border: none !important;
}
.icon-btn-primary { background: #0d6efd !important; color: white !important; }
.icon-btn-primary:hover { background: #0b5ed7 !important; }
.icon-btn-outline { background: transparent !important; border: 1px solid #0d6efd !important; color: #0d6efd !important; }
.icon-btn-outline:hover { background: #0d6efd !important; color: white !important; }
</style>

<div class="max-w-7xl mx-auto p-6 lg:p-10">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-6">Upcoming Appointments</h1>
        
        <!-- FIXED FILTERS -->
        <div class="filters-wrapper">
            <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
            <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
            <a href="?range=next_week" class="filter-btn {{ request('range') == 'next_week' ? 'filter-active' : '' }}">Next Week</a>
            <a href="?range=this_month" class="filter-btn {{ request('range') == 'this_month' ? 'filter-active' : '' }}">This Month</a>
            <a href="?range=next_month" class="filter-btn {{ request('range') == 'next_month' ? 'filter-active' : '' }}">Next Month</a>
            <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
        </div>
    </div>

    <!-- PERFECT MODERN TABLE DESIGN -->
    <div class="bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-2xl border border-slate-200/50 dark:border-slate-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-auto divide-y divide-slate-200 dark:divide-slate-700">
                <thead class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-800/50 dark:to-slate-900/50 sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Phone</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Services</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Time</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/50 dark:divide-slate-700/50">
                    @forelse($appointments as $app)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-all duration-200 group">
                        <td class="px-6 py-5 font-medium text-slate-900 dark:text-white whitespace-nowrap">
                            {{ $app->client_name ?? $app->user_name }}
                        </td>
                        <td class="px-6 py-5 text-sm text-slate-600 dark:text-slate-300 max-w-[200px] truncate">
                            {{ $app->email ?? $app->user_email }}
                        </td>
                        <td class="px-6 py-5 text-sm text-slate-600 dark:text-slate-300 whitespace-nowrap">
                            {{ $app->phone_number ?? $app->user_phone }}
                        </td>
                        <td class="px-6 py-5">
                            @php $services = json_decode($app->services, true) ?? []; @endphp
                            <div class="flex flex-wrap gap-1">
                                @forelse($services as $service)
                                    <span class="service-badge">{{ $service }}</span>
                                @empty
                                    <span class="text-slate-400 dark:text-slate-500 text-xs px-2 py-1">No services</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-5 text-sm font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-5 text-sm font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-2">
                                <span class="status-pill
                                    @if($app->status == 'completed' || $app->status == 'done') status-completed
                                    @elseif(str_contains($app->status, 'no-show') || $app->status == 'did not attend') status-no-show
                                    @elseif($app->status == 'cancelled') status-cancelled
                                    @elseif($app->status == 'rescheduled') status-rescheduled
                                    @elseif($app->status == 'declined') status-declined
                                    @elseif(in_array($app->status, ['approved', 'confirmed'])) status-approved
                                    @else status-pending @endif">
                                    {{ ucfirst(str_replace(['-', '_', 'did not attend'], ' ', $app->status)) }}
                                </span>
                                @if($app->admin_comment)
                                    <div class="ml-2 text-xs text-slate-500 dark:text-slate-400 bg-slate-100/50 dark:bg-slate-700/50 px-2 py-1 rounded-full max-w-[150px] truncate">
                                        {{ $app->admin_comment }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button class="icon-btn icon-btn-primary group-hover:scale-110 transition-transform" onclick="sendReminder({{ $app->id }})" title="Send Reminder">
                                    🔔
                                </button>
                                <button class="icon-btn icon-btn-outline group-hover:scale-110 transition-transform" onclick="openStatusModal({{ $app->id }})" title="Update Status">
                                    ✏️
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-20 text-center">
                            <div class="text-slate-400 dark:text-slate-500">
                                <i class="fas fa-calendar-times text-6xl mb-4 opacity-50 block mx-auto"></i>
                                <p class="text-xl font-semibold mb-2">No upcoming appointments</p>
                                <p class="text-sm">Check back later for new bookings.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- GLOBAL STATUS MODAL SYSTEM --}}
<script>
function sendReminder(id) {
    if(confirm('Send reminder SMS to client?')) {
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
        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto border border-slate-200 dark:border-slate-700">
            <form action="/admin/appointments/${id}/status" method="POST" class="p-8">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                <input type="hidden" name="_method" value="PUT">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Update Status</h3>
                    <button type="button" onclick="document.getElementById('statusModal')?.remove()" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-2xl transition-all">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="space-y-6 mb-8">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-200 mb-3">Status</label>
                        <select name="status" class="status-select w-full p-4 border-2 border-slate-200 dark:border-slate-600 rounded-2xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-lg font-semibold" required>
                            <option value="">Select Status...</option>
                            <option value="approved">✅ Approved</option>
                            <option value="declined">❌ Declined</option>
                            <option value="done">✓ Done</option>
                            <option value="did not attend">⏰ Did Not Attend</option>
                            <option value="cancelled">✖ Cancelled</option>
                        </select>
                    </div>
                    <div id="commentField" style="display:none;">
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-200 mb-3">Reason (Optional)</label>
                        <textarea name="admin_comment" class="w-full p-4 border-2 border-slate-200 dark:border-slate-600 rounded-2xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 resize-vertical font-medium" rows="4" maxlength="255" placeholder="Reason will be shown to client..."></textarea>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">Max 255 characters</p>
                    </div>
                </div>
                <div class="flex gap-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                    <button type="button" onclick="document.getElementById('statusModal')?.remove()" class="flex-1 py-4 px-6 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-slate-200 rounded-2xl font-bold text-lg transition-all shadow-sm">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 py-4 px-6 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-2xl font-bold text-lg transition-all shadow-lg hover:shadow-xl">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    `;
    document.body.appendChild(modal);
    
    // Event listeners
    modal.querySelector('.status-select').onchange = function() {
        const commentField = document.getElementById('commentField');
        if(this.value === 'declined') {
            commentField.style.display = 'block';
        } else {
            commentField.style.display = 'none';
            commentField.querySelector('textarea').value = '';
        }
    };
    
    // Close handlers
    modal.onclick = (e) => { if(e.target === modal) modal.remove(); };
    document.addEventListener('keydown', (e) => { if(e.key === 'Escape') modal.remove(); });
}
</script>
@endsection
