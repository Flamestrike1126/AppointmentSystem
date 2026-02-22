@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* MODERN DASHBOARD THEME */
    :root {
        --primary: #3b82f6;
        --primary-dark: #1d4ed8;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-700: #334155;
        --slate-900: #0f172a;
    }

    /* Layout Containers */
    .app-card {
        background: white;
        border: 1px solid var(--slate-200);
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    /* Navigation & Filters */
    .filters-container {
        display: flex;
        gap: 10px;
        padding: 1.25rem 1.5rem;
        background: var(--slate-50);
        border-bottom: 1px solid var(--slate-200);
        overflow-x: auto;
    }

    .filter-link {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--slate-700);
        background: white;
        border: 1px solid var(--slate-200);
        transition: all 0.2s ease;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .filter-link:hover {
        background: var(--slate-100);
        border-color: var(--slate-700);
    }

    .filter-link.active {
        background: var(--slate-900);
        color: white !important;
        border-color: var(--slate-900);
    }

    /* Table Styling */
    .custom-table { width: 100%; border-collapse: collapse; }
    .custom-table th {
        background: white;
        padding: 14px 20px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 700;
        border-bottom: 2px solid var(--slate-100);
    }
    .custom-table td {
        padding: 14px 20px;
        vertical-align: middle;
        border-bottom: 1px solid var(--slate-50);
        color: var(--slate-900);
        font-size: 14px;
    }
    .custom-table tbody tr:hover { background-color: #fafbfc; }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .status-completed, .status-done, .status-approved, .status-confirmed { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .status-pending { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .status-cancelled, .status-declined { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .status-no-show, .status-did-not-attend { background: #f9fafb; color: #374151; border: 1px solid #e5e7eb; }
    .status-reschedule-requested { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

    /* Action Buttons */
    .btn-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
        border: 1px solid var(--slate-200);
        background: white;
        color: var(--slate-700);
        cursor: pointer;
    }
    .btn-action:hover { background: var(--slate-50); border-color: #cbd5e1; }
    .btn-checkout { color: var(--primary); border-color: #bfdbfe; }
    .btn-checkout:hover { background: #eff6ff; }

    /* ✅ PORTAL DROPDOWN (fixed, not clipped by overflow containers) */
    .drop-menu-portal{
        position: fixed;
        background: white;
        border: 1px solid var(--slate-200);
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.18);
        width: 190px;
        display: none;
        z-index: 99999;
        overflow: hidden;
    }
    .drop-menu-portal.show{ display:block; animation: slideUp .18s ease-out; }
    .drop-menu-portal a{
        display:block;
        padding: 12px 16px;
        font-size: 14px;
        color: #334155;
        text-decoration:none;
        font-weight:600;
    }
    .drop-menu-portal a:hover{ background:#f8fafc; }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Toast Notification Custom Style */
    .toast-custom {
        position: fixed; top: 24px; right: 24px; z-index: 9999;
        padding: 16px 24px; border-radius: 12px; color: white;
        font-weight: 600; box-shadow: 0 20px 25px rgba(0,0,0,0.15);
        transform: translateX(120%); transition: transform 0.3s ease;
    }
</style>

<div class="container-fluid py-8 px-6">
    {{-- Top Heading Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Appointments Dashboard</h1>
            <p class="text-slate-500 font-medium">Manage patient visits and clinic availability.</p>
        </div>
        <div class="flex items-center gap-4 bg-white p-2 pr-4 rounded-full border border-slate-200 shadow-sm">
            <div class="bg-green-100 p-2 rounded-full">
                <div class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></div>
            </div>
            <span class="text-xs font-bold text-slate-600 uppercase tracking-widest">Live Monitoring</span>
        </div>
    </div>

    {{-- Main Table Container --}}
    <div class="app-card">
        {{-- Range Selection Filters --}}
        <div class="filters-container">
           @php
    $ranges = [
        'today' => 'Today',
        'this_week' => 'This Week',
        'next_week' => 'Next Week',
        'this_month' => 'This Month',
        'all' => 'All Records'
    ];
@endphp

            @foreach($ranges as $key => $label)
                <a href="?range={{ $key }}" class="filter-link {{ (request('range', 'all') == $key) ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Scrollable Table --}}
        <div class="overflow-x-auto">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Patient Details</th>
                        <th>Contact Information</th>
                        <th>Services Requested</th>
                        <th>Scheduled Time</th>
                        <th>Current Status</th>
                        <th class="text-right">Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $app)
                    <tr id="appointment-row-{{ $app->id }}">
                        <td>
                            <div class="font-bold text-slate-900">{{ $app->client_name ?? $app->user_name }}</div>
                            <div class="text-[11px] font-bold text-slate-400">REF: #{{ strtoupper(substr(md5($app->id), 0, 6)) }}</div>
                        </td>
                        <td>
                            <div class="text-sm text-slate-600 truncate max-w-[180px] mb-1">
                                <i class="far fa-envelope mr-2 text-slate-400"></i>{{ $app->email ?? $app->user_email }}
                            </div>
                            <div class="text-sm text-slate-600">
                                <i class="fas fa-phone-alt mr-2 text-slate-400"></i>{{ $app->phone_number ?? $app->user_phone }}
                            </div>
                        </td>
                        <td>
                            @php $services = json_decode($app->services, true) ?? []; @endphp
                            <div class="flex flex-wrap gap-1">
                                @forelse(array_slice($services, 0, 2) as $s)
                                    <span class="bg-slate-100 text-slate-700 text-[10px] px-2 py-0.5 rounded font-bold uppercase border border-slate-200">{{ $s }}</span>
                                @empty
                                    <span class="text-slate-400 text-xs italic">General Checkup</span>
                                @endforelse
                                @if(count($services) > 2)
                                    <span class="text-[10px] text-blue-600 font-extrabold">+{{ count($services)-2 }} More</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                            <div class="text-xs text-blue-600 font-bold uppercase tracking-wider">{{ \Carbon\Carbon::parse($app->Time)->format('g:i A') }}</div>
                        </td>
                        <td>
                            @php
                                $statusSlug = strtolower(str_replace(['_', ' '], '-', $app->status ?? 'pending'));
                            @endphp
                            <span id="status-pill-{{ $app->id }}" class="status-badge status-{{ $statusSlug }}">
                                {{ str_replace(['-', '_'], ' ', $app->status ?? 'pending') }}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn-action btn-checkout" title="Checkout Patient" onclick="window.location.href='{{ route('admin.appointments.pos', $app->id) }}'">
                                    <i class="fas fa-cash-register"></i>
                                </button>

                                {{-- ✅ Dropdown trigger only (menu is rendered to BODY via portal) --}}
                                <div class="relative inline-block text-left">
                                    <button
                                        class="btn-action"
                                        type="button"
                                        onclick="toggleDropdown(event, {{ $app->id }})"
                                        id="dropdown-btn-{{ $app->id }}"
                                        title="More actions"
                                    >
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-24 text-slate-400">
                            <div class="mb-4"><i class="far fa-calendar-times text-5xl opacity-20"></i></div>
                            <p class="text-lg font-medium">No appointments found</p>
                            <p class="text-sm">Try changing your filter range.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    /* ============================
       ✅ PORTAL DROPDOWN SYSTEM
    ============================ */
    let activeDropdownId = null;

    function ensurePortalMenu() {
        let menu = document.getElementById('portalDropdownMenu');
        if (!menu) {
            menu = document.createElement('div');
            menu.id = 'portalDropdownMenu';
            menu.className = 'drop-menu-portal';
            document.body.appendChild(menu);
        }
        return menu;
    }

    function closePortalMenu() {
        const menu = document.getElementById('portalDropdownMenu');
        if (menu) {
            menu.classList.remove('show');
            // FIX: We must clear the inline display style so the CSS "display: none" takes over
            menu.style.display = 'none';
        }
        activeDropdownId = null;
    }

    function toggleDropdown(ev, id) {
        ev.stopPropagation();

        const btn = document.getElementById('dropdown-btn-' + id);
        const menu = ensurePortalMenu();

        // If clicking the SAME button while it's already open, close it and stop.
        if (activeDropdownId === id && menu.classList.contains('show')) {
            closePortalMenu();
            return;
        }

        // Update state to the new ID
        activeDropdownId = id;

        // Build menu content
        menu.innerHTML = `
            <a href="#" onclick="sendReminder(${id}); return false;">
                <i class="fas fa-paper-plane mr-3 text-blue-500"></i>Send Reminder
            </a>
            <a href="#" onclick="updateStatus(${id}); return false;">
                <i class="fas fa-sync-alt mr-3 text-orange-500"></i>Change Status
            </a>
        `;

        // Show temporarily to calculate position
        menu.style.display = 'block';
        menu.style.visibility = 'hidden';
        menu.classList.add('show');

        const r = btn.getBoundingClientRect();
        const menuWidth = 190;
        const gap = 8;
        const mh = menu.offsetHeight;
        const vw = window.innerWidth;
        const vh = window.innerHeight;

        // Positioning logic
        let left = Math.min(r.right - menuWidth, vw - menuWidth - 12);
        left = Math.max(12, left);
        let top = r.bottom + gap;

        // Flip upward if not enough space at bottom
        if (top + mh > vh - 12) {
            top = r.top - mh - gap;
        }

        menu.style.left = `${left}px`;
        menu.style.top  = `${top}px`;
        menu.style.visibility = 'visible';
    }

    // Close on outside click
    document.addEventListener('click', (e) => {
        // Only close if the click wasn't inside the menu itself
        if (!e.target.closest('#portalDropdownMenu')) {
            closePortalMenu();
        }
    });

    // Close on ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePortalMenu();
    });

    // Close on scroll/resize (to avoid floating away from the button)
    window.addEventListener('scroll', () => closePortalMenu(), true);
    window.addEventListener('resize', () => closePortalMenu());


    /* ============================
       AJAX STATUS UPDATE
    ============================ */
    let pendingStatusUpdate = null;

    function updateStatus(id) {
        closePortalMenu();

        const statusOptions = [
            { v: 'completed',   l: 'Completed',   c: 'status-completed' },
            { v: 'cancelled',   l: 'Cancelled',   c: 'status-cancelled' },
            { v: 'did_not_attend', l: 'Did Not Attend', c: 'status-did-not-attend' },
            { v: 'reschedule_requested', l: 'Reschedule Requested', c: 'status-reschedule-requested' },
            { v: 'declined',    l: 'Declined',    c: 'status-declined' },
        ];

        let html = `
            <div id="status-modal-overlay" style="position:fixed; inset:0; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px); z-index:9999; display:flex; align-items:center; justify-content:center; padding:20px;">
                <div style="background:white; border-radius:16px; width:100%; max-width:400px; padding:24px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
                    <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:20px;">Update Status</h3>
                    <div style="display:flex; flex-direction:column; gap:8px;">`;

        statusOptions.forEach(opt => {
            const needsDetails = ['cancelled', 'reschedule_requested'].includes(opt.v);
            const clickHandler = needsDetails
                ? `openDetailedStatusForm(${id}, '${opt.v}', '${opt.c}')`
                : `confirmUpdate(${id}, '${opt.v}', '${opt.c}')`;
            html += `
                <button type="button" onclick="${clickHandler}"
                        style="text-align:left; padding:12px 16px; border:1px solid #e2e8f0; border-radius:10px; background:white; font-weight:700; color:#475569; cursor:pointer;">
                    <span class="status-badge ${opt.c}">${opt.l}</span>
                </button>`;
        });

        html += `</div>
                    <div id="status-extra-form" style="display:none; margin-top:14px; border-top:1px solid #e2e8f0; padding-top:14px;">
                        <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:6px;">Requested By</label>
                        <select id="statusRequester" style="width:100%; margin-bottom:10px; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:14px;">
                            <option value="">Select requester...</option>
                            <option value="user">User requested</option>
                            <option value="admin">Admin requested</option>
                        </select>
                        <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:6px;">Reason</label>
                        <input id="statusReason" type="text" maxlength="255" placeholder="Type reason..." style="width:100%; margin-bottom:10px; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:14px;" />
                        <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:6px;">Notes (optional)</label>
                        <textarea id="statusNotes" rows="3" maxlength="500" placeholder="Add notes..." style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:14px;"></textarea>
                        <button type="button" onclick="submitDetailedStatusUpdate()" style="margin-top:12px; width:100%; padding:11px 12px; border:none; border-radius:10px; background:#0f172a; color:white; font-weight:700; cursor:pointer;">
                            Save Status Update
                        </button>
                    </div>
                    <button type="button" onclick="document.getElementById('status-modal-overlay').remove()"
                            style="margin-top:20px; width:100%; padding:12px; border:none; background:#f1f5f9; color:#475569; border-radius:10px; font-weight:800; cursor:pointer;">Cancel</button>
                </div>
            </div>`;

        document.body.insertAdjacentHTML('beforeend', html);
    }

    function openDetailedStatusForm(id, status, colorClass) {
        pendingStatusUpdate = { id, status, colorClass };
        const extraForm = document.getElementById('status-extra-form');
        if (extraForm) {
            extraForm.style.display = 'block';
        }
    }

    function submitDetailedStatusUpdate() {
        if (!pendingStatusUpdate) {
            showToast('Select Cancelled or Reschedule Requested first');
            return;
        }
        confirmUpdate(pendingStatusUpdate.id, pendingStatusUpdate.status, pendingStatusUpdate.colorClass);
    }

    function confirmUpdate(id, status, colorClass) {
        const needsDetails = ['cancelled', 'reschedule_requested'].includes(status);
        const requesterEl = document.getElementById('statusRequester');
        const reasonEl = document.getElementById('statusReason');
        const notesEl = document.getElementById('statusNotes');

        const payload = { status };
        if (needsDetails) {
            const requester = (requesterEl?.value || '').trim();
            const reason = (reasonEl?.value || '').trim();
            const notes = (notesEl?.value || '').trim();

            if (!requester || !reason) {
                const extraForm = document.getElementById('status-extra-form');
                if (extraForm) extraForm.style.display = 'block';
                showToast('Requester and reason are required for this status');
                return;
            }

            payload.requester = requester;
            payload.reason = reason;
            payload.notes = notes;
        }

        if (!needsDetails) {
            const extraForm = document.getElementById('status-extra-form');
            if (extraForm) extraForm.style.display = 'none';
        }

        fetch(`/admin/appointments/${id}/status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                pendingStatusUpdate = null;
                const pill = document.getElementById(`status-pill-${id}`);
                const effectiveStatus = (data.data && data.data.status) ? data.data.status : status;
                pill.className = `status-badge ${colorClass}`;
                pill.textContent = effectiveStatus.replace(/[-_]/g, ' ');

                const closedStatuses = ['completed', 'cancelled', 'declined', 'did_not_attend', 'did not attend', 'done'];
                if (closedStatuses.includes(String(effectiveStatus).toLowerCase())) {
                    const row = document.getElementById(`appointment-row-${id}`);
                    if (row) {
                        row.style.transition = 'opacity .2s ease';
                        row.style.opacity = '0';
                        setTimeout(() => row.remove(), 220);
                    }
                    showToast('Moved to Appointment History');
                } else {
                    showToast('Status Updated Successfully');
                }
            } else {
                showToast(data.message || 'Update failed');
            }
            document.getElementById('status-modal-overlay')?.remove();
        })
        .catch(() => {
            showToast('Network error');
            document.getElementById('status-modal-overlay')?.remove();
        });
    }

    /* ============================
       Toast
    ============================ */
    function showToast(msg) {
        const t = document.createElement('div');
        t.className = 'toast-custom';
        t.style.background = '#0f172a';
        t.innerHTML = `<i class="fas fa-check-circle mr-2 text-green-400"></i> ${msg}`;
        document.body.appendChild(t);

        setTimeout(() => t.style.transform = 'translateX(0)', 100);
        setTimeout(() => {
            t.style.transform = 'translateX(120%)';
            setTimeout(() => t.remove(), 300);
        }, 3000);
    }

    /* ============================
       Reminder + Checkout (your originals)
    ============================ */
    function sendReminder(id) {
        if (!confirm('Send SMS/Email reminder?')) return;

        fetch(`/admin/appointments/${id}/reminder`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(d => showToast(d.success ? 'Reminder Dispatched' : (d.error || 'Failed to send')))
        .catch(() => showToast('Network error'));
    }

    function openCheckoutModal(id) {
        showToast('Opening Checkout System...');
    }
</script>
@endsection
