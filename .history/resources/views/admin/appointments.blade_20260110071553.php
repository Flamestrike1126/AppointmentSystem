@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
    /* Professional Dashboard Styling */
    .appointment-card { background: #1e293b; border-radius: 12px; padding: 20px; color: #f8fafc; }
    
    /* Filters */
    .filters-wrapper { display: flex; gap: 10px; margin-bottom: 25px; }
    .filter-btn { 
        padding: 8px 20px; border-radius: 8px; font-size: 14px; 
        background: #334155; color: #94a3b8; border: none; text-decoration: none; 
    }
    .filter-btn.active { background: #3b82f6; color: white; }

    /* Table */
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0 15px; }
    .custom-table th { color: #94a3b8; font-size: 12px; text-transform: uppercase; padding: 0 15px; border: none; }
    .custom-table tr { background: #0f172a; transition: 0.3s; }
    .custom-table td { padding: 20px 15px; border: none; }
    .custom-table tr td:first-child { border-radius: 12px 0 0 12px; }
    .custom-table tr td:last-child { border-radius: 0 12px 12px 0; }

    /* Action Icons */
    .action-group { display: flex; gap: 8px; justify-content: flex-end; }
    .btn-icon { 
        width: 36px; height: 36px; border-radius: 8px; display: flex; 
        align-items: center; justify-content: center; background: #334155; 
        color: #f8fafc; border: none; transition: 0.2s;
    }
    .btn-icon:hover { background: #3b82f6; }

    /* Modal Styling (The Pop-up) */
    .modal-content { background: #1e293b; color: white; border: 1px solid #334155; }
    .modal-header { border-bottom: 1px solid #334155; }
    .modal-footer { border-top: 1px solid #334155; }
    .form-select, .form-control { background: #0f172a; border: 1px solid #334155; color: white; }
    .form-select:focus { background: #0f172a; color: white; border-color: #3b82f6; box-shadow: none; }
</style>

<div class="container py-4">
    <h2 class="mb-4 fw-bold">Upcoming Appointments</h2>

    <div class="filters-wrapper">
        <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'active' : '' }}">Today</a>
        <a href="?range=this_week" class="filter-btn {{ request('range') == 'this_week' ? 'active' : '' }}">This Week</a>
        <a href="?range=all" class="filter-btn {{ !request('range') || request('range') == 'all' ? 'active' : '' }}">All Upcoming</a>
    </div>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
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
                        <div class="fw-bold">{{ $app->client_name ?? $app->user_name }}</div>
                        <div class="small text-muted">{{ $app->email ?? $app->user_email }}</div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $app->service_id ?? 'S006' }}</span></td>
                    <td>
                        <div>{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</div>
                        <div class="small text-muted">{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</div>
                    </td>
                    <td>
                        <span class="badge bg-primary text-uppercase">{{ $app->status }}</span>
                    </td>
                    <td>
                        <div class="action-group">
                            <button class="btn-icon" title="Remind"><i class="fas fa-bell"></i></button>
                            <button class="btn-icon" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($appointments as $app)
<div class="modal fade" id="statusModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ url('admin/appointments/' . $app->id . '/status') }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Update Appointment Status</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Change Status To:</label>
                        <select name="status" class="form-select">
                            <option value="approved" {{ $app->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="declined" {{ $app->status == 'declined' ? 'selected' : '' }}>Declined</option>
                            <option value="done" {{ $app->status == 'done' ? 'selected' : '' }}>Done</option>
                            <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection