<x-app-layout>
    <div class="py-5" style="padding-top: 30px;">
        <div class="container">
            <div class="row g-4">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
                        <p><strong>Today is:</strong></p>
                        <p class="text-lg">{{ now()->format('l, F d, Y') }}</p>
                    </div>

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
               <!-- ✅ SAFE PENDING APPOINTMENTS WIDGET -->
<div class="mb-4 p-4 {{ isset($pending) && $pending ? 'bg-warning' : 'bg-success' }} rounded-lg shadow-sm">
    @php
        $pending = \App\Models\Schedule::where('member_id', Auth::id())
            ->whereIn('payment_status', ['unpaid', 'pending_verification'])
            ->first();
    @endphp
    
    @if($pending)
        <div class="d-flex align-items-start mb-3">
            <div class="bg-warning p-2 rounded-circle me-3 mt-1">
                <i class="fas fa-clock text-dark fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="mb-1 fw-bold">🚨 {{ ucfirst(str_replace('_', ' ', $pending->payment_status)) }}</h6>
                <div>Ref: <code class="small bg-light px-2 py-1 rounded">{{ $pending->reference_code }}</code></div>
                <small class="text-muted">{{ $pending->date }} @ {{ $pending->Time }}</small>
            </div>
        </div>
        <div class="alert alert-danger small mb-0 p-2">
            <strong>⚠️ Cannot book new appointments</strong><br>
            <small>Await admin verification first</small>
        </div>
    @else
        <div class="text-center">
            <i class="fas fa-check-circle text-success fs-3 mb-3"></i>
            <span class="fw-bold fs-5 d-block">✅ Ready to Book Appointments</span>
        </div>
    @endif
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
                
                <!-- RIGHT SIDEBAR -->
                <div class="col-md-3">
                    <div class="mb-4 p-3 bg-light rounded-lg shadow-sm">
                        <div class="fw-bold text-center mb-2">Dra. Charina Updates</div>

                        @forelse($updates as $update)
                            <div class="border-bottom py-2">
                                <a href="#"
                                   class="text-decoration-none"
                                   data-bs-toggle="modal"
                                   data-bs-target="#updateModal"
                                   data-title="{{ $update->title }}"
                                   data-content="{{ $update->content }}"
                                   data-date="{{ $update->created_at->format('F d, Y') }}">
                                    <strong>{{ $update->title }}</strong><br>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($update->content), 80) }}
                                    </small>
                                </a>
                            </div>
                        @empty
                            <p class="text-muted text-center">No updates available.</p>
                        @endforelse
                    </div>

                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm text-center font-semibold">
                        List of Services
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered text-center table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                    <tr>
                                        <td>{{ $service->service_name }}</td>
                                        <td>₱{{ $service->price }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- APPOINTMENT FORM MODAL -->
    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form id="appointmentForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            Set Appointment for <span id="modalDate"></span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="date" id="selectedDate">
                        <div class="alert alert-info">Available slots: {{ $slotsLeft }}</div>
                        
                        <!-- TIME -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Choose Time</label>
                            <select class="form-select" name="Time" id="timeSelect" required>
                                <option value="">Loading...</option>
                            </select>
                        </div>
                        
                        <!-- EMAIL -->
                        <div class="mb-3">
                            <label>Email Address</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>
                        
                        <!-- PHONE -->
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" name="contact_number" required>
                        </div>
                        
                        <!-- SERVICES -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Choose Services</label>
                            @foreach($services as $service)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="services[]" 
                                           value="{{ $service->service_id }}">
                                    <label class="form-check-label">
                                        {{ $service->service_name }} — ₱{{ $service->price }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- NOTES -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Notes (Optional)</label>
                            <textarea class="form-control" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmStep1" class="btn btn-primary">Next: Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- PAYMENT MODAL (FULLY FIXED) -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('appointments.payment.process') }}" enctype="multipart/form-data" id="paymentForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="fw-bold">Payment Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- HIDDEN FIELDS -->
                        <input type="hidden" name="date" id="payment_date">
                        <input type="hidden" name="Time" id="payment_Time">
                        <input type="hidden" name="contact_number" id="payment_contact_number">
                        <input type="hidden" name="services" id="payment_services">
                        <input type="hidden" name="notes" id="payment_notes">
                        
                        <!-- GCASH PAYMENT INFO -->
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-phone me-3 text-success fs-4"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold text-success">💰 GCash Payment</h6>
                                    <div class="fw-bold fs-5 text-primary mb-0">₱50 RESERVATION FEE</div>
                                </div>
                            </div>
                            
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="bg-light p-2 rounded text-center">
                                        <strong>📱 Send to:</strong><br>
                                        <span class="fw-bold text-success fs-6">0917 123 4567</span><br>
                                        <small class="text-muted">Dra. Charina</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-light p-2 rounded text-center">
                                        <strong>💬 Message:</strong><br>
                                        <code id="gcashMessage" class="fs-6"></code>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-3">
                            <div class="small text-muted">
                                ✅ Full payment on-site during appointment<br>
                                ✅ Include reference code in GCash MESSAGE field
                            </div>
                        </div>

                        <!-- REFERENCE CODE -->
                        <div class="mb-3">
                            <label class="fw-bold small">Reference Code (Copy for GCash)</label>
                            <input type="text" name="reference_code" class="form-control form-control-lg fw-bold" readonly id="refCodeInput">
                            <button type="button" class="btn btn-outline-primary btn-sm mt-1" onclick="copyRefCode()">📋 Copy</button>
                        </div>
                        
                        <!-- UPLOAD PROOF -->
                        <div class="mb-3">
                            <label class="fw-bold small">Screenshot (GCash sent + Message)</label>
                            <input type="file" name="payment_proof" class="form-control" required accept="image/*,.pdf" id="proofFile">
                            <div class="form-text">Must show ₱50 sent + reference code in message</div>
                            <div class="mt-2" id="filePreview" style="display: none;">
                                <img src="#" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        </div>
                    </div>
                    
                    <!-- FIXED: PROPER FOOTER WITH SUBMIT BUTTON -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="goBackToAppointment()">← Back</button>
                        <button type="submit" class="btn btn-success btn-lg" id="submitPayment">
                            <i class="fas fa-upload me-2"></i>Submit Payment Proof
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- STATUS MODAL - FIXED (NO RAW HTML TAGS) -->
@if(session('appointment_status'))
<div class="modal fade" id="appointmentStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div class="status-circle {{ session('appointment_status.type') === 'failed' ? 'failed' : 'success' }}">
                {{ session('appointment_status.type') === 'failed' ? '✗' : '✓' }}
            </div>
            <h5 class="fw-bold mt-3 {{ session('appointment_status.type') === 'failed' ? 'text-danger' : 'text-success' }}">
                {{ session('appointment_status.title') }}
            </h5>
            <p class="text-muted">{{ session('appointment_status.message') }}</p>
            <div class="d-flex justify-content-center mt-3">
                <button class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endif

    <!-- UPDATE MODAL -->
    <div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="updateTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-2" id="updateDate"></p>
                    <div id="updateContent" style="white-space: pre-line;"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- STYLES -->
    <style>
        .status-circle {
            width: 100px; height: 100px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 50px; margin: 0 auto; color: white;
        }
        .status-circle.success { background-color: #28a745; }
        .status-circle.failed { background-color: #dc3545; }

        /* COMPACT LAYOUT */
        .py-5 { padding-top: 10px !important; padding-bottom: 10px !important; }
        .container { font-size: 0.9rem; }
        .mb-4.p-4, .bg-white.rounded-xl.p-6, .modal-body, .modal-header, .modal-footer { padding: 0.75rem !important; }
        .text-xl { font-size: 1.1rem; }
        .text-lg { font-size: 1rem; }
        table.table-sm td, table.table-sm th { padding: 0.25rem 0.35rem !important; font-size: 0.8rem; }
        
        /* CALENDAR OPTIMIZATIONS */
        #calendar { padding: 0.5rem !important; }
        .fc .fc-toolbar-title { font-size: 1rem !important; }
        .fc .fc-button { padding: 0.15rem 0.4rem !important; font-size: 0.75rem !important; }
        .fc .fc-daygrid-day-number { padding: 4px !important; font-size: 0.75rem !important; }
        .fc .fc-col-header-cell { font-size: 0.7rem !important; padding: 4px 0 !important; }
        
        /* HOLIDAY STYLES */
        .fc-holiday {
            border-radius: 4px !important; font-weight: bold !important; 
            font-size: 9px !important; line-height: 1.1 !important;
            text-shadow: 0 1px 1px rgba(0,0,0,0.3) !important;
        }
        
        /* FIXED BLOCKED DATE STYLES */
        .fc-blocked {
            background-color: #dc3545 !important;
            opacity: 0.85 !important;
            cursor: not-allowed !important;
        }
        .fc-blocked::after {
            content: '✗ UNAVAILABLE';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 8px !important;
            font-weight: bold;
            color: white;
            text-shadow: 0 1px 2px rgba(0,0,0,0.8);
            z-index: 10;
        }
        
        /* REFERENCE CODE STYLING */
        input[name="reference_code"] {
            background-color: #e7f3ff;
            font-weight: bold;
            font-size: 1.1em;
            border: 2px solid #007bff;
        }
        
        /* Service checkboxes */
        .form-check-input:checked {
            background-color: #007bff;
            border-color: #007bff;
        }
        
        /* Blocked cells */
        .fc-daygrid-day.fc-blocked {
            pointer-events: none !important;
        }
        
        .modal-dialog.modal-lg { max-width: 700px; }
        .form-control, .form-select { padding: 0.25rem !important; font-size: 0.9rem !important; }
    </style>

    <!-- SCRIPTS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const blockedDates = @json($blockedDates);
    const phHolidaysPattern = {
        '01-01': { title: '🔔 New Year', color: '#dc3545' },
        '02-25': { title: 'EDSA', color: '#ff6b6b' },
        '04-09': { title: 'Kagitingan', color: '#dc3545' },
        '05-01': { title: 'Labor Day', color: '#dc3545' },
        '06-12': { title: '🇵🇭 Independence', color: '#007bff' },
        '11-01': { title: 'All Saints', color: '#ffc107' },
        '11-02': { title: 'All Souls', color: '#ffc107' },
        '12-24': { title: 'Xmas Eve', color: '#28a745' },
        '12-25': { title: '🎄 Christmas', color: '#28a745' },
        '12-30': { title: 'Rizal Day', color: '#dc3545' },
        '12-31': { title: 'NYE', color: '#6f42c1' }
    };

    document.addEventListener('DOMContentLoaded', function () {
    let appointmentModal = null;
    let statusModal = null;

    // ✅ FIXED: Show status modal SAFELY
    function showStatusModal() {
        const statusModalEl = document.getElementById('appointmentStatusModal');
        if (statusModalEl && @json(session('appointment_status'))) {
            statusModal = new bootstrap.Modal(statusModalEl);
            statusModal.show();
        }
    }

    // ✅ DELAYED EXECUTION - Wait for DOM + Bootstrap fully loaded
    setTimeout(showStatusModal, 100);

        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 520,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            dayMaxEvents: true,
            dayCellDidMount: function(info) {
                try {
                    const dateStr = info.date.toISOString().split('T')[0];
                    if (blockedDates.includes(dateStr)) {
                        info.el.classList.add('fc-blocked');
                        info.el.style.pointerEvents = 'none';
                        info.el.title = 'Date unavailable - Admin blocked';
                        const dayNumEl = info.el.querySelector('.fc-daygrid-day-number');
                        if (dayNumEl) {
                            dayNumEl.innerHTML = '✗';
                            dayNumEl.style.color = '#dc3545';
                            dayNumEl.style.fontWeight = 'bold';
                            dayNumEl.style.fontSize = '0.8em';
                        }
                    }
                } catch(e) {
                    console.warn('Calendar cell mount error:', e);
                }
            },
            events: function(fetchInfo, successCallback) {
                const events = [];
                blockedDates.forEach(date => {
                    events.push({
                        title: 'UNAVAILABLE',
                        start: date,
                        allDay: true,
                        display: 'background',
                        backgroundColor: '#dc3545',
                        textColor: 'white',
                        classNames: ['fc-blocked']
                    });
                });
                let current = new Date(fetchInfo.start);
                const endDate = new Date(fetchInfo.end);
                while (current <= endDate) {
                    const year = current.getFullYear();
                    const month = String(current.getMonth() + 1).padStart(2,'0');
                    const day = String(current.getDate()).padStart(2,'0');
                    const monthDay = `${month}-${day}`;
                    if (phHolidaysPattern[monthDay]) {
                        const holiday = phHolidaysPattern[monthDay];
                        events.push({
                            title: holiday.title,
                            start: `${year}-${monthDay}`,
                            display: 'background',
                            backgroundColor: holiday.color,
                            textColor: 'white',
                            classNames: ['fc-holiday']
                        });
                    }
                    current.setDate(current.getDate() + 1);
                }
                successCallback(events);
                fetch('/appointments/user-events')  // New endpoint
        .then(res => res.json())
        .then(userEvents => {
            events.push(...userEvents.map(event => ({
                title: `👤 ${event.status}`,
                start: event.date,
                backgroundColor: event.payment_status === 'pending_verification' ? '#ffc107' : '#28a745',
                textColor: 'white',
                display: 'block'
            })));
            successCallback(events);
        });
            },
            dateClick: function(info) {
                const dateStr = info.dateStr;
                if (blockedDates.includes(dateStr)) {
                    alert('❌ This date is unavailable. Please choose another date.');
                    return false;
                }
                const monthDay = dateStr.slice(5);
                const holiday = phHolidaysPattern[monthDay];
                if (holiday) {
                    if (confirm(`⚠️ ${holiday.title}\n\nPhilippine holiday. Book anyway?`)) {
                        openBookingModal(info);
                    }
                } else {
                    openBookingModal(info);
                }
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
