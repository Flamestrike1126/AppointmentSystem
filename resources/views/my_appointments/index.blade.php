<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Appointments') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-medium mb-4">Your Appointments</h3>

                @if($appointments->isEmpty())
                    <p class="text-gray-500">You currently have no appointments.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table table-bordered w-full text-sm text-center align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Services</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($appointment->Time)->format('h:i A') }}</td>
                                        <td>
                                            @foreach(json_decode($appointment->services, true) ?? [] as $item)
                                                <div>{{ $item }}</div>
                                            @endforeach
                                        </td>
                                        <td>
                                            <span class="badge
                                                @if($appointment->status === 'approved') bg-success
                                                @elseif($appointment->status === 'pending') bg-warning text-dark
                                                @elseif($appointment->status === 'cancelled') bg-secondary
                                                @elseif($appointment->status === 'reschedule_requested') bg-info text-dark
                                                @else bg-danger
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(in_array($appointment->status, ['pending', 'approved']))
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-primary btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#reschedModal"
                                                        data-id="{{ $appointment->id }}"
                                                        data-date="{{ $appointment->date }}"
                                                        data-time="{{ $appointment->Time }}">
                                                        Reschedule
                                                    </button>

                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#cancelModal"
                                                        data-id="{{ $appointment->id }}">
                                                        Cancel
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <!-- ================= CONFIRM CANCEL MODAL ================= -->
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4 text-center">

                <div class="mb-3">
                    <div style="
                        width: 80px;
                        height: 80px;
                        border-radius: 50%;
                        background: #f8d7da;
                        color: #842029;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 36px;
                        margin: 0 auto;">
                        !
                    </div>
                </div>

                <h5 class="fw-bold">Cancel Appointment</h5>
                <p class="text-muted">Are you sure you want to cancel this appointment?</p>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        No
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmCancelBtn">
                        Yes, Cancel
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- ================= REASON MODAL ================= -->
    <div class="modal fade" id="reasonModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4">

                <h5 class="fw-bold text-center mb-3">Cancellation Reason</h5>

                <form method="POST" id="reasonForm">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Reason</label>
                        <select class="form-select" name="reason" required>
                            <option value="">-- Select Reason --</option>
                            <option value="Change of appointment date or time">Change of appointment date or time</option>
                            <option value="Personal or family matter">Personal or family matter</option>
                            <option value="Transportation difficulty">Transportation difficulty</option>
                            <option value="Service no longer needed">Service no longer needed</option>
                            <option value="Found an alternative provider">Found an alternative provider</option>
                            <option value="Other">Other (please specify below)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Additional Notes (Optional)</label>
                        <textarea
                            class="form-control"
                            name="notes"
                            rows="3"
                            placeholder="You may provide additional details here..."></textarea>
                    </div>

                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Back
                        </button>
                        <button type="submit" class="btn btn-danger">
                            Confirm Cancellation
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- ================= RESCHEDULE MODAL ================= -->
    <div class="modal fade" id="reschedModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4">

                <h5 class="fw-bold text-center mb-3">Request Reschedule</h5>

                <div class="alert alert-info small">
                    Current schedule:
                    <span class="fw-semibold" id="currentScheduleText"></span>
                </div>

                <form method="POST" id="reschedForm" action="">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="appointment_id" id="reschedAppointmentId">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Date</label>
                        <input type="date" name="reschedule_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Time</label>
                        <input type="time" name="reschedule_time" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Reason</label>
                        <select class="form-select" name="reason" required>
                            <option value="">-- Select Reason --</option>
                            <option value="Change of availability">Change of availability</option>
                            <option value="Work / School conflict">Work / School conflict</option>
                            <option value="Transportation difficulty">Transportation difficulty</option>
                            <option value="Health / emergency">Health / emergency</option>
                            <option value="Other">Other (please specify below)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Additional Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="3"
                                  placeholder="Add details if needed..."></textarea>
                    </div>

                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Submit Reschedule Request
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- ================= SCRIPT (Cancel + Reschedule) ================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ---------- CANCEL ----------
            let selectedAppointmentId = null;

            const cancelModal = document.getElementById('cancelModal');
            const reasonModal = document.getElementById('reasonModal');
            const confirmCancelBtn = document.getElementById('confirmCancelBtn');
            const reasonForm = document.getElementById('reasonForm');

            cancelModal.addEventListener('show.bs.modal', function (event) {
                selectedAppointmentId = event.relatedTarget.getAttribute('data-id');
            });

            confirmCancelBtn.addEventListener('click', function () {
                bootstrap.Modal.getInstance(cancelModal).hide();

                // ✅ your cancel route
                reasonForm.action = `/my_appointments/${selectedAppointmentId}/cancel`;

                new bootstrap.Modal(reasonModal).show();
            });

            // ---------- RESCHEDULE ----------
            const reschedModal = document.getElementById('reschedModal');
            const reschedForm = document.getElementById('reschedForm');
            const reschedAppointmentId = document.getElementById('reschedAppointmentId');
            const currentScheduleText = document.getElementById('currentScheduleText');


           reschedModal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;

    const id = btn.getAttribute('data-id');
    reschedAppointmentId.value = id;

    // ✅ This now matches your route
    reschedForm.action = `/my_appointments/${id}/reschedule`;

    const curDate = btn.getAttribute('data-date');
    const curTime = btn.getAttribute('data-time');
    currentScheduleText.textContent = `${curDate} @ ${curTime}`;
});

        });
    </script>

</x-app-layout>
