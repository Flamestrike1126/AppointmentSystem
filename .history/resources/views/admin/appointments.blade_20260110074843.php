@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
/* Your existing styles remain the same */
.filters-wrapper { 
    display: flex; 
    gap: 8px; 
    margin-bottom: 20px; 
    flex-wrap: wrap; 
}
.filter-btn { 
    background: #f9fafb; 
    border: 1px solid #d1d5db; 
    padding: 8px 16px; 
    border-radius: 9999px; 
    font-size: 13px; 
    color: #374151; 
    transition: all 0.2s; 
    text-decoration: none; 
    white-space: nowrap;
}
.filter-btn:hover { background: #e5e7eb; }
.filter-active { 
    background: #3b82f6; 
    color: #fff; 
    border-color: #3b82f6; 
}

.status-pill { 
    padding: 5px 10px; 
    border-radius: 9999px; 
    font-weight: 600; 
    font-size: 13px; 
    display: inline-block; 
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
    background: #dbeafe !important;
    color: #1e40af !important;
    padding: 4px 10px !important;
    border-radius: 16px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    white-space: nowrap;
    display: inline-block;
    margin-right: 4px !important;
    margin-bottom: 2px !important;
}

.table th, .table td { 
    vertical-align: middle; 
    padding: 12px 10px; 
}
.table-striped tbody tr:nth-of-type(odd) { 
    background-color: #f9fafb; 
}

.icon-btn {
    width: 32px !important;
    height: 32px !important;
    padding: 0 !important;
    border-radius: 6px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 16px !important;
    line-height: 1 !important;
    border: none !important;
}
.icon-btn-primary {
    background-color: #0d6efd !important;
    color: white !important;
}
.icon-btn-primary:hover {
    background-color: #0b5ed7 !important;
}
.icon-btn-outline {
    background-color: transparent !important;
    border: 1px solid #0d6efd !important;
    color: #0d6efd !important;
}
.icon-btn-outline:hover {
    background-color: #0d6efd !important;
    color: white !important;
}
</style>

<div class="container py-6">
    <h1 class="mb-4 text-2xl font-bold">Upcoming Appointments</h1>

    <!-- COMPLETE FILTER SET -->
    <div class="filters-wrapper mb-4">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=next_week" class="filter-btn {{ request('range') == 'next_week' ? 'filter-active' : '' }}">Next Week</a>
        <a href="?range=this_month" class="filter-btn {{ request('range') == 'this_month' ? 'filter-active' : '' }}">This Month</a>
        <a href="?range=next_month" class="filter-btn {{ request('range') == 'next_month' ? 'filter-active' : '' }}">Next Month</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
    </div>

    <!-- APPOINTMENTS TABLE -->
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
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
                    <td>{{ $app->client_name ?? $app->user_name }}</td>
                    <td>{{ $app->email ?? $app->user_email }}</td>
                    <td>{{ $app->phone_number ?? $app->user_phone }}</td>
                    <td>
                        @php $services = json_decode($app->services, true) ?? []; @endphp
                        @forelse($services as $service)
                            <span class="service-badge">{{ $service }}</span>
                        @empty
                            <span class="text-muted small">No services</span>
                        @endforelse
                    </td>
                    <td>{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</td>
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
                            {{ ucfirst(str_replace(['-', '_', 'did not attend'], ' ', $app->status)) }}
                        </span>
                        @if($app->admin_comment)
                            <br><small class="text-muted">{{ $app->admin_comment }}</small>
                        @endif
                    </td>
                    <td>
                        <!-- Reminder Button -->
                        <div class="d-flex gap-1">
                            <button class="btn icon-btn icon-btn-primary" onclick="sendReminder({{ $app->id }})" title="Remind Client">
                                🔔
                            </button>
                            <!-- ✅ STATUS UPDATE BUTTON - Opens Modal Popup -->
                            <button class="btn icon-btn icon-btn-outline status-update-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#statusModal{{ $app->id }}" 
                                    data-app-id="{{ $app->id }}"
                                    title="Update Status">
                                ✏️
                            </button>
                        </div>

                        <!-- ✅ STATUS UPDATE MODAL POPUP -->
                        <div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-labelledby="statusModalLabel{{ $app->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="statusModalLabel{{ $app->id }}">Update Appointment Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Status Dropdown (EXACTLY as requested) -->
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Status</label>
                                                <select name="status" class="form-select" required onchange="toggleCommentField(this, {{ $app->id }})">
                                                    <option value="">Select Status...</option>
                                                    <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                    <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                                    <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                                    <option value="did not attend" {{ $app->status == 'did not attend' ? 'selected' : '' }}>Did Not Attend</option>
                                                    <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                            </div>

                                            <!-- Comment Field (Shows only for Declined) -->
                                            <div class="mb-3" id="commentField{{ $app->id }}" style="display: none;">
                                                <label class="form-label">Reason for Rejection (Optional)</label>
                                                <textarea name="admin_comment" class="form-control" rows="3" 
                                                          placeholder="e.g., Clinic is fully booked, Incomplete information, Wrong date requested..."
                                                          maxlength="255">{{ $app->admin_comment }}</textarea>
                                                <div class="form-text">This will be shown to the client in their notification.</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update Status</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No upcoming appointments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function sendReminder(appointmentId) {
    if (confirm('Send reminder SMS to this client?')) {
        const button = event?.target?.closest('button');
        button.disabled = true;
        button.innerHTML = '⏳';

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
                alert('✅ ' + data.message);
                button.innerHTML = '✓';
            } else {
                alert('❌ ' + data.error);
                button.innerHTML = '🔔';
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error(error);
            alert(`❌ ${error.message}`);
            button.innerHTML = '🔔';
            button.disabled = false;
        });
    }
}

// ✅ Toggle Comment Field (Shows only when "Declined" selected)
function toggleCommentField(select, appointmentId) {
    const commentField = document.getElementById(`commentField${appointmentId}`);
    const status = select.value;
    
    if (status === 'declined') {
        commentField.style.display = 'block';
    } else {
        commentField.style.display = 'none';
        commentField.querySelector('textarea').value = '';
    }
}
</script>
@endsection
