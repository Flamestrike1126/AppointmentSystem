@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
.filters-wrapper { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
.filter-btn { 
    background: #f9fafb; border: 1px solid #d1d5db; padding: 8px 16px; 
    border-radius: 9999px; font-size: 13px; color: #374151; transition: all 0.2s; 
    text-decoration: none; white-space: nowrap;
}
.filter-btn:hover { background: #e5e7eb; }
.filter-active { background: #3b82f6; color: #fff; border-color: #3b82f6; }

.status-pill { padding: 5px 10px; border-radius: 9999px; font-weight: 600; font-size: 13px; display: inline-block; }
.status-completed { background: #d1fae5; color: #065f46; }
.status-no-show { background: #fef3c7; color: #78350f; }
.status-cancelled { background: #fee2e2; color: #991b1b; }
.status-approved { background: #dbeafe; color: #1e40af; }
.status-declined { background: #fee2e2; color: #991b1b; }
.status-done { background: #d1fae5; color: #065f46; }
.status-did-not-attend { background: #fef3c7; color: #78350f; }

.service-badge {
    background: #dbeafe !important; color: #1e40af !important; padding: 4px 10px !important; 
    border-radius: 16px !important; font-size: 12px !important; font-weight: 500 !important;
    margin-right: 4px !important; margin-bottom: 2px !important;
}

.icon-btn {
    width: 32px !important; height: 32px !important; padding: 0 !important; border-radius: 6px !important;
    display: flex !important; align-items: center !important; justify-content: center !important;
    font-size: 16px !important; border: none !important;
}
.icon-btn-primary { background: #0d6efd !important; color: white !important; }
.icon-btn-outline { background: transparent !important; border: 1px solid #0d6efd !important; color: #0d6efd !important; }
.icon-btn-outline:hover { background: #0d6efd !important; color: white !important; }
</style>

<div class="container py-6">
    <h1 class="mb-4 text-2xl font-bold">Upcoming Appointments</h1>

    <!-- Filters -->
    <div class="filters-wrapper mb-4">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All</a>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table table-striped">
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
                    <td>{{ $app->client_name ?? $app->user_name }}</td>
                    <td>{{ $app->email ?? $app->user_email }}</td>
                    <td>{{ $app->phone_number ?? $app->user_phone }}</td>
                    <td>
                        @php $services = json_decode($app->services, true) ?? []; @endphp
                        @forelse($services as $service)
                            <span class="service-badge">{{ $service }}</span>
                        @empty
                            <span class="text-muted">No services</span>
                        @endforelse
                    </td>
                    <td>{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</td>
                    <td>
                        <span class="status-pill 
                            @if($app->status == 'approved') status-approved
                            @elseif($app->status == 'declined') status-declined
                            @elseif($app->status == 'done') status-done
                            @elseif($app->status == 'did not attend') status-did-not-attend
                            @elseif($app->status == 'cancelled') status-cancelled
                            @else status-pending @endif">
                            {{ ucfirst(str_replace(['-', '_'], ' ', $app->status)) }}
                        </span>
                    </td>
                    <td>
                        <!-- 🔔 REMINDER + ✏️ UPDATE STATUS -->
                        <div class="d-flex gap-1">
                            <button class="btn icon-btn icon-btn-primary" onclick="sendReminder({{ $app->id }})" title="Remind">
                                🔔
                            </button>
                            <button class="btn icon-btn icon-btn-outline" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#statusModal{{ $app->id }}" 
                                    title="Update Status">
                                ✏️
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">No appointments</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ✅ POPUPS - YOUR EXACT LAYOUT -->
@foreach($appointments as $app)
<div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-labelledby="statusModalLabel{{ $app->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/admin/appointments/{{ $app->id }}/status" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel{{ $app->id }}">Update Appointment Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select" required onchange="toggleComment(this, {{ $app->id }})">
                            <option value="">Select Status...</option>
                            <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                            <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                            <option value="did not attend" {{ $app->status == 'did not attend' ? 'selected' : '' }}>Did Not Attend</option>
                            <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3" id="comment{{ $app->id }}" style="display: none;">
                        <label class="form-label">Reason (Optional)</label>
                        <textarea name="admin_comment" class="form-control" rows="3" maxlength="255">{{ $app->admin_comment }}</textarea>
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
    if(confirm('Send reminder SMS?')) {
        fetch(`/admin/appointments/${id}/reminder`, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')}
        }).then(r=>r.json()).then(d=>alert(d.success?'✅ Sent!':'❌ Error'));
    }
}

function toggleComment(select, id) {
    const comment = document.getElementById('comment'+id);
    if(select.value === 'declined') {
        comment.style.display = 'block';
    } else {
        comment.style.display = 'none';
    }
}
</script>
@endsection
