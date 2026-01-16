@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
/* PROFESSIONAL TABLE & BUTTON STYLES */
.filters-wrapper { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; justify-content: center; }
.filter-btn { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #1e293b !important; transition: all 0.2s ease; text-decoration: none; white-space: nowrap; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
.filter-btn:hover { background: #e2e8f0; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.filter-active { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important; color: white !important; border-color: transparent !important; box-shadow: 0 4px 12px rgba(59,130,246,0.4); }

.status-pill { padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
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

.service-badge { background: linear-gradient(135deg, #dbeafe, #bfdbfe) !important; color: #1e40af !important; padding: 4px 8px !important; border-radius: 12px !important; font-size: 11px !important; font-weight: 500 !important; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }

.icon-btn { width: 36px !important; height: 36px !important; padding: 0 !important; border-radius: 10px !important; display: flex !important; align-items: center !important; justify-content: center !important; font-size: 16px !important; line-height: 1 !important; border: none !important; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
.icon-btn:hover { transform: translateY(-2px) scale(1.05) !important; box-shadow: 0 6px 20px rgba(0,0,0,0.25) !important; }
.icon-btn-primary { background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; color: white !important; }
.icon-btn-outline { background: transparent !important; border: 2px solid #3b82f6 !important; color: #3b82f6 !important; }
.icon-btn-outline:hover { background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; color: white !important; }

.table-container { background: linear-gradient(145deg, #ffffff, #f8fafc); border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
.table-container table { width: 100% !important; table-layout: fixed; border-collapse: separate; border-spacing: 0; }
.table-container th, .table-container td { padding: 16px 12px !important; font-size: 14px; text-align: center !important; vertical-align: middle !important; border-bottom: 1px solid #f1f5f9; color: #1e293b !important; }
.table-container th { background: linear-gradient(135deg, #f8fafc, #e2e8f0); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #475569 !important; position: sticky; top: 0; z-index: 10; }
.table-container tbody tr { transition: all 0.3s ease; border-radius: 12px; margin: 2px 0; }
.table-container tbody tr:hover { background: linear-gradient(135deg, #eff6ff, #dbeafe) !important; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(59,130,246,0.15); }

.dropdown-menu { display: none; }
.dropdown-menu.show { display: block; }
</style>

<div class="p-8 lg:p-12 max-w-7xl mx-auto">
    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-500 to-indigo-600 px-8 py-4 rounded-2xl shadow-xl mb-6">
            <i class="fas fa-calendar-check text-2xl text-white"></i>
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight">Appointments Dashboard</h1>
                <p class="text-blue-100 font-medium">Manage your clinic schedule efficiently</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="filters-wrapper">
            <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
            <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
            <a href="?range=next_week" class="filter-btn {{ request('range') == 'next_week' ? 'filter-active' : '' }}">Next Week</a>
            <a href="?range=this_month" class="filter-btn {{ request('range') == 'this_month' ? 'filter-active' : '' }}">This Month</a>
            <a href="?range=next_month" class="filter-btn {{ request('range') == 'next_month' ? 'filter-active' : '' }}">Next Month</a>
            <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All</a>
        </div>
    </div>

    {{-- Appointments Table --}}
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Services</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $app)
                <tr>
                    <td>{{ Str::limit($app->client_name ?? $app->user_name, 12) }}</td>
                    <td>{{ Str::limit($app->email ?? $app->user_email, 18) }}</td>
                    <td>{{ Str::limit($app->phone_number ?? $app->user_phone, 12) }}</td>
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
                    <td>{{ \Carbon\Carbon::parse($app->date)->format('M j') }}</td>
                    <td>{{ \Carbon\Carbon::parse($app->Time)->format('g:i A') }}</td>
                    <td>
                        <span class="status-pill
                            @if($app->status == 'completed' || $app->status == 'done') status-completed
                            @elseif(str_contains($app->status, 'no-show') || $app->status == 'did not attend') status-no-show
                            @elseif($app->status == 'cancelled') status-cancelled
                            @elseif($app->status == 'rescheduled') status-rescheduled
                            @elseif($app->status == 'declined') status-declined
                            @elseif(in_array($app->status, ['approved', 'confirmed'])) status-approved
                            @else status-pending
                            @endif">
                            {{ Str::words(str_replace(['-', '_', 'did not attend'], ' ', $app->status), 2) }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2 justify-center">
                            {{-- Primary Checkout --}}
                            <button class="icon-btn icon-btn-primary" title="Checkout" onclick="openCheckoutModal({{ $app->id }})">
                                <i class="fas fa-cash-register"></i>
                            </button>

                            {{-- Secondary Dropdown --}}
                            <div class="relative inline-block text-left">
                                <button type="button" class="icon-btn icon-btn-outline" onclick="toggleDropdown({{ $app->id }})">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div id="dropdownMenu{{ $app->id }}" class="dropdown-menu absolute right-0 mt-2 w-44 bg-white border border-slate-200 rounded-2xl shadow-lg z-50">
                                    <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-blue-100 rounded-lg" onclick="sendReminder({{ $app->id }})">
                                        <i class="fas fa-bell mr-2"></i> Send Reminder
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-blue-100 rounded-lg" onclick="openStatusModal({{ $app->id }})">
                                        <i class="fas fa-edit mr-2"></i> Update Status
                                    </a>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="py-20 text-center">No Appointments Yet</td></tr>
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

function toggleDropdown(id) {
    const menu = document.getElementById('dropdownMenu'+id);
    menu.classList.toggle('show');
    document.addEventListener('click', function close(e){
        if(!menu.contains(e.target) && e.target.closest('button') === null) {
            menu.classList.remove('show');
            document.removeEventListener('click', close);
        }
    });
}

function openStatusModal(id) {
    alert('Open status modal for appointment #'+id);
}

function openCheckoutModal(id) {
    alert('Open checkout POS modal for appointment #'+id);
}
</script>
@endsection
