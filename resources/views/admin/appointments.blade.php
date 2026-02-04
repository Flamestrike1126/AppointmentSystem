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

.table-container { 
    background: linear-gradient(145deg, #ffffff, #f8fafc); 
    border: 1px solid #e2e8f0; 
    border-radius: 20px; 
    overflow: visible !important;
    position: relative;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); 
}
.table-container table { width: 100% !important; table-layout: fixed; border-collapse: separate; border-spacing: 0; }
.table-container th, .table-container td { padding: 16px 12px !important; font-size: 14px; text-align: center !important; vertical-align: middle !important; border-bottom: 1px solid #f1f5f9; color: #1e293b !important; }
.table-container th { background: linear-gradient(135deg, #f8fafc, #e2e8f0); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #475569 !important; position: sticky; top: 0; z-index: 10; }
.table-container tbody tr { transition: all 0.3s ease; border-radius: 12px; margin: 2px 0; }
.table-container tbody tr:hover { background: linear-gradient(135deg, #eff6ff, #dbeafe) !important; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(59,130,246,0.15); }

/* OPTIMIZED DROPDOWN - NO LAG */
.dropdown-wrapper { position: relative; z-index: 100; display: inline-block; }
.dropdown-menu { 
    position: absolute; 
    top: 100%; 
    right: 0; 
    z-index: 10000 !important; 
    display: none; 
    min-width: 180px;
    margin-top: 8px;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3);
    padding: 4px 0;
    transform: translateY(-2px);
    opacity: 0;
    transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
    pointer-events: none;
    will-change: transform, opacity;
}
.dropdown-menu.show { 
    display: block !important; 
    transform: translateY(0);
    opacity: 1;
    pointer-events: auto;
}
.dropdown-item {
    display: block;
    padding: 12px 16px;
    color: #374151;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.1s ease;
    white-space: nowrap;
}
.dropdown-item:hover { background: #f3f4f6; }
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
                        {{-- ✅ ADDED ID FOR AJAX UPDATE --}}
                        <span id="status-pill-{{ $app->id }}" class="status-pill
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

                            {{-- OPTIMIZED Dropdown --}}
                            <div class="dropdown-wrapper">
                                <button type="button" class="icon-btn icon-btn-outline" id="dropdown-btn-{{ $app->id }}">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div id="dropdownMenu{{ $app->id }}" class="dropdown-menu">
                                    <a href="#" class="dropdown-item" onclick="handleAction('reminder', {{ $app->id }}); return false;">
                                        <i class="fas fa-bell mr-2"></i> Send Reminder
                                    </a>
                                    <a href="#" class="dropdown-item" onclick="updateStatus({{ $app->id }}); return false;">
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
// PERFORMANCE-OPTIMIZED DROPDOWN - NO LAG
let openDropdownId = null;

// 👇 NEW AJAX STATUS UPDATE FUNCTIONS
function updateStatus(id) {
    closeAllDropdowns();
    
    const statusOptions = [
        { value: 'completed', label: 'Completed', color: 'status-completed' },
        { value: 'cancelled', label: 'Cancelled', color: 'status-cancelled' },
        { value: 'no-show', label: 'No Show', color: 'did not attend' },
        { value: 'rescheduled', label: 'Rescheduled', color: 'status-rescheduled' },
        { value: 'declined', label: 'Declined', color: 'status-decli    ned' }
    ];
    
    let statusHtml = `
        <div class="status-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; display: flex; align-items: center; justify-content: center;">
            <div style="background: white; padding: 24px; border-radius: 12px; min-width: 320px; max-width: 400px; box-shadow: 0 20px 25px rgba(0,0,0,0.3); font-family: -apple-system, BlinkMacSystemFont, sans-serif;">
                <h3 style="margin: 0 0 20px 0; color: #1e293b; font-size: 18px; font-weight: 600;">
                    <i class="fas fa-edit mr-2"></i>Update Status
                </h3>
                <div style="display: flex; flex-direction: column; gap: 12px; max-height: 300px; overflow-y: auto;">`;
    
    statusOptions.forEach(option => {
        statusHtml += `
            <button onclick="confirmStatusUpdate(${id}, '${option.value}', '${option.color}')" 
                    style="padding: 16px; border: 2px solid #e5e7eb; border-radius: 10px; background: white; cursor: pointer; transition: all 0.2s ease; font-weight: 500; text-align: left; width: 100%; display: flex; align-items: center;"
                    onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#3b82f6'; this.style.transform='translateX(4px);'"
                    onmouseout="this.style.background='white'; this.style.borderColor='#e5e7eb'; this.style.transform='none';">
                <span class="status-pill ${option.color}" style="margin-right: 12px; flex-shrink: 0;">${option.label}</span>
            </button>`;
    });
    
    statusHtml += `
                </div>
                <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #e5e7eb; text-align: right;">
                    <button onclick="closeStatusModal()" style="padding: 10px 20px; background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; font-weight: 500; margin-right: 8px;">Cancel</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', statusHtml);
}

function confirmStatusUpdate(id, status, colorClass) {
    fetch(`/admin/appointments/${id}/status`, {
        method: 'POST',  // 👈 Changed from PUT to POST
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ status: status })
    })

    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update status pill IMMEDIATELY
            const statusPill = document.getElementById(`status-pill-${id}`);
            statusPill.className = `status-pill ${colorClass}`;
            statusPill.textContent = status.charAt(0).toUpperCase() + status.slice(1).replace('-', ' ');
            
            showToast('✅ Status updated successfully!', 'success');
        } else {
            showToast('❌ ' + (data.message || 'Update failed'), 'error');
        }
        closeStatusModal();
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('❌ Network error. Please try again.', 'error');
        closeStatusModal();
    });
}

function closeStatusModal() {
    const modal = document.querySelector('.status-modal');
    if (modal) modal.remove();
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed; top: 20px; right: 20px; padding: 16px 24px; 
        background: ${type === 'success' ? 'linear-gradient(135deg, #10b981, #059669)' : 'linear-gradient(135deg, #ef4444, #dc2626)'}; 
        color: white; border-radius: 12px; box-shadow: 0 20px 25px rgba(0,0,0,0.2);
        z-index: 10001; font-weight: 500; max-width: 350px; font-size: 14px;
        transform: translateX(400px); transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    requestAnimationFrame(() => toast.style.transform = 'translateX(0)');
    
    setTimeout(() => {
        toast.style.transform = 'translateX(400px)';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// 👇 EXISTING FUNCTIONS
function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
        menu.classList.remove('show');
    });
    openDropdownId = null;
}

function toggleDropdown(id) {
    const menu = document.getElementById('dropdownMenu' + id);
    const isOpen = menu.classList.contains('show');
    
    closeAllDropdowns();
    
    if (!isOpen) {
        menu.classList.add('show');
        openDropdownId = id;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        const dropdownBtn = e.target.closest('[id^="dropdown-btn-"]');
        const dropdownMenu = e.target.closest('.dropdown-menu');
        
        if (dropdownBtn) {
            e.stopPropagation();
            const id = dropdownBtn.id.replace('dropdown-btn-', '');
            toggleDropdown(id);
        } else if (!dropdownMenu || !dropdownMenu.classList.contains('show')) {
            closeAllDropdowns();
        }
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAllDropdowns();
        }
    });
});

function handleAction(action, id) {
    closeAllDropdowns();
    if (action === 'reminder') {
        sendReminder(id);
    }
}

function sendReminder(id) {
    if(confirm('Send reminder SMS to client?')) {
        fetch(`/admin/appointments/${id}/reminder`, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')}
        }).then(r=>r.json()).then(d=>alert(d.success?'✅ Reminder sent!':'❌ '+ (d.error || 'Failed')));
    }
}

function openCheckoutModal(id) {
    closeAllDropdowns();
    alert('Open checkout POS modal for appointment #'+id);
}
</script>
@endsection
