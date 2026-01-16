@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* UI Refinement */
    .dashboard-card { background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; }
    
    /* Filters */
    .filters-wrapper { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
    .filter-btn { 
        padding: 8px 18px; border-radius: 10px; font-size: 14px; font-weight: 500;
        color: #6b7280; background: #fff; border: 1px solid #e5e7eb; transition: all 0.2s; text-decoration: none;
    }
    .filter-btn:hover { background: #f3f4f6; color: #374151; }
    .filter-active { background: #2563eb; color: #fff; border-color: #2563eb; }
    .filter-active:hover { background: #1d4ed8; color: #fff; }

    /* Modern Table */
    .table thead { background-color: #f8fafc; }
    .table th { text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em; color: #64748b; border-top: none; }
    .client-name { font-weight: 600; color: #1e293b; display: block; }
    .client-info { font-size: 12px; color: #64748b; }

    /* Status Badges */
    .status-pill { 
        padding: 4px 12px; border-radius: 6px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; 
    }
    .status-completed, .status-done { background: #ecfdf5; color: #059669; }
    .status-pending { background: #fffbeb; color: #d97706; }
    .status-cancelled, .status-declined { background: #fef2f2; color: #dc2626; }
    .status-approved, .status-confirmed { background: #eff6ff; color: #2563eb; }

    /* Service Tags */
    .service-badge {
        background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 4px; font-size: 11px; margin: 2px; display: inline-block;
    }

    /* Action Buttons Only */
    .action-group { display: flex; gap: 4px; justify-content: flex-end; }
    .btn-action {
        width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
        border-radius: 8px; border: 1px solid #e2e8f0; background: white; color: #64748b; transition: all 0.2s;
    }
    .btn-action:hover { background: #f8fafc; color: #2563eb; border-color: #2563eb; }
    .btn-reminder:hover { color: #f59e0b; border-color: #f59e0b; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 font-bold text-slate-800">Upcoming Appointments</h1>
    </div>

    <div class="filters-wrapper">
        @foreach(['today' => 'Today', 'this_week' => 'This Week', 'next_week' => 'Next Week', 'this_month' => 'This Month', 'all' => 'All Upcoming'] as $key => $label)
            <a href="?range={{ $key }}" class="filter-btn {{ (request('range', 'all') == $key) ? 'filter-active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table align-middle border-0">
                <thead>
                    <tr>
                        <th class="ps-0">Client Details</th>
                        <th>Services</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $app)
                    <tr>
                        <td class="ps-0">
                            <span class="client-name">{{ $app->client_name ?? $app->user_name }}</span>
                            <span class="client-info">{{ $app->email ?? $app->user_email }} • {{ $app->phone_number ?? $app->user_phone }}</span>
                        </td>
                        <td>
                            @php $services = json_decode($app->services, true) ?? []; @endphp
                            @foreach($services as $service)
                                <span class="service-badge">{{ $service }}</span>
                            @endforeach
                        </td>
                        <td>
                            <div class="fw-bold text-slate-700">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                            <div class="text-muted small">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                        </td>
                        <td>
                            <span class="status-pill 
                                @if(in_array($app->status, ['completed', 'done'])) status-completed
                                @elseif(in_array($app->status, ['cancelled', 'declined'])) status-declined
                                @elseif(in_array($app->status, ['approved', 'confirmed'])) status-approved
                                @else status-pending @endif">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="action-group">
                                <button type="button" class="btn btn-action btn-reminder" onclick="sendReminder({{ $app->id }}, this)" title="Send Reminder">
                                    <i class="fas fa-bell"></i>
                                </button>
                                <button type="button" class="btn btn-action" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" title="Change Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>

                            <div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST" class="w-100">
                                        @csrf @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header border-0">
                                                <h5 class="modal-title fw-bold">Update Appointment</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">New Status</label>
                                                    <select name="status" class="form-select shadow-none" required onchange="toggleCommentField(this, {{ $app->id }})">
                                                        <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                        <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                                        <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                                        <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    </select>
                                                </div>
                                                <div id="commentField{{ $app->id }}" style="{{ $app->status == 'declined' ? '' : 'display: none;' }}">
                                                    <label class="form-label fw-semibold">Reason for Decline</label>
                                                    <textarea name="admin_comment" class="form-control shadow-none" rows="3">{{ $app->admin_comment }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No upcoming appointments found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function sendReminder(appointmentId, btn) {
    if (!confirm('Send reminder SMS to this client?')) return;
    
    const originalIcon = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    fetch(`{{ url('admin/appointments') }}/${appointmentId}/reminder`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        } else {
            alert('Error: ' + data.error);
            btn.innerHTML = originalIcon;
            btn.disabled = false;
        }
    })
    .catch(error => {
        btn.innerHTML = originalIcon;
        btn.disabled = false;
    });
}

function toggleCommentField(select, id) {
    const field = document.getElementById(`commentField${id}`);
    field.style.display = (select.value === 'declined') ? 'block' : 'none';
}
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection