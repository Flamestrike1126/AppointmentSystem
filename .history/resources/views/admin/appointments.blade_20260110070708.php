@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* Modern Background and Container */
    .content-wrapper { background: #f4f7f6; min-height: 100vh; padding-top: 2rem; }
    
    /* Card Styling */
    .appointment-card {
        background: white;
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    /* Filter Chips */
    .filters-wrapper { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 25px; }
    .filter-btn { 
        padding: 8px 20px; 
        border-radius: 50px; 
        font-size: 14px; 
        font-weight: 500;
        background: white; 
        border: 1px solid #e5e7eb; 
        color: #4b5563; 
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .filter-btn:hover { background: #f3f4f6; border-color: #d1d5db; color: #111827; }
    .filter-active { background: #4f46e5 !important; color: white !important; border-color: #4f46e5 !important; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3); }

    /* Table Enhancements */
    .table { margin-bottom: 0; }
    .table thead th { 
        background: #f8fafc; 
        text-transform: uppercase; 
        font-size: 11px; 
        letter-spacing: 0.05em; 
        font-weight: 700; 
        color: #64748b; 
        border-top: none; 
        padding: 15px;
    }
    .table td { padding: 15px; vertical-align: middle; color: #334155; border-color: #f1f5f9; }

    /* Modern Status Pills */
    .status-pill { 
        padding: 4px 12px; 
        border-radius: 6px; 
        font-weight: 600; 
        font-size: 12px; 
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-completed, .status-done { background: #ecfdf5; color: #059669; }
    .status-no-show, .status-did-not-attend { background: #fffbeb; color: #d97706; }
    .status-cancelled, .status-declined { background: #fef2f2; color: #dc2626; }
    .status-approved, .status-confirmed { background: #eff6ff; color: #2563eb; }
    .status-pending { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

    /* Service Tags */
    .service-badge {
        background: #f1f5f9;
        color: #475569;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        margin: 2px;
        display: inline-block;
    }

    /* Action Buttons */
    .action-btn {
        height: 36px;
        width: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
        background: white;
    }
    .btn-remind { color: #4f46e5; }
    .btn-remind:hover { background: #4f46e5; color: white; border-color: #4f46e5; }
    .btn-edit { color: #64748b; }
    .btn-edit:hover { background: #64748b; color: white; }

    .client-info .name { font-weight: 700; color: #1e293b; display: block; }
    .client-info .sub { font-size: 12px; color: #94a3b8; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark m-0">Upcoming Appointments</h2>
        <span class="badge bg-primary rounded-pill">{{ $appointments->count() }} Total</span>
    </div>

    <div class="filters-wrapper">
        @php $ranges = ['today' => 'Today', 'this_week' => 'This Week', 'next_week' => 'Next Week', 'this_month' => 'This Month', 'all' => 'All Upcoming']; @endphp
        @foreach($ranges as $key => $label)
            <a href="?range={{ $key }}" class="filter-btn {{ (request('range') == $key || ($key == 'all' && !request('range'))) ? 'filter-active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="appointment-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Client Details</th>
                        <th>Services</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $app)
                    <tr>
                        <td>
                            <div class="client-info">
                                <span class="name">{{ $app->client_name ?? $app->user_name }}</span>
                                <span class="sub"><i class="far fa-envelope me-1"></i>{{ $app->email ?? $app->user_email }}</span><br>
                                <span class="sub"><i class="fas fa-phone me-1"></i>{{ $app->phone_number ?? $app->user_phone }}</span>
                            </div>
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
                            <span class="status-pill
                                @if(in_array($app->status, ['completed', 'done'])) status-completed
                                @elseif(str_contains($app->status, 'no-show') || $app->status == 'did not attend') status-no-show
                                @elseif(in_array($app->status, ['cancelled', 'declined'])) status-cancelled
                                @elseif(in_array($app->status, ['approved', 'confirmed'])) status-approved
                                @else status-pending
                                @endif">
                                ● {{ ucfirst(str_replace(['-', '_', 'did not attend'], ' ', $app->status)) }}
                            </span>
                            @if($app->admin_comment)
                                <div class="mt-1 small text-muted" style="max-width: 150px; line-height: 1.2;">
                                    <i class="fas fa-comment-dots me-1"></i>{{ Str::limit($app->admin_comment, 40) }}
                                </div>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="action-btn btn-remind" onclick="sendReminder({{ $app->id }})" title="Send SMS Reminder">
                                    <i class="fas fa-bell"></i>
                                </button>
                                <button class="action-btn btn-edit" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}">
                                    <i class="fas fa-pen"></i>
                                </button>
                            </div>

                            <div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form class="text-start" action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-light">
                                                <h6 class="modal-title fw-bold">Update Appointment</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Set Status</label>
                                                    <select name="status" class="form-select border-2" required onchange="toggleCommentField(this, {{ $app->id }})">
                                                        <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approve Appointment</option>
                                                        <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Decline / Reject</option>
                                                        <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Mark as Done</option>
                                                        <option value="did not attend" {{ $app->status == 'did not attend' ? 'selected' : '' }}>No Show</option>
                                                        <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancel</option>
                                                    </select>
                                                </div>

                                                <div id="commentField{{ $app->id }}" style="display: {{ $app->status == 'declined' ? 'block' : 'none' }};">
                                                    <label class="form-label fw-semibold">Note to Client</label>
                                                    <textarea name="admin_comment" class="form-control" rows="3" placeholder="Reason for rejection...">{{ $app->admin_comment }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-0">
                                                <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">Close</button>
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
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 d-block opacity-20"></i>
                            No upcoming appointments found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Improved sendReminder with better feedback
function sendReminder(appointmentId) {
    if (confirm('Send reminder SMS to this client?')) {
        const btn = event.currentTarget;
        const originalHtml = btn.innerHTML;
        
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
                btn.classList.replace('btn-remind', 'btn-success');
                btn.innerHTML = '<i class="fas fa-check"></i>';
            } else {
                alert('Error: ' + data.error);
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error(error);
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
    }
}

function toggleCommentField(select, id) {
    const field = document.getElementById(`commentField${id}`);
    field.style.display = (select.value === 'declined') ? 'block' : 'none';
}
</script>
@endsection