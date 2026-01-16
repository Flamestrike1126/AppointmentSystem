<x-app-layout>
<div class="py-5" style="padding-top: 30px;">
<div class="container">
<div class="row g-4">

<!-- LEFT SIDEBAR - IMPROVED -->
<div class="col-md-3">
<div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
<p><strong>Today is:</strong></p>
<p class="text-lg">{{ now()->format('l, F d, Y') }}</p>
</div>

<!-- NEW: PENDING APPOINTMENTS WIDGET -->
@if($pendingAppointment)
<div class="mb-4 p-4 bg-warning rounded-lg shadow pending-warning">
    <div class="d-flex align-items-center mb-3">
        <div class="bg-warning p-2 rounded-circle me-3">
            <i class="fas fa-clock text-dark fs-4"></i>
        </div>
        <div>
            <h6 class="mb-1 fw-bold">🚨 Pending Appointment</h6>
            <span class="badge bg-warning text-dark fs-6">
                ⏳ {{ ucfirst(str_replace('_', ' ', $pendingAppointment->payment_status)) }}
            </span>
        </div>
    </div>
    <hr class="my-2">
    <small class="text-muted">
        📄 Ref: <strong>{{ $pendingAppointment->reference_code }}</strong><br>
        📅 {{ $pendingAppointment->date }} @ {{ $pendingAppointment->Time }}
    </small>
    <div class="mt-3">
        <a href="#" class="btn btn-sm btn-outline-warning" 
           onclick="uploadProofAgain('{{ $pendingAppointment->reference_code }}')">
            📤 Re-upload Proof
        </a>
    </div>
    <div class="mt-2 p-2 bg-light rounded small text-danger text-center">
        <strong>⚠️ Cannot book new appointments until verified</strong>
    </div>
</div>
@else
<div class="mb-4 p-4 bg-success rounded-lg shadow-sm">
    <div class="text-center">
        <i class="fas fa-check-circle text-success fs-3 mb-2"></i>
        <div class="fw-bold text-success">✅ Ready to Book</div>
    </div>
</div>
@endif

<div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
<strong>Today's Appointments:</strong><br>
<span id="slotCount">{{ $slotsTaken }}/10 booked</span><br>
Slots left: <span id="slotsLeft">{{ $slotsLeft }}</span>
</div>

<div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
<strong>Office Hours</strong>
<p>Monday - Sunday</p>
<p>8:00 am to 5:30 pm</p>
<p>Ground Floor, Dra. Charina's Eye Care</p>
<p>Malasiqui, Pangasinan</p>
</div>
</div>

<!-- MAIN CONTENT -->
<div class="col-md-6">
<div class="bg-white rounded-xl p-6 shadow-md">
<div class="text-center text-xl font-semibold text-dark mb-4">
Appointment Calendar
</div>
<div id="calendar" class="border rounded-lg p-3"></div>
</div>
</div>

<!-- RIGHT SIDEBAR - UNCHANGED -->
<div class="col-md-3">
{{-- Your existing updates and services sections unchanged --}}
<div class="mb-4 p-3 bg-light rounded-lg shadow-sm">
<div class="fw-bold text-center mb-2">Dra. Charina Updates</div>
@forelse($updates as $update)
<div class="border-bottom py-2">
<a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#updateModal"
data-title="{{ $update->title }}" data-content="{{ $update->content }}"
data-date="{{ $update->created_at->format('F d, Y') }}">
<strong>{{ $update->title }}</strong><br>
<small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($update->content), 80) }}</small>
</a>
</div>
@empty
<p class="text-muted text-center">No updates available.</p>
@endforelse
</div>

<div class="mb-4 p-4 bg-light rounded-lg shadow-sm text-center font-semibold">List of Services</div>
<div class="table-responsive">
<table class="table table-bordered text-center table-sm">
<thead class="table-light"><tr><th>Service</th><th>Price</th></tr></thead>
<tbody>
@foreach($services as $service)
<tr><td>{{ $service->service_name }}</td><td>₱{{ $service->price }}</td></tr>
@endforeach
</tbody>
</table>
</div>
</div>

</div>
</div>
</div>

{{-- ALL YOUR EXISTING MODALS UNCHANGED --}}

<!-- APPOINTMENT MODAL (unchanged) -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
{{-- Your existing appointment modal code --}}
</div>

<!-- PAYMENT MODAL (unchanged) -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
{{-- Your existing payment modal code --}}
</div>

<!-- NEW: QUICK PROOF UPLOAD MODAL -->
<div class="modal fade" id="proofUploadModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<form method="POST" action="{{ route('appointments.upload-proof') }}" enctype="multipart/form-data">
@csrf
<div class="modal-header bg-warning text-dark">
<h5 class="modal-title">📤 Re-upload Payment Proof</h5>
</div>
<div class="modal-body">
<input type="hidden" name="reference_code" id="proofRefCode">
<div class="alert alert-info">
<strong>Reference:</strong> <span id="proofRefDisplay"></span>
</div>
<div class="mb-3">
<label class="form-label fw-bold">Payment Screenshot</label>
<input type="file" name="payment_proof" class="form-control" required accept="image/*,.pdf">
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-warning">Upload Proof</button>
</div>
</form>
</div>
</div>
</div>

{{-- Your existing status and update modals unchanged --}}
@if(session('appointment_status'))
{{-- existing status modal --}}
@endif

<div class="modal fade" id="updateModal" tabindex="-1">{{-- existing update modal --}}</div>

</div>

<!-- IMPROVED CSS -->
<style>
/* Your existing styles + NEW IMPROVEMENTS */
.status-circle { /* existing */ }
.pending-warning {
    border-left: 4px solid #ffc107 !important;
    background: linear-gradient(90deg, #fff3cd 0%, #ffffff 70%) !important;
    position: relative;
}
.pending-warning::before {
    content: '⚠️';
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 1.2rem;
}

/* BETTER MOBILE */
@media (max-width: 768px) {
    .container { padding: 0 15px; }
    .col-md-3, .col-md-6 { margin-bottom: 1rem; }
    #calendar { height: 400px !important; }
    .fc .fc-toolbar { flex-direction: column !important; }
    .fc .fc-button-group { margin-top: 0.5rem !important; }
    .pending-warning { margin-bottom: 1rem !important; }
}

/* USER EVENT STYLES */
.fc-user-event {
    border-left: 3px solid #ffc107 !important;
    font-weight: 500 !important;
}
</style>

<!-- SCRIPTS WITH USER EVENTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const blockedDates = @json($blockedDates);
const phHolidaysPattern = {/* your existing holiday pattern */};

// NEW: Re-upload proof function
function uploadProofAgain(refCode) {
    document.getElementById('proofRefCode').value = refCode;
    document.getElementById('proofRefDisplay').textContent = refCode;
    new bootstrap.Modal(document.getElementById('proofUploadModal')).show();
}

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 520,
        headerToolbar: {/* existing */},
        dayMaxEvents: true,
        dayCellDidMount: {/* your existing blocked date logic */},
        events: function(fetchInfo, successCallback) {
            const events = [];
            
            // Blocked dates (existing)
            blockedDates.forEach(date => {
                events.push({
                    title: 'UNAVAILABLE',
                    start: date,
                    allDay: true,
                    display: 'background',
                    backgroundColor: '#dc3545',
                    classNames: ['fc-blocked']
                });
            });
            
            // Holidays (existing)
            // ... your holiday logic ...
            
            // NEW: User appointments
            fetch('/appointments/user-events')
                .then(res => res.json())
                .then(userEvents => {
                    userEvents.forEach(event => {
                        events.push({
                            title: event.title,
                            start: event.start,
                            backgroundColor: event.backgroundColor,
                            textColor: event.textColor,
                            borderColor: event.borderColor,
                            classNames: ['fc-user-event']
                        });
                    });
                    successCallback(events);
                })
                .catch(() => successCallback(events)); // Fallback
        },
        dateClick: function(info) {
            // NEW: Check pending status before allowing booking
            @if($pendingAppointment)
                alert('⏳ You have a pending appointment (Ref: {{ $pendingAppointment->reference_code }}). ' +
                      'Complete verification first or re-upload proof.');
                return;
            @endif
            
            // Your existing dateClick logic
            const dateStr = info.dateStr;
            if (blockedDates.includes(dateStr)) {
                alert('❌ This date is unavailable.');
                return;
            }
            // ... rest of existing logic
        }
    });
    calendar.render();

        function openBookingModal(info) {
            document.getElementById('selectedDate').value = info.dateStr;
            document.getElementById('modalDate').textContent = info.dateStr;
            fetch(`/appointments/booked/${info.dateStr}`)
                .then(res => res.json())
                .then(data => {
                    const timeSelect = document.getElementById('timeSelect');
                    timeSelect.innerHTML = '<option value="">-- Select Time --</option>';
                    const times = ['8:00 AM','9:00 AM','10:00 AM','11:00 AM','1:00 PM','2:00 PM','3:00 PM','4:00 PM','5:00 PM'];
                    times.forEach(time => {
                        const opt = document.createElement('option');
                        opt.value = time;
                        opt.textContent = data.bookedTimes.includes(time) ? `${time} (Booked)` : time;
                        opt.disabled = data.bookedTimes.includes(time);
                        timeSelect.appendChild(opt);
                    });
                    showModal();
                })
                .catch(e => { 
                    console.error(e); 
                    alert('Error loading slots.'); 
                });
        }

        function showModal() {
            const modalEl = document.getElementById('appointmentModal');
            if (appointmentModal) appointmentModal.dispose();
            appointmentModal = new bootstrap.Modal(modalEl, { backdrop: true, keyboard: true });
            appointmentModal.show();
        }

        // Update modal
        const updateModalEl = document.getElementById('updateModal');
        updateModalEl.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('updateTitle').textContent = button.getAttribute('data-title');
            document.getElementById('updateContent').textContent = button.getAttribute('data-content');
            document.getElementById('updateDate').textContent = button.getAttribute('data-date');
        });

        // FIXED "Next: Payment" BUTTON
        const confirmBtn = document.getElementById('confirmStep1');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                // VALIDATE
                const timeSelect = document.getElementById('timeSelect');
                const contactInput = document.querySelector('input[name="contact_number"]');
                const services = document.querySelectorAll('input[name="services[]"]:checked');
                
                if (!timeSelect.value) { alert('Select time!'); return; }
                if (!contactInput.value) { alert('Enter phone!'); return; }
                if (services.length === 0) { alert('Select service!'); return; }
                
                // GENERATE CODE
                const refCode = 'APPT-' + Math.random().toString(36).substr(2, 9).toUpperCase();
                
                // COPY ALL DATA
                document.getElementById('payment_date').value = document.getElementById('selectedDate').value;
                document.getElementById('payment_Time').value = timeSelect.value;
                document.getElementById('payment_contact_number').value = contactInput.value;
                document.getElementById('payment_services').value = JSON.stringify(Array.from(services).map(cb => cb.value));
                document.getElementById('payment_notes').value = document.querySelector('textarea[name="notes"]').value || '';
                document.getElementById('refCodeInput').value = refCode;
                document.getElementById('gcashMessage').textContent = refCode;
                
                // SWITCH MODALS
                bootstrap.Modal.getInstance(document.getElementById('appointmentModal')).hide();
                new bootstrap.Modal(document.getElementById('paymentModal')).show();
            });
        }

        // FIXED: Payment form submission with validation
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('paymentForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const proofFile = document.getElementById('proofFile');
                const refCode = document.getElementById('refCodeInput').value;
                
                if (!proofFile.files.length) {
                    alert('Please upload payment proof!');
                    return;
                }
                if (!refCode) {
                    alert('Reference code missing!');
                    return;
                }
                
                if (confirm(`Confirm submission?\n\nReference: ${refCode}\nFile: ${proofFile.files[0].name}`)) {
                    this.submit();
                }
            });
        });

        // Back button function
        window.goBackToAppointment = function() {
            const paymentModalEl = document.getElementById('paymentModal');
            const paymentInstance = bootstrap.Modal.getInstance(paymentModalEl);
            if (paymentInstance) paymentInstance.hide();

            const apptModalEl = document.getElementById('appointmentModal');
            const apptInstance = new bootstrap.Modal(apptModalEl);
            apptInstance.show();
        };

        // Copy reference code function
        window.copyRefCode = function() {
            const refCode = document.getElementById('refCodeInput');
            refCode.select();
            refCode.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(refCode.value).then(() => {
                // Visual feedback
                const button = event.target;
                const original = button.innerHTML;
                button.innerHTML = '✅ Copied!';
                button.classList.add('btn-success');
                setTimeout(() => {
                    button.innerHTML = original;
                    button.classList.remove('btn-success');
                }, 2000);
            });
        };

        // File preview
        document.getElementById('proofFile').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('filePreview');
            const img = preview.querySelector('img');
            
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });

        window.addEventListener('beforeunload', () => {
            if (appointmentModal) appointmentModal.dispose();
            if (statusModal) statusModal.dispose();
        });
    });
    </script>

    @include('partials.chatbot')
</x-app-layout>
