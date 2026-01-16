@extends('admin.layouts.app')

@section('title', 'Appointment History')

@section('content')
<div class="card shadow-sm border-0">

    <div class="card-header bg-white border-bottom">
        <h4 class="mb-0 fw-bold text-dark">
            Appointment History
        </h4>
        <small class="text-muted">
            Completed, cancelled, and no-show appointments
        </small>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Client Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Services</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($historyAppointments as $appointment)
                    <tr>
                        <td>
                            <strong>{{ $appointment->client_name }}</strong><br>
                            <small class="text-muted">{{ $appointment->email }}</small>
                        </td>

                        <td>{{ $appointment->date }}</td>

                        <td>{{ $appointment->Time }}</td>

                        <td>
                            {{ $appointment->services }}
                        </td>

                        <td>
                            @php
                                $statusClass = match($appointment->status) {
                                    'completed' => 'success',
                                    'cancelled' => 'danger',
                                    'did not attend' => 'secondary',
                                    default => 'primary'
                                };
                            @endphp

                            <span class="badge bg-{{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                            </span>
                        </td>

                        <td>
                            {{ $appointment->updated_at->format('M d, Y h:i A') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No appointment history found.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
