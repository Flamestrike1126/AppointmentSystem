@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* Modern Dashboard Styling */
    .appointment-container { background: #fff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 1.5rem; }
    
    /* Scannable Table */
    .table thead th { 
        background-color: #f8fafc; 
        text-transform: uppercase; 
        font-size: 0.75rem; 
        letter-spacing: 0.05em; 
        color: #64748b; 
        border-top: none; 
    }
    .client-cell { min-width: 200px; }
    .client-name { font-weight: 700; color: #1e293b; display: block; margin-bottom: 2px; }
    .client-meta { font-size: 0.8rem; color: #64748b; }

    /* Clean Filters */
    .filters-wrapper { display: flex; gap: 10px; margin-bottom: 1.5rem; }
    .filter-btn { 
        padding: 6px 16px; border-radius: 8px; font-size: 0.875rem; 
        font-weight: 500; border: 1px solid #e2e8f0; background: white; 
        color: #475569; text-decoration: none; transition: 0.2s;
    }
    .filter-btn:hover { background: #f1f5f9; }
    .filter-active { background: #3b82f6; color: white; border-color: #3b82f6; }

    /* Status Pills */
    .status-pill { 
        padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 11px; 
        text-transform: uppercase; display: inline-block;
    }
    .status-completed { background: #dcfce7; color: #166534; }
    .status-pending { background: #fef9c3; color: #854d0e; }
    .status-cancelled, .status-declined { background: #fee2e2; color: #991b1b; }
    .status-approved { background: #dbeafe; color: #1e40af; }

    /* Action Buttons */
    .action-btn {
        width: 38px; height: 38px; border-radius: 8px; display: inline-flex;
        align-items: center; justify-content: center; transition: 0.2s; border: 1px solid #e2e8f0;
        background: #fff; color: #64748b;
    }
    .action-btn:hover { background: #f8fafc; color: #3b82f6; border-color: #3b82f6; }
    .btn-reminder:hover { color: #f59e0b; border-color: #f59e0b; }

    /* Badge Styling */
    .service-badge {
        background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 4px;
        font-size: 11px; margin: 1px; display: inline-block;
    }
</style>

<div class="container py-5">
    <h2 class="mb-4 fw-bold">Upcoming Appointments</h2>

    <div class="filters-wrapper">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
    </div>

    <div class="appointment-container">
        <div class="table-responsive">
            <table class="table align-middle border-0">
                <thead>
                    <tr>
                        <th class="client-cell">Client</th>
                        <th>Services</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $app)
                    <tr>
                        <td>
                            <span class="client-name">{{ $app->client_name ?? $app->user_name }}</span>
                            <span class="client-meta">{{ $app->email ?? $app->user_email }}</span><br>
                            <span class="client-meta text-primary small">{{ $app->phone_number ?? $app->user_phone }}</span>
                        </td>
                        <td>
                            @php $services = json_decode($app->services, true) ?? []; @endphp
                            @forelse($services as $service)
                                <span class="service-badge">{{ $service }}</span>
                            @empty
                                <span class="text-muted small">None</span>
                            @endforelse
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                            <div class="text-muted small">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                        </td>
                        <td>
                            <span class="status-pill status-{{ $app->status == 'done' ? 'completed' : ($app->status ?: 'pending') }}">
                                {{ $app->status ?: 'pending' }}
                            </span>
                            @if($app->admin_comment)
                                <i class="ms-1 text-muted small fas fa-info-circle" title="{{ $app->admin_comment }}"></i>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="action-btn btn-reminder" onclick="sendReminder({{ $app->id }}, this)" title="Send SMS Reminder">
                                    <i class="fas fa-bell"></i>
                                </button>
                                <button class="action-btn" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" title="Update Status">
                                    <i class="fas fa-pen"></i>
                                </button>
                            </div>

                            <div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title fw-bold">Update Appointment</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Select Status</label>
                                                    <select name="status" class="form-select" required onchange="toggleCommentField(this, {{ $app->id }})">
                                                        <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                        <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                                        <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                                        <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                        <option value="did not attend" {{ $app->status == 'did not attend' ? 'selected' : '' }}>Did Not Attend</option>
                                                    </select>
                                                </div>
                                                <div id="commentField{{ $app->id }}" style="display: {{ $app->status == 'declined' ? 'block' : 'none' }};">
                                                    <label class="form-label fw-semibold">Reason / Comment</label>
                                                    <textarea name="admin_comment" class="form-control" rows="3" placeholder="Explain why or leave a note...">{{ $app->admin_comment }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No appointments found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Toggle reason field in the pop-up
function toggleCommentField(select, id) {
    const field = document.getElementById(`commentField${id}`);
    field.style.display = (select.value === 'declined') ? 'block' : 'none';
}

// Handle AJAX Reminders
function sendReminder(id, btn) {
    if (!confirm('Send SMS reminder?')) return;
    
    const icon = btn.querySelector('i');
    icon.className = 'fas fa-spinner fa-spin';
    btn.disabled = true;

    fetch(`{{ url('admin/appointments') }}/${id}/reminder`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        } else {
            alert('Error: ' + data.error);
            icon.className = 'fas fa-bell';
            btn.disabled = false;
        }
    })
    .catch(() => {
        icon.className = 'fas fa-bell';
        btn.disabled = false;
    });
}
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection