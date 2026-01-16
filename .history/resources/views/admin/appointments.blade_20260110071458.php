@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* Clean, Professional Table Styles */
    .filters-wrapper { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
    .filter-btn { 
        background: #f9fafb; border: 1px solid #d1d5db; padding: 8px 16px; 
        border-radius: 9999px; font-size: 13px; color: #374151; 
        transition: all 0.2s; text-decoration: none;
    }
    .filter-active { background: #3b82f6; color: #fff; border-color: #3b82f6; }

    .status-pill { padding: 5px 12px; border-radius: 9999px; font-weight: 600; font-size: 12px; display: inline-block; }
    .status-completed { background: #d1fae5; color: #065f46; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }
    .status-approved { background: #dbeafe; color: #1e40af; }
    .status-pending { background: #fef3c7; color: #92400e; }

    .service-badge { background: #f3f4f6; color: #374151; padding: 2px 8px; border-radius: 4px; font-size: 11px; margin-right: 4px; }

    /* Action Buttons */
    .icon-btn {
        width: 34px; height: 34px; border-radius: 8px; display: flex; 
        align-items: center; justify-content: center; border: 1px solid #e5e7eb;
        background: white; color: #4b5563; transition: 0.2s;
    }
    .icon-btn:hover { background: #f9fafb; border-color: #3b82f6; color: #3b82f6; }
    .btn-bell:hover { color: #f59e0b; border-color: #f59e0b; }
</style>

<div class="container py-6">
    <h1 class="mb-4 text-2xl font-bold">Upcoming Appointments</h1>

    <div class="filters-wrapper">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Client</th>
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
                            <div class="fw-bold text-dark">{{ $app->client_name ?? $app->user_name }}</div>
                            <div class="text-muted small">{{ $app->email ?? $app->user_email }}</div>
                        </td>
                        <td>
                            @php $services = json_decode($app->services, true) ?? []; @endphp
                            @foreach($services as $s) <span class="service-badge">{{ $s }}</span> @endforeach
                        </td>
                        <td>
                            <div>{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                            <div class="text-muted small">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                        </td>
                        <td>
                            <span class="status-pill status-{{ $app->status == 'done' ? 'completed' : ($app->status ?: 'pending') }}">
                                {{ ucfirst($app->status ?: 'pending') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="icon-btn btn-bell" onclick="sendReminder({{ $app->id }}, this)" title="Remind Client">
                                    <i class="fas fa-bell"></i>
                                </button>
                                <button class="icon-btn" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" title="Update Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>

                            <div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start">
                                        <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Appointment Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Change Status To:</label>
                                                    <select name="status" class="form-select" required onchange="toggleCommentField(this, {{ $app->id }})">
                                                        <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                        <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                                        <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                                        <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    </select>
                                                </div>
                                                <div id="commentField{{ $app->id }}" style="display: {{ $app->status == 'declined' ? 'block' : 'none' }};">
                                                    <label class="form-label">Note for Client</label>
                                                    <textarea name="admin_comment" class="form-control" rows="3">{{ $app->admin_comment }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">No appointments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleCommentField(select, id) {
    const field = document.getElementById(`commentField${id}`);
    field.style.display = (select.value === 'declined') ? 'block' : 'none';
}

function sendReminder(id, btn) {
    if (!confirm('Send SMS reminder?')) return;
    const icon = btn.querySelector('i');
    icon.className = 'fas fa-spinner fa-spin';
    
    fetch(`{{ url('admin/appointments') }}/${id}/reminder`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        } else {
            alert(data.error);
            icon.className = 'fas fa-bell';
        }
    });
}
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection