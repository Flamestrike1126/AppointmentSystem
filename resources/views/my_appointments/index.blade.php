<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Appointments') }}
        </h2>
    </x-slot>

    <div class="p-4 p-lg-5">
        <h3 class="text-lg font-medium mb-4">Your Appointments</h3>
        <style>
            #appointmentsTable {
                width: 100%;
                table-layout: auto;
            }
            #appointmentsTable td {
                vertical-align: middle;
            }
            #appointmentsTable td.decision-cell {
                white-space: normal;
                word-break: break-word;
                line-height: 1.35;
            }
            .resched-modal {
                border: 1px solid #dbe5f1;
                border-radius: 18px;
                overflow: hidden;
            }
            .resched-modal .modal-header {
                border-bottom: 1px solid #e5edf6;
                padding: 16px 18px;
                background: linear-gradient(180deg, #f8fbff 0%, #f2f7ff 100%);
            }
            .resched-modal .modal-title {
                font-weight: 700;
                color: #1f2a44;
            }
            .resched-modal .modal-body {
                padding: 18px;
                background: #ffffff;
            }
            .resched-current-card {
                border: 1px solid #cde6f7;
                background: #eaf7ff;
                border-radius: 12px;
                padding: 12px 14px;
                font-size: 14px;
                color: #0c4a6e;
            }
            .resched-admin-note {
                display: none;
                margin-top: 10px;
                border: 1px solid #fde68a;
                background: #fffbeb;
                color: #92400e;
                border-radius: 12px;
                padding: 10px 12px;
                font-size: 13px;
                line-height: 1.4;
            }
            .resched-modal .form-label {
                font-weight: 600;
                color: #334155;
                margin-bottom: 6px;
            }
            .resched-modal .form-control,
            .resched-modal .form-select {
                border-radius: 10px;
                border-color: #cfd8e3;
                padding: 10px 12px;
            }
            .resched-modal .form-control:focus,
            .resched-modal .form-select:focus {
                border-color: #7aa7ff;
                box-shadow: 0 0 0 .2rem rgba(59, 130, 246, .14);
            }
            .resched-modal .modal-footer {
                border-top: 1px solid #e5edf6;
                padding: 14px 18px;
                background: #fbfdff;
            }
            @media (max-width: 767.98px) {
                #appointmentsTable thead {
                    display: none;
                }
                #appointmentsTable,
                #appointmentsTable tbody,
                #appointmentsTable tr,
                #appointmentsTable td {
                    display: block;
                    width: 100%;
                }
                #appointmentsTable tr {
                    border: 1px solid #e5e7eb;
                    border-radius: 12px;
                    margin-bottom: 12px;
                    background: #fff;
                    overflow: hidden;
                }
                #appointmentsTable td {
                    border: 0;
                    border-bottom: 1px solid #f1f5f9;
                    padding: 10px 12px;
                    text-align: left !important;
                }
                #appointmentsTable td:last-child {
                    border-bottom: 0;
                }
                #appointmentsTable td::before {
                    content: attr(data-label);
                    display: block;
                    font-size: 12px;
                    font-weight: 700;
                    color: #64748b;
                    text-transform: uppercase;
                    letter-spacing: .03em;
                    margin-bottom: 6px;
                }
                #appointmentsTable .appointment-actions {
                    justify-content: flex-start !important;
                    gap: .5rem !important;
                }
                #appointmentsTable .appointment-actions .btn,
                #appointmentsTable .appointment-actions form {
                    width: 100%;
                }
                #appointmentsTable .appointment-actions .btn {
                    text-align: center;
                }
            }
        </style>

        @if (session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif

        @if($appointments->isEmpty())
            <p class="text-gray-500">You currently have no appointments.</p>
        @else
            <div class="w-100">
                <table id="appointmentsTable" class="table table-bordered w-100 text-sm text-center align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Action</th>
                                    <th>Decision</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                    @php
                                        $status = $appointment->status;
                                        $declineType = $appointment->decline_type ?? null;
                                        $paymentStatus = $appointment->payment_status ?? null;
                                        $isPaid = in_array($paymentStatus, ['paid', 'verified'], true);
                                        $isClinicFaultDecline = ($status === 'declined' && $declineType === 'clinic_fault');
                                        $isAdminRequestedReschedule = $status === 'reschedule_requested'
                                            && (empty($appointment->reschedule_date) || empty($appointment->reschedule_time));

                                        $scheduleAt = null;
                                        if (!empty($appointment->date) && !empty($appointment->Time)) {
                                            try {
                                                $scheduleAt = \Carbon\Carbon::parse($appointment->date.' '.$appointment->Time);
                                            } catch (\Throwable $e) {
                                                $scheduleAt = null;
                                            }
                                        }
                                        $isLateCancel = $scheduleAt ? now()->gt($scheduleAt->copy()->subHours(24)) : false;
                                        $hasUsedReschedule = !is_null($appointment->reschedule_requested_at);

                                        $refundClaimCode = null;
                                        $canShowClaimCode = in_array($paymentStatus, ['refund_for_claim', 'refund_claim_expired', 'refunded'], true);
                                        if ($canShowClaimCode && !empty($appointment->admin_comment) && preg_match('/REFUND_CODE:([A-Z0-9-]+)/', $appointment->admin_comment, $m)) {
                                            $refundClaimCode = $m[1] ?? null;
                                        }

                                        $canResched = in_array($status, ['pending', 'approved'])
                                            || (
                                                $isClinicFaultDecline
                                                && $isPaid
                                                && is_null($appointment->refunded_at)
                                            )
                                            || (
                                                $status === 'cancelled'
                                                && $declineType === 'clinic_fault'
                                                && $isPaid
                                                && is_null($appointment->refunded_at)
                                            )
                                            || $isAdminRequestedReschedule;
                                        $canCancel = in_array($status, ['pending', 'approved'], true)
                                            || $isAdminRequestedReschedule;
                                        $canRequestRefund = $isPaid
                                            && is_null($appointment->refunded_at)
                                            && (
                                                $isClinicFaultDecline
                                                || ($status === 'cancelled' && $declineType === 'clinic_fault')
                                                || ($status === 'cancelled' && !$isLateCancel && !$hasUsedReschedule)
                                            );
                                        $canResumePayment = in_array($status, ['pending', 'reschedule_requested'], true)
                                            && in_array($paymentStatus, ['unpaid', 'pending_payment', 'pending_verification'], true);
                                        $hasActionControl = $canResched || $canCancel || $canRequestRefund || $canResumePayment || !empty($refundClaimCode);
                                    @endphp
                                    <tr>
                                        <td data-label="Date">{{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}</td>
                                        <td data-label="Time">{{ \Carbon\Carbon::parse($appointment->Time)->format('h:i A') }}</td>
                                        <td data-label="Status">
                                            <span class="badge
                                                @if($status === 'approved') bg-success
                                                @elseif($status === 'pending') bg-warning text-dark
                                                @elseif($status === 'cancelled') bg-secondary
                                                @elseif($status === 'reschedule_requested') bg-info text-dark
                                                @elseif($status === 'declined' && $declineType === 'clinic_fault') bg-info text-dark
                                                @else bg-danger
                                                @endif">
                                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                                            </span>
                                        </td>
                                        <td data-label="Payment">
                                            @if(in_array($paymentStatus, ['paid', 'verified']))
                                                <span class="badge bg-success">Paid</span>
                                                <div class="small text-muted">
                                                    {{ $appointment->paid_at ? \Carbon\Carbon::parse($appointment->paid_at)->format('M d, Y') : '' }}
                                                </div>
                                            @elseif($paymentStatus === 'pending' || $paymentStatus === 'pending_payment')
                                                <span class="badge bg-warning text-dark">Pending Payment</span>
                                            @elseif($paymentStatus === 'unpaid')
                                                <span class="badge bg-danger">Unpaid</span>
                                            @elseif($paymentStatus === 'refunded')
                                                <span class="badge bg-info text-dark">Refunded</span>
                                                <div class="small text-muted">
                                                    {{ $appointment->refunded_at ? \Carbon\Carbon::parse($appointment->refunded_at)->format('M d, Y') : '' }}
                                                </div>
                                            @elseif($paymentStatus === 'refund_for_claim')
                                                <span class="badge bg-warning text-dark">
                                                    Refund Approved<br>(In-Clinic-Claim)
                                                </span>
                                            @elseif($paymentStatus === 'refund_claim_expired')
                                                <span class="badge bg-danger">Refund Claim Expired</span>
                                            @else
                                                <span class="badge bg-secondary">N/A</span>
                                            @endif
                                        </td>
                                        <td data-label="Action">
                                            <div class="d-flex gap-2 justify-content-center flex-wrap appointment-actions">
                                                @if($canResched && !$canResumePayment)
                                                    @php
                                                        $isClinicFaultRescheduleContext = in_array($status, ['declined', 'cancelled'], true)
                                                            && $declineType === 'clinic_fault';
                                                        $shouldAutofillAdminResched = $isAdminRequestedReschedule || $isClinicFaultRescheduleContext;
                                                        $adminReschedReason = $shouldAutofillAdminResched
                                                            ? ($appointment->reschedule_reason ?: $appointment->admin_comment ?: 'Clinic requested schedule adjustment')
                                                            : '';
                                                        $adminReschedNotes = $shouldAutofillAdminResched
                                                            ? ($appointment->reschedule_notes ?: '')
                                                            : '';
                                                    @endphp
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-primary btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#reschedModal"
                                                        data-id="{{ $appointment->id }}"
                                                        data-date="{{ $appointment->date }}"
                                                        data-time="{{ $appointment->Time }}"
                                                        data-admin-requested="{{ $shouldAutofillAdminResched ? '1' : '0' }}"
                                                        data-admin-reason="{{ $adminReschedReason }}"
                                                        data-admin-notes="{{ $adminReschedNotes }}">
                                                        {{ $isAdminRequestedReschedule ? 'Choose New Schedule' : 'Reschedule' }}
                                                    </button>
                                                @endif

                                                @if($canCancel)
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#cancelModal"
                                                        data-id="{{ $appointment->id }}"
                                                        data-payment-status="{{ $paymentStatus }}">
                                                        Cancel
                                                    </button>
                                                @endif

                                                @if($canRequestRefund)
                                                    @if($appointment->refund_requested_at)
                                                        <span class="badge bg-warning text-dark align-self-center">
                                                            Refund requested (waiting)
                                                        </span>
                                                    @else
                                                        <form method="POST" action="{{ url('/my_appointments/'.$appointment->id.'/refund') }}">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-warning btn-sm">
                                                                Request In-Clinic Refund
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif

                                                @if($canResumePayment)
                                                    <form method="POST" action="{{ route('my_appointments.pay', $appointment->id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-warning btn-sm text-white">
                                                            {{ $paymentStatus === 'pending_payment' ? 'Resume Payment' : 'Pay Now' }}
                                                        </button>
                                                    </form>
                                                @endif

                                                @if($refundClaimCode)
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#claimCodeModal"
                                                        data-code="{{ $refundClaimCode }}"
                                                        data-reference="{{ $appointment->reference_code }}"
                                                        data-status="{{ $paymentStatus }}">
                                                        Claim Code
                                                    </button>
                                                @endif

                                                @if(!$hasActionControl)
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td data-label="Decision" class="text-start decision-cell">
                                            @if($status === 'declined')
                                                @if($declineType === 'clinic_fault')
                                                    <span class="badge bg-info text-dark">Declined (Clinic fault)</span>
                                                    <div class="small text-muted mt-1">
                                                        Reason: {{ $appointment->admin_comment ?? 'No reason provided.' }}
                                                    </div>
                                                    <div class="small text-success mt-1">
                                                        You may reschedule for free or request a refund.
                                                    </div>
                                                @elseif($declineType === 'user_fault')
                                                    <span class="badge bg-danger">Declined (User fault)</span>
                                                    <div class="small text-muted mt-1">
                                                        Reason: {{ $appointment->admin_comment ?? 'No reason provided.' }}
                                                    </div>
                                                    <div class="small text-danger mt-1">
                                                        Reservation fee is non-refundable.
                                                    </div>
                                                @else
                                                    <span class="badge bg-secondary">Declined</span>
                                                    <div class="small text-muted mt-1">
                                                        Reason: {{ $appointment->admin_comment ?? 'No reason provided.' }}
                                                    </div>
                                                @endif
                                            @else
                                                @if($status === 'reschedule_requested')
                                                    @if($isAdminRequestedReschedule)
                                                        <div class="small text-warning">
                                                            Clinic requested reschedule. Please choose a new schedule.
                                                        </div>
                                                    @else
                                                        <div class="small text-info">
                                                            Waiting for reschedule approval.
                                                        </div>
                                                    @endif
                                                @elseif($status === 'cancelled' && $isPaid)
                                                    @if($hasUsedReschedule)
                                                        <div class="small text-danger">
                                                            Refund blocked: reschedule already used.
                                                        </div>
                                                    @elseif($isLateCancel)
                                                        <div class="small text-danger">
                                                            Refund blocked: cancelled within 24 hours.
                                                        </div>
                                                    @else
                                                        <div class="small text-success">You may request in-clinic refund.</div>
                                                    @endif
                                                @elseif($paymentStatus === 'refund_claim_expired')
                                                    <div class="small text-danger">
                                                        Claim expired. Contact clinic.
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- ================= CONFIRM CANCEL MODAL ================= -->
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4 text-center">
                <div class="mb-3">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: #f8d7da; color: #842029; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto;">
                        !
                    </div>
                </div>
                <h5 class="fw-bold">Cancel Appointment</h5>
                <p class="text-muted">Are you sure you want to cancel this appointment?</p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="button" class="btn btn-danger" id="confirmCancelBtn">Yes, Cancel</button>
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
                        <textarea class="form-control" name="notes" rows="3" placeholder="You may provide additional details here..."></textarea>
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Back</button>
                        <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= RESCHEDULE MODAL ================= -->
    <div class="modal fade" id="reschedModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content resched-modal">
                <div class="modal-header">
                    <h5 class="modal-title">Request Reschedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <div class="resched-current-card">
                    <div class="small text-uppercase fw-semibold">Current Schedule</div>
                    <div class="fw-semibold mt-1" id="currentScheduleText"></div>
                </div>
                <div id="adminReschedNotice" class="resched-admin-note"></div>

                <form method="POST" id="reschedForm" action="" class="mt-3">
                    @csrf
                    @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">New Date</label>
                            <input type="date" id="rescheduleDateInput" name="reschedule_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">New Time</label>
                            <input type="time" id="rescheduleTimeInput" name="reschedule_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <select id="reschedReason" class="form-select" name="reason" required>
                            <option value="">-- Select Reason --</option>
                            <option value="Change of availability">Change of availability</option>
                            <option value="Work / School conflict">Work / School conflict</option>
                            <option value="Transportation difficulty">Transportation difficulty</option>
                            <option value="Health / emergency">Health / emergency</option>
                            <option value="Clinic requested adjustment">Clinic requested adjustment</option>
                            <option value="Other">Other (please specify below)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Additional Notes (Optional)</label>
                        <textarea id="reschedNotes" class="form-control" name="notes" rows="3" placeholder="Add details if needed..."></textarea>
                    </div>
                </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" form="reschedForm" class="btn btn-primary">Submit Reschedule Request</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= CLAIM CODE MODAL ================= -->
    <div class="modal fade" id="claimCodeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4">
                <h5 class="fw-bold text-center mb-2">Refund Claim Code</h5>
                <p class="text-muted text-center mb-3">Present this code at the clinic cashier for verification.</p>
                <div class="alert alert-light border text-center">
                    <div class="small text-muted">Claim Code</div>
                    <div id="claimCodeValue" class="fw-bold fs-4">---</div>
                </div>
                <div class="small text-muted text-center mb-3">Reference: <span id="claimRefValue">---</span></div>
                <div id="claimStatusNote" class="small text-center"></div>
                <div class="d-flex justify-content-center mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= SCRIPT ================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let selectedAppointmentId = null;
            let selectedPaymentStatus = null;
            const cancelModal = document.getElementById('cancelModal');
            const reasonModal = document.getElementById('reasonModal');
            const confirmCancelBtn = document.getElementById('confirmCancelBtn');
            const reasonForm = document.getElementById('reasonForm');
            const quickCancelForm = document.getElementById('quickCancelForm');
            const reschedModal = document.getElementById('reschedModal');
            const reschedForm = document.getElementById('reschedForm');
            const currentScheduleText = document.getElementById('currentScheduleText');
            const adminReschedNotice = document.getElementById('adminReschedNotice');
            const rescheduleDateInput = document.getElementById('rescheduleDateInput');
            const reschedReason = document.getElementById('reschedReason');
            const reschedNotes = document.getElementById('reschedNotes');
            const claimCodeModal = document.getElementById('claimCodeModal');

            cancelModal?.addEventListener('show.bs.modal', function (event) {
                selectedAppointmentId = event.relatedTarget.getAttribute('data-id');
                selectedPaymentStatus = event.relatedTarget.getAttribute('data-payment-status');
            });

            confirmCancelBtn?.addEventListener('click', function () {
                bootstrap.Modal.getInstance(cancelModal)?.hide();
                const isUnpaidLike = ['unpaid', 'pending_payment', 'pending_verification'].includes(selectedPaymentStatus);
                if (isUnpaidLike) {
                    quickCancelForm.action = `/my_appointments/${selectedAppointmentId}/cancel`;
                    quickCancelForm.submit();
                    return;
                }
                reasonForm.action = `/my_appointments/${selectedAppointmentId}/cancel`;
                new bootstrap.Modal(reasonModal).show();
            });

            reschedModal?.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                const id = btn.getAttribute('data-id');
                reschedForm.action = `/my_appointments/${id}/reschedule`;
                currentScheduleText.textContent = `${btn.getAttribute('data-date')} @ ${btn.getAttribute('data-time')}`;

                if (rescheduleDateInput) {
                    const today = new Date().toISOString().slice(0, 10);
                    rescheduleDateInput.setAttribute('min', today);
                }

                const isAdminRequested = btn.getAttribute('data-admin-requested') === '1';
                const adminReason = (btn.getAttribute('data-admin-reason') || '').trim();
                const adminNotes = (btn.getAttribute('data-admin-notes') || '').trim();

                if (reschedReason) {
                    if (isAdminRequested) {
                        reschedReason.value = 'Clinic requested adjustment';
                    } else {
                        reschedReason.value = '';
                    }
                }
                if (reschedNotes) {
                    if (isAdminRequested) {
                        if (adminNotes !== '') {
                            reschedNotes.value = adminNotes;
                        } else if (adminReason !== '') {
                            reschedNotes.value = `Admin request context: ${adminReason}`;
                        } else {
                            reschedNotes.value = '';
                        }
                    } else {
                        reschedNotes.value = '';
                    }
                }

                if (adminReschedNotice) {
                    if (isAdminRequested) {
                        const reasonLine = adminReason !== '' ? adminReason : 'Clinic requested a schedule change.';
                        const notesLine = adminNotes !== '' ? `<br><strong>Admin notes:</strong> ${adminNotes}` : '';
                        adminReschedNotice.innerHTML = `<strong>Clinic request:</strong> ${reasonLine}${notesLine}`;
                        adminReschedNotice.style.display = 'block';
                    } else {
                        adminReschedNotice.textContent = '';
                        adminReschedNotice.style.display = 'none';
                    }
                }
            });

            claimCodeModal?.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                const code = btn?.getAttribute('data-code') || '---';
                const reference = btn?.getAttribute('data-reference') || '---';
                const status = btn?.getAttribute('data-status') || '';
                document.getElementById('claimCodeValue').textContent = code;
                document.getElementById('claimRefValue').textContent = reference;
                const statusNote = document.getElementById('claimStatusNote');
                if (status === 'refund_for_claim') {
                    statusNote.className = 'small text-success text-center';
                    statusNote.textContent = 'Approved: You may claim this payout at the clinic.';
                } else if (status === 'refund_claim_expired') {
                    statusNote.className = 'small text-danger text-center';
                    statusNote.textContent = 'Expired: Claim window has ended. Please contact the clinic.';
                } else {
                    statusNote.className = 'small text-warning text-center';
                    statusNote.textContent = 'Pending: Wait for admin approval before claiming.';
                }
            });
        });
    </script>
    <form method="POST" id="quickCancelForm" class="d-none">
        @csrf
        @method('PATCH')
    </form>
</x-app-layout>
