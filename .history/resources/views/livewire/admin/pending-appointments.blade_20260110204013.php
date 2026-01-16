    <div>
        <h2 class="mb-3">Pending Appointments</h2>

        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->user_name }}</td>
                        <td>{{ $appointment->user_email }}</td>
                        <td>{{ $appointment->user_phone }}</td>
                        <td>{{ $appointment->date }}</td>
                        <td>{{ $appointment->Time }}</td>
                        <td>{{ $appointment->services }}</td>
                        <td>
                            <button
                                wire:click="approve({{ $appointment->id }})"
                                class="btn btn-sm btn-success">
                                Approve
                            </button>

                            <button
                                wire:click="openDecline({{ $appointment->id }})"
                                class="btn btn-sm btn-danger">
                                Decline
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            No pending appointments.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
