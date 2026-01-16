@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
.icon-btn {
    width: 32px !important; height: 32px !important; padding: 0 !important; 
    border-radius: 6px !important; display: flex !important; align-items: center !important; 
    justify-content: center !important; font-size: 16px !important; border: none !important;
}
.icon-btn-primary { background: #0d6efd !important; color: white !important; }
.icon-btn-outline { background: transparent !important; border: 1px solid #0d6efd !important; color: #0d6efd !important; }
.icon-btn-outline:hover { background: #0d6efd !important; color: white !important; }

.status-pill { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.status-approved { background: #dbeafe; color: #1e40af; }
.status-declined { background: #fee2e2; color: #dc2626; }
.status-done { background: #d1fae5; color: #16a34a; }
.status-cancelled { background: #fee2e2; color: #dc2626; }

.service-badge { 
    background: #dbeafe !important; color: #1e40af !important; padding: 2px 8px !important; 
    border-radius: 12px !important; font-size: 11px !important; margin-right: 4px;
}

.filters-wrapper { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
.filter-btn { 
    background: #f3f4f6; border: 1px solid #d1d5db; padding: 8px 16px; border-radius: 20px; 
    font-size: 13px; color: #374151; text-decoration: none;
}
.filter-btn:hover { background: #e5e7eb; }
.filter-active { background: #3b82f6 !important; color: white !important; }
</style>

<div class="container py-4">
    <h1 class="mb-4">Upcoming Appointments</h1>

    <div class="filters-wrapper mb-4">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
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
                    <td><span class="status-pill status-{{ $app->status }}">{{ ucfirst($app->status) }}</span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn icon-btn icon-btn-primary" onclick="sendReminder({{ $app->id }})" title="Send Reminder">
                                🔔
                            </button>
                            <!-- THIS BUTTON OPENS POPUP -->
                            <button class="btn icon-btn icon-btn-outline status-btn" 
                                    data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" 
                                    title="Update Status">
                                ✏️
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4">No upcoming appointments</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- POPUP MODALS --}}
@foreach($appointments as $app)
<div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-labelledby="statusModalLabel{{ $app->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/admin/appointments/{{ $app->id }}/status" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel{{ $app->id }}">Update Appointment Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">Select Status...</option>
                            <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                            <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                            <option value="did not attend" {{ $app->status == 'did not attend' ? 'selected' : '' }}>Did Not Attend</option>
                            <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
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
@endforeach

<script>
function sendReminder(id) {
    if(confirm('Send reminder SMS to client?')) {
        fetch(`/admin/appointments/${id}/reminder`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) alert('✅ Reminder sent!');
            else alert('❌ Error: ' + (data.error || 'Unknown error'));
        })
        .catch(() => alert('❌ Network error'));
    }
}
</script>
@endsection
