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
                                <button class="btn icon-btn icon-btn-outline" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" title="Update Status">
                                    ✏️
                                </button>
                            </div>

                            <!-- ✅ NEW STATUS MODAL WITH COMMENT FIELD -->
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
                                                <!-- Status Dropdown -->
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select" required onchange="toggleCommentField(this, {{ $app->id }})">
                                                        <option value="">Select Status...</option>
                                                        <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                        <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                                        <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                                        <option value="did not attend" {{ $app->status == 'did not attend' ? 'selected' : '' }}>Did Not Attend</option>
                                                        <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    </select>
                                                </div>

                                                <!-- ✅ COMMENT FIELD - ONLY SHOWS FOR DECLINED -->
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

    // ✅ SHOW/HIDE COMMENT FIELD BASED ON STATUS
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
    @extends('admin.layouts.app')

    @section('title', 'Upcoming Appointments')

    @section('content')
    <style>
        .filters-wrapper { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-btn { 
            background: #fff; border: 1px solid #d1d5db; padding: 8px 16px; border-radius: 12px; 
            font-size: 13px; color: #374151; transition: all 0.2s; text-decoration: none;
        }
        .filter-active { background: #6366f1; color: #fff; border-color: #6366f1; }

        .status-pill { padding: 5px 10px; border-radius: 9999px; font-weight: 600; font-size: 12px; display: inline-block; }
        .status-approved { background: #dbeafe; color: #1e40af; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-declined { background: #fee2e2; color: #991b1b; }

        .appointment-table-card { background: white; border-radius: 15px; border: 1px solid #e2e8f0; overflow: hidden; }
        .table th { background: #f8fafc; padding: 12px 16px; font-size: 11px; text-transform: uppercase; color: #64748b; }
        .table td { padding: 16px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        /* The "Update" Button Style */
        .btn-update-status {
            background: #6366f1;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-top: 8px;
        }
        .btn-update-status:hover { background: #4f46e5; }
    </style>

    <div class="container py-6">
        <h1 class="mb-4 text-2xl font-bold">Upcoming Appointments</h1>

        <div class="filters-wrapper mb-4">
            <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
            <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'filter-active' : '' }}">This Week</a>
            <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'filter-active' : '' }}">All Upcoming</a>
        </div>

        <div class="appointment-table-card">
            <table class="table w-full text-left">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Schedule</th>
                        <th>Current Status</th>
                        <th style="min-width: 220px;">Update Action</th>
                        <th>Remind</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $app)
                    <tr>
                        <td>
                            <div class="font-bold">{{ $app->client_name ?? $app->user_name }}</div>
                            <div class="text-xs text-slate-500">{{ $app->phone_number ?? $app->user_phone }}</div>
                        </td>
                        <td>
                            <div class="font-semibold">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                            <div class="text-xs text-indigo-600">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                        </td>
                        <td>
                            <span class="status-pill 
                                @if(in_array($app->status, ['approved', 'confirmed'])) status-approved 
                                @elseif($app->status == 'declined' || $app->status == 'cancelled') status-declined
                                @else status-pending @endif">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        
                        <td>
                            <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="w-full p-2 border rounded-lg text-sm mb-1" onchange="toggleReason({{ $app->id }}, this.value)">
                                    <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                                    <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                                    <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                
                                <div id="reason_{{ $app->id }}" style="display: {{ $app->status == 'declined' ? 'block' : 'none' }};">
                                    <textarea name="admin_comment" class="w-full p-2 border rounded-lg text-xs mt-1" placeholder="Reason for declining...">{{ $app->admin_comment }}</textarea>
                                </div>

                                <button type="submit" class="btn-update-status">
                                    Update Status
                                </button>
                            </form>
                        </td>

                        <td class="text-center">
                            <button class="text-indigo-600 hover:text-indigo-900" onclick="sendReminder({{ $app->id }})">
                                <i class="fas fa-bell"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-10 text-slate-400">No appointments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function toggleReason(id, status) {
        const box = document.getElementById('reason_' + id);
        box.style.display = (status === 'declined') ? 'block' : 'none';
    }

    function sendReminder(appointmentId) {
        if (confirm('Send reminder SMS to this client?')) {
            fetch(`{{ url('admin/appointments') }}/${appointmentId}/reminder`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
            })
            .then(response => response.json())
            .then(data => alert(data.success ? '✅ Sent!' : '❌ Error: ' + data.error));
        }
    }
    </script>
    @endsection