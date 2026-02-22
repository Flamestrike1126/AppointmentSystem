@extends('admin.layouts.app')

@section('title', 'Appointment History')

@section('content')

<style>
    .page-title {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -.02em;
        margin: 0;
        color: #0f172a;
    }
    .page-subtitle {
        color: #64748b;
        margin: .35rem 0 0;
        font-size: .96rem;
    }

    .history-card {
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(15, 23, 42, .08);
        background: #fff;
    }

    .history-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        background:
            radial-gradient(circle at top right, rgba(14, 116, 144, .08), transparent 40%),
            radial-gradient(circle at top left, rgba(59, 130, 246, .08), transparent 36%),
            linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }

    .history-table thead th {
        font-size: .78rem;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 14px 16px !important;
        background: #f8fafc;
        white-space: nowrap;
    }

    .history-table tbody td {
        padding: 14px 16px !important;
        border-top: 1px solid #f1f5f9 !important;
        vertical-align: middle;
    }

    .history-row {
        transition: background-color .16s ease;
    }

    .history-row:hover {
        background: #f8fbff;
    }

    .client-name { font-weight: 700; }
    .client-email { color: #64748b; font-size: .85rem; }

    .chip {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 999px;
        border: 1px solid #dbeafe;
        background: #eff6ff;
        color: #1e40af;
        font-size: .82rem;
        margin: 2px 6px 2px 0;
        white-space: nowrap;
    }

    .badge-pill {
        border-radius: 999px;
        padding: 8px 12px;
        font-weight: 700;
        font-size: .78rem;
        letter-spacing: .02em;
    }

    .table-empty {
        padding: 48px 16px;
        text-align: center;
        color: #6c757d;
    }

    .search-input {
        min-width: 290px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 9px 12px;
        font-size: .9rem;
        transition: all .15s ease;
        background: #fff;
    }

    .search-input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .history-filter {
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 9px 12px;
        font-size: .9rem;
        background: #fff;
        min-width: 170px;
    }

    .history-filter:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .detail-label {
        color: #64748b;
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .detail-value {
        font-weight: 600;
        color: #111827;
    }

    .detail-item {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        border-radius: 10px;
        padding: 8px 10px;
    }

    .reason-box {
        border: 1px solid #dbeafe;
        background: #eff6ff;
        border-radius: 12px;
        padding: 12px 14px;
        color: #0f172a;
        font-weight: 500;
        line-height: 1.45;
        white-space: pre-line;
        word-break: break-word;
    }

    .history-popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .55);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 1200;
    }

    .history-popup-overlay.show {
        display: flex;
    }

    .history-popup-panel {
        width: min(780px, 100%);
        max-height: 88vh;
        overflow: hidden;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 28px 68px rgba(15, 23, 42, .28);
    }

    .popup-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .popup-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }

    .popup-body {
        padding: 14px 16px 16px;
        max-height: calc(88vh - 58px);
        overflow: auto;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .view-details-btn {
        border-radius: 999px;
        font-weight: 600;
        padding: .27rem .8rem;
    }

    /* make it feel centered in content area */
    .content-wrap {
        max-width: 1100px;
    }

    @media (max-width: 768px) {
        .history-popup-overlay {
            padding: 12px;
        }

        .details-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="content-wrap">

    <div class="mb-3">
        <h2 class="page-title">Appointment History</h2>
        <p class="page-subtitle">Completed, cancelled and no-show appointments</p>
    </div>

    <div class="history-card">
            <div class="history-card-header">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-2">
                    <div>
                        <div class="fw-semibold">History Table</div>
                        <div class="text-muted small">Showing past appointment records</div>
                    </div>

                    <div class="text-muted small">
                        Total: <span id="historyVisibleCount" class="fw-semibold">{{ $historyAppointments->count() }}</span> / {{ $historyAppointments->count() }}
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.appointments.history') }}" class="d-flex flex-wrap align-items-center gap-2">
                    <input
                        id="historySearch"
                        type="text"
                        name="q"
                        class="search-input"
                        placeholder="Search name, email, status, reference..."
                        value="{{ $q ?? '' }}"
                    >

                    <select name="status" class="history-filter">
                        <option value="all" @selected(($statusFilter ?? 'all') === 'all')>All Status</option>
                        <option value="completed" @selected(($statusFilter ?? '') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(($statusFilter ?? '') === 'cancelled')>Cancelled</option>
                        <option value="declined" @selected(($statusFilter ?? '') === 'declined')>Declined</option>
                        <option value="did_not_attend" @selected(($statusFilter ?? '') === 'did_not_attend')>Did Not Attend</option>
                    </select>

                    <select name="payment_status" class="history-filter">
                        <option value="all" @selected(($paymentStatusFilter ?? 'all') === 'all')>All Payments</option>
                        <option value="refunded" @selected(($paymentStatusFilter ?? '') === 'refunded')>Refunded</option>
                        <option value="refund_claim_expired" @selected(($paymentStatusFilter ?? '') === 'refund_claim_expired')>Refund Claim Expired</option>
                        <option value="refund_for_claim" @selected(($paymentStatusFilter ?? '') === 'refund_for_claim')>Refund For Claim</option>
                        <option value="paid" @selected(($paymentStatusFilter ?? '') === 'paid')>Paid</option>
                    </select>

                    <input type="date" name="date_from" class="history-filter" value="{{ $dateFrom ?? '' }}" title="Updated From">
                    <input type="date" name="date_to" class="history-filter" value="{{ $dateTo ?? '' }}" title="Updated To">

                    <button type="submit" class="btn btn-primary btn-sm px-3">Apply</button>
                    <a href="{{ route('admin.appointments.history') }}" class="btn btn-light btn-sm px-3 border">Clear</a>
                </form>
            </div>

        <div class="table-responsive">
            <table class="table mb-0 history-table" id="historyTable">
                <thead>
                    <tr>
                        <th style="min-width:220px;">Client</th>
                        <th style="min-width:130px;">Date</th>
                        <th style="min-width:110px;">Time</th>
                        <th>Services</th>
                        <th style="min-width:140px;">Status</th>
                        <th style="min-width:170px;" class="text-end">Last Updated</th>
                        <th style="min-width:100px;" class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody id="historyTableBody">
                @forelse ($historyAppointments as $appointment)

                    @php
                        // Status color
                        $statusClass = match(strtolower($appointment->status)) {
                            'completed' => 'success',
                            'cancelled' => 'danger',
                            'did not attend', 'no-show', 'did_not_attend' => 'secondary',
                            default => 'primary'
                        };

                        // Date formatting (handles string dates too)
                        $date = \Carbon\Carbon::parse($appointment->date)->format('M d, Y');

                        // Time formatting (handles Time or time field)
                        $rawTime = $appointment->Time ?? $appointment->time ?? null;
                        $time = $rawTime
                            ? \Carbon\Carbon::parse($rawTime)->format('h:i A')
                            : '-';

                        // Services formatting (handles JSON string like ["S005"] OR plain string)
                        $servicesRaw = $appointment->services;
                        $services = is_string($servicesRaw) ? json_decode($servicesRaw, true) : $servicesRaw;
                        if (json_last_error() !== JSON_ERROR_NONE) $services = $servicesRaw;
                        $servicesText = is_array($services) ? implode(', ', $services) : (string)($services ?? '');
                    @endphp

                    <tr class="history-row">
                        <td>
                            <div class="client-name">{{ $appointment->client_name }}</div>
                            <div class="client-email">{{ $appointment->email }}</div>
                        </td>

                        <td>{{ $date }}</td>

                        <td>{{ $time }}</td>

                        <td>
                            @if(is_array($services))
                                @foreach($services as $srv)
                                    <span class="chip">{{ $srv }}</span>
                                @endforeach
                            @elseif(!empty($services))
                                <span class="chip">{{ $services }}</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>

                        <td>
                            <span class="badge bg-{{ $statusClass }} badge-pill">
                                {{ ucwords(str_replace(['_', '-'], ' ', $appointment->status)) }}
                            </span>
                        </td>

                        <td class="text-end text-muted small">
                            {{ $appointment->updated_at->format('M d, Y h:i A') }}
                        </td>

                        <td class="text-end">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary view-details-btn"
                                data-client-name="{{ $appointment->client_name }}"
                                data-email="{{ $appointment->email }}"
                                data-phone="{{ $appointment->phone_number }}"
                                data-status="{{ $appointment->status }}"
                                data-payment-status="{{ $appointment->payment_status }}"
                                data-reference="{{ $appointment->reference_code }}"
                                data-date="{{ $date }}"
                                data-time="{{ $time }}"
                                data-services="{{ $servicesText }}"
                                data-admin-comment="{{ $appointment->admin_comment }}"
                                data-decline-type="{{ $appointment->decline_type }}"
                                data-refund-requested-at="{{ optional($appointment->refund_requested_at)->format('M d, Y h:i A') }}"
                                data-refunded-at="{{ optional($appointment->refunded_at)->format('M d, Y h:i A') }}"
                            >
                                View
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="table-empty">
                            <div class="fw-semibold mb-1">No appointment history found</div>
                            <div class="small">Completed, cancelled and no-show appointments will appear here.</div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<div id="historyDetailsModal" class="history-popup-overlay" aria-hidden="true">
    <div class="history-popup-panel" role="dialog" aria-modal="true" aria-label="Appointment Details">
        <div class="popup-head">
            <h5 class="popup-title">Appointment Details</h5>
            <button type="button" class="btn-close" id="historyDetailsClose" aria-label="Close"></button>
        </div>
        <div class="popup-body">
            <div class="details-grid">
                <div class="detail-item">
                    <div class="detail-label">Client</div>
                    <div id="dClient" class="detail-value">-</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div id="dEmail" class="detail-value">-</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone</div>
                    <div id="dPhone" class="detail-value">-</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Reference Code</div>
                    <div id="dReference" class="detail-value">-</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div id="dStatus" class="detail-value">-</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Payment Status</div>
                    <div id="dPaymentStatus" class="detail-value">-</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Appointment Date</div>
                    <div id="dDate" class="detail-value">-</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Appointment Time</div>
                    <div id="dTime" class="detail-value">-</div>
                </div>
                <div class="detail-item" style="grid-column: 1 / -1;">
                    <div class="detail-label">Services</div>
                    <div id="dServices" class="detail-value">-</div>
                </div>
                <div style="grid-column: 1 / -1;">
                    <div class="detail-label mb-1">Reason Summary</div>
                    <div id="dAdminComment" class="reason-box">-</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('historySearch');
    const rows = Array.from(document.querySelectorAll('#historyTableBody .history-row'));
    const visibleCount = document.getElementById('historyVisibleCount');
    const modal = document.getElementById('historyDetailsModal');
    const closeBtn = document.getElementById('historyDetailsClose');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const term = (searchInput.value || '').toLowerCase().trim();
            let shown = 0;
            rows.forEach((row) => {
                const text = row.textContent.toLowerCase();
                const hit = term === '' || text.includes(term);
                row.style.display = hit ? '' : 'none';
                if (hit) shown++;
            });
            if (visibleCount) visibleCount.textContent = shown;
        });
    }

    const pick = (btn, key) => btn?.getAttribute('data-' + key) || '-';
    const titleCase = (value) => (value || '')
        .toString()
        .replace(/[_-]+/g, ' ')
        .trim()
        .replace(/\b\w/g, (m) => m.toUpperCase());

    const cleanReason = (raw) => {
        if (!raw || raw === '-') return '-';
        const parts = raw
            .split('|')
            .map((p) => p.trim())
            .filter((p) => p.length > 0)
            .filter((p) => !/^REFUND_CODE:/i.test(p));

        const seen = new Set();
        const unique = [];
        parts.forEach((p) => {
            const key = p.toLowerCase();
            if (!seen.has(key)) {
                seen.add(key);
                unique.push(p);
            }
        });

        if (unique.length === 0) return '-';
        return unique.map((p) => '• ' + p).join('\n');
    };

    document.querySelectorAll('.view-details-btn').forEach((btn) => {
        btn.addEventListener('click', function () {
            document.getElementById('dClient').textContent = pick(btn, 'client-name');
            document.getElementById('dEmail').textContent = pick(btn, 'email');
            document.getElementById('dPhone').textContent = pick(btn, 'phone');
            document.getElementById('dReference').textContent = pick(btn, 'reference');
            document.getElementById('dStatus').textContent = titleCase(pick(btn, 'status'));
            document.getElementById('dPaymentStatus').textContent = titleCase(pick(btn, 'payment-status'));
            document.getElementById('dDate').textContent = pick(btn, 'date');
            document.getElementById('dTime').textContent = pick(btn, 'time');
            document.getElementById('dServices').textContent = pick(btn, 'services') || '-';
            document.getElementById('dAdminComment').textContent = cleanReason(pick(btn, 'admin-comment'));
            if (modal) {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    }

    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('show')) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });
});
</script>
@endsection
