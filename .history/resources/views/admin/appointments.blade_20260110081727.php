@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
/* PROFESSIONAL BLACK TEXT + EXPANDABLE CELLS */
.filters-wrapper { 
    display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; 
    justify-content: center;
}
.filter-btn { 
    background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 16px; 
    border-radius: 12px; font-size: 13px; font-weight: 500; color: #1e293b !important; 
    transition: all 0.2s ease; text-decoration: none; white-space: nowrap;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.filter-btn:hover { 
    background: #e2e8f0; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.filter-active { 
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important; 
    color: white !important; border-color: transparent !important; 
    box-shadow: 0 4px 12px rgba(59,130,246,0.4);
}

.status-pill { 
    padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 12px; 
    display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.status-completed { background: linear-gradient(135deg, #10b981, #059669); color: white; }
.status-no-show { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
.status-cancelled { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
.status-rescheduled { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; }
.status-pending { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
.status-approved { background: linear-gradient(135deg, #10b981, #059669); color: white; }
.status-confirmed { background: linear-gradient(135deg, #10b981, #059669); color: white; }
.status-done { background: linear-gradient(135deg, #10b981, #059669); color: white; }
.status-did-not-attend { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
.status-declined { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }

.service-badge {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe) !important; 
    color: #1e40af !important; padding: 4px 8px !important; border-radius: 12px !important;
    font-size: 11px !important; font-weight: 500 !important; box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.icon-btn {
    width: 36px !important; height: 36px !important; padding: 0 !important; border-radius: 10px !important;
    display: flex !important; align-items: center !important; justify-content: center !important;
    font-size: 16px !important; line-height: 1 !important; border: none !important; 
    transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
.icon-btn:hover { transform: translateY(-2px) scale(1.05) !important; box-shadow: 0 6px 20px rgba(0,0,0,0.25) !important; }
.icon-btn-primary { background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; color: white !important; }
.icon-btn-outline { 
    background: transparent !important; border: 2px solid #3b82f6 !important; color: #3b82f6 !important; 
}
.icon-btn-outline:hover { background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; color: white !important; }

/* EXPANDABLE TABLE CELLS */
.table-container {
    background: linear-gradient(145deg, #ffffff, #f8fafc);
    border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
}
.table-container table {
    width: 100% !important; table-layout: fixed; border-collapse: separate; border-spacing: 0;
}
.table-container th, .table-container td {
    padding: 16px 12px !important; font-size: 14px; text-align: center !important; 
    vertical-align: middle !important; border-bottom: 1px solid #f1f5f9; color: #1e293b !important;
    position: relative;
}
.table-container th {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0); font-weight: 700; 
    font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #475569 !important;
    position: sticky; top: 0; z-index: 10;
}

/* EXPANDABLE TEXT CELLS */
.expandable-cell {
    max-width: 0; overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
    cursor: pointer; transition: all 0.3s ease; position: relative;
}
.expandable-cell:hover, .expandable-cell.expanded {
    max-width: 300px !important; white-space: normal !important; overflow: visible !important;
    background: rgba(59,130,246,0.1); border-radius: 8px; padding: 4px 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 20;
}
.expandable-cell::after {
    content: '↗'; font-size: 10px; position: absolute; right: -12px; top: 50%;
    transform: translateY(-50%); opacity: 0; transition: all 0.3s ease;
}
.expandable-cell:hover::after, .expandable-cell.expanded::after {
    opacity: 1; right: 4px;
}

/* COLUMN WIDTHS */
.table-container td:nth-child(1) { width: 13%; } /* Client */
.table-container td:nth-child(2) { width: 17%; } /* Email */
.table-container td:nth-child(3) { width: 11%; } /* Phone */
.table-container td:nth-child(4) { width: 17%; } /* Services */
.table-container td:nth-child(5) { width: 10%; } /* Date */
.table-container td:nth-child(6) { width: 10%; } /* Time */
.table-container td:nth-child(7) { width: 12%; } /* Status */
.table-container td:nth-child(8) { width: 10%; } /* Actions */

.table-container tbody tr {
    transition: all 0.3s ease;
}
.table-container tbody tr:hover {
    background: linear-gradient(135deg, #eff6ff, #dbeafe) !important;
    transform: translateY(-2px); box-shadow: 0 10px 25px rgba(59,130,246,0.15);
}
</style>

<div class="p-8 lg:p-12 max-w-7xl mx-auto">
    <!-- PROFESSIONAL HEADER -->
    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-500 to-indigo-600 px-8 py-4 rounded-2xl shadow-xl mb-6">
            <i class="fas fa-calendar-check text-2xl text-white"></i>
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight">Appointments Dashboard</h1>
                <p class="text-blue-100 font-medium">Manage your clinic schedule efficiently</p>
            </div>
        </div>
        
        <!-- ELEGANT FILTERS -->
        <div class="filters-wrapper">
            <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">
                <i class="fas fa-sun mr-1"></i> Today
            </a>
            <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">
                <i class="fas fa-calendar-week mr-1"></i> This Week
            </a>
            <a href="?range=next_week" class="filter-btn {{ request('range') == 'next_week' ? 'filter-active' : '' }}">
                <i class="fas fa-forward mr-1"></i> Next Week
            </a>
            <a href="?range=this_month" class="filter-btn {{ request('range') == 'this_month' ? 'filter-active' : '' }}">
                <i class="fas fa-calendar-month mr-1"></i> This Month
            </a>
            <a href="?range=next_month" class="filter-btn {{ request('range') == 'next_month' ? 'filter-active' : '' }}">
                <i class="fas fa-calendar-alt mr-1"></i> Next Month
            </a>
            <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">
                <i class="fas fa-calendar mr-1"></i> All
            </a>
        </div>
    </div>

    <!-- EXPANDABLE PROFESSIONAL TABLE -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th><i class="fas fa-user mr-2"></i>Client</th>
                    <th><i class="fas fa-envelope mr-2"></i>Email</th>
                    <th><i class="fas fa-phone mr-2"></i>Phone</th>
                    <th><i class="fas fa-list mr-2"></i>Services</th>
                    <th><i class="fas fa-calendar-day mr-2"></i>Date</th>
                    <th><i class="fas fa-clock mr-2"></i>Time</th>
                    <th><i class="fas fa-circle-notch mr-2"></i>Status</th>
                    <th><i class="fas fa-cogs mr-2"></i>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $app)
                <tr>
                    <td class="expandable-cell" title="Click to expand">
                        {{ $app->client_name ?? $app->user_name }}
                    </td>
                    <td class="expandable-cell" title="Click to expand">
                        {{ $app->email ?? $app->user_email }}
                    </td>
                    <td class="expandable-cell" title="Click to expand">
                        {{ $app->phone_number ?? $app->user_phone }}
                    </td>
                    <td>
                        @php $services = json_decode($app->services, true) ?? []; @endphp
                        <div class="flex flex-wrap gap-1 justify-center">
                            @forelse(array_slice($services, 0, 2) as $service)
                                <span class="service-badge">{{ Str::limit($service, 8) }}</span>
                            @empty
                                <span class="text-slate-500 text-xs px-3 py-1 rounded-full bg-slate-100">No Services</span>
                            @endforelse
                            @if(count($services) > 2)
                                <span class="text-slate-600 text-xs font-bold">+{{ count($services)-2 }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="font-bold">
                        {{ \Carbon\Carbon::parse($app->date)->format('M j') }}
                    </td>
                    <td class="font-bold">
                        {{ \Carbon\Carbon::parse($app->Time)->format('g:i A') }}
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
                            {{ Str::words(str_replace(['-', '_', 'did not attend'], ' ', $app->status), 2) }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <button class="icon-btn icon-btn-primary" onclick="sendReminder({{ $app->id }})" title="Send Reminder">
                                <i class="fas fa-bell"></i>
                            </button>
                            <button class="icon-btn icon-btn-outline" onclick="openStatusModal({{ $app->id }})" title="Update Status">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-20 text-center">
                        <div class="space-y-4">
                            <div class="w-24 h-24 bg-gradient-to-r from-slate-100 to-slate-200 rounded-3xl flex items-center justify-center mx-auto shadow-lg">
                                <i class="fas fa-calendar-times text-3xl text-slate-500"></i>
                            </div>
                            <div class="space-y-2">
                                <h3 class="text-xl font-bold text-slate-900">No Appointments Yet</h3>
                                <p class="text-slate-500 max-w-md mx-auto">Your schedule is looking clear. Check back later for new bookings.</p>
                            </div>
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
    if(confirm('Send reminder SMS to client?')) {
        fetch(`/admin/appointments/${id}/reminder`, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')}
        }).then(r=>r.json()).then(d=>alert(d.success?'✅ Reminder sent!':'❌ '+ (d.error || 'Failed')));
    }
}

// HOVER EXPANDABLE CELLS
document.addEventListener('DOMContentLoaded', function() {
    const cells = document.querySelectorAll('.expandable-cell');
    cells.forEach(cell => {
        cell.addEventListener('mouseenter', function() {
            this.classList.add('expanded');
        });
        cell.addEventListener('mouseleave', function() {
            this.classList.remove('expanded');
        });
    });
});

function openStatusModal(id) {
    const modal = document.createElement('div');
    modal.id = 'statusModal';
    modal.className = 'fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 backdrop-blur-md p-4';
    modal.innerHTML = `
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-hidden border border-slate-200">
            <div class="p-8">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-edit text-xl text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-slate-900">Update Status</h3>
                            <p class="text-slate-600">Appointment #${id}</p>
                        </div>
                    </div>
                    <button onclick="document.getElementById('statusModal')?.remove()" class="p-3 hover:bg-slate-100 rounded-2xl transition-all shadow-sm">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form action="/admin/appointments/${id}/status" method="POST" class="space-y-6">
                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                    <input type="hidden" name="_method" value="PUT">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Status</label>
                        <select name="status" class="w-full p-4 border-2 border-slate-200 rounded-2xl bg-white text-slate-900 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 font-semibold text-lg transition-all shadow-sm" required>
                            <option value="">Select status...</option>
                            <option value="approved">✅ Approved</option>
                            <option value="declined">❌ Declined</option>
                            <option value="done">✓ Done / Completed</option>
                            <option value="did not attend">⏰ Did Not Attend</option>
                            <option value="cancelled">✖ Cancelled</option>
                        </select>
                    </div>
                    <div id="commentField" style="display:none;">
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Reason (Optional)</label>
                        <textarea name="admin_comment" class="w-full p-4 border-2 border-slate-200 rounded-2xl bg-white text-slate-900 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 resize-vertical font-medium" rows="4" maxlength="255" placeholder="Enter reason (shown to client)..."></textarea>
                        <p class="text-xs text-slate-500 mt-2">Maximum 255 characters</p>
                    </div>
                    <div class="flex gap-4 pt-6 border-t border-slate-200">
                        <button type="button" onclick="document.getElementById('statusModal')?.remove()" class="flex-1 py-4 px-6 bg-slate-100 hover:bg-slate-200 text-slate-900 rounded-2xl font-bold text-lg transition-all shadow-lg">Cancel</button>
                        <button type="submit" class="flex-1 py-4 px-6 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-2xl font-bold text-lg transition-all shadow-xl hover:shadow-2xl">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    
    const select = modal.querySelector('select');
    select.onchange = () => {
        document.getElementById('commentField').style.display = select.value === 'declined' ? 'block' : 'none';
    };
    
    modal.onclick = (e) => e.target === modal && modal.remove();
    document.addEventListener('keydown', (e) => e.key === 'Escape' && modal.remove());
}
</script>
@endsection
