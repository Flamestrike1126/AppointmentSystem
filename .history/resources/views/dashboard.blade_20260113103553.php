<div class="appointment-dashboard min-vh-100 bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding-top: 20px;">
    <div class="container-fluid px-3 px-md-4">
        
        <!-- HERO HEADER -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="hero-card text-center text-white p-4 rounded-4 shadow-lg">
                    <h1 class="display-5 fw-bold mb-1">👁️ Dra. Charina Eye Care</h1>
                    <p class="lead mb-3 opacity-90">Malasiqui, Pangasinan • Open 7 Days</p>
                    <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                        <div class="status-badge px-3 py-2 rounded-pill bg-white bg-opacity-20 backdrop-blur">
                            <i class="fas fa-calendar-day me-2"></i>
                            {{ now()->format('l, F d, Y') }}
                        </div>
                        <div class="status-badge px-3 py-2 rounded-pill bg-white bg-opacity-20 backdrop-blur">
                            <i class="fas fa-users me-2"></i>
                            <span id="slotCount">{{ $slotsTaken }}/10</span> Slots Today
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- LEFT PANEL - Status & Quick Actions -->
            <div class="col-lg-3 col-md-4">
                
                <!-- USER STATUS CARD -->
                <div class="status-card mb-4">
                    @php
                        $pending = \App\Models\Schedule::where('member_id', Auth::id())
                            ->whereIn('payment_status', ['unpaid', 'pending_verification'])
                            ->orderBy('created_at', 'desc')
                            ->first();
                    @endphp
                    
                    @if($pending)
                        <div class="pending-status p-4 rounded-3 shadow-lg border-0 bg-gradient-warning text-dark">
                            <div class="d-flex align-items-center mb-3">
                                <div class="status-icon pending">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1 fw-bold">{{ ucfirst(str_replace('_', ' ', $pending->payment_status)) }}</h5>
                                    <small class="text-muted">Ref: {{ $pending->reference_code }}</small>
                                </div>
                            </div>
                            <div class="info-grid">
                                <div class="info-item">
                                    <small class="text-muted">Date</small>
                                    <strong>{{ \Carbon\Carbon::parse($pending->date)->format('M d') }}</strong>
                                </div>
                                <div class="info-item">
                                    <small class="text-muted">Time</small>
                                    <strong>{{ date('g:i A', strtotime($pending->Time)) }}</strong>
                                </div>
                            </div>
                            <hr class="my-3 opacity-25">
                            <div class="alert-warning p-3 rounded-2 small">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Cannot book until verified
                            </div>
                        </div>
                    @else
                        <div class="ready-status p-4 rounded-3 shadow-lg border-0 bg-gradient-success text-white text-center">
                            <div class="status-icon ready mb-3 mx-auto">
                                <i class="fas fa-check-circle fs-1"></i>
                            </div>
                            <h4 class="fw-bold mb-2">Ready to Book!</h4>
                            <div class="slots-badge px-4 py-2 rounded-pill bg-white bg-opacity-25 mb-3">
                                {{ $slotsLeft }} Slots Available Today
                            </div>
                        </div>
                    @endif
                </div>

                <!-- QUICK INFO CARDS -->
                <div class="info-grid-cards">
                    <div class="card h-100 shadow-sm border-0 bg-white bg-opacity-90 backdrop-blur">
                        <div class="card-body p-3">
                            <h6 class="card-title text-muted mb-2"><i class="fas fa-clock me-1"></i>Office Hours</h6>
                            <p class="mb-1 fw-bold">Mon - Sun</p>
                            <small class="text-success fw-bold">8:00 AM - 5:30 PM</small>
                        </div>
                    </div>
                    <div class="card h-100 shadow-sm border-0 bg-white bg-opacity-90 backdrop-blur">
                        <div class="card-body p-3">
                            <h6 class="card-title text-muted mb-2"><i class="fas fa-map-marker-alt me-1"></i>Location</h6>
                            <p class="mb-0 small">Ground Floor<br>Dra. Charina's Eye Care<br>Malasiqui, Pangasinan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CENTER - CALENDAR -->
            <div class="col-lg-6 col-md-8">
                <div class="calendar-card shadow-xl border-0 rounded-4 overflow-hidden bg-white bg-opacity-95 backdrop-blur">
                    <div class="p-4 border-bottom bg-light">
                        <h3 class="mb-0 fw-bold text-dark d-flex align-items-center justify-content-between">
                            <span>📅 Appointment Calendar</span>
                            <div class="availability-badge px-3 py-2 rounded-pill {{ $slotsLeft > 0 ? 'bg-success bg-opacity-20 text-success' : 'bg-danger bg-opacity-20 text-danger' }}">
                                {{ $slotsLeft }} Slots Left Today
                            </div>
                        </h3>
                    </div>
                    <div id="calendar" class="p-3"></div>
                </div>
            </div>

            <!-- RIGHT PANEL - Updates & Services -->
            <div class="col-lg-3 col-md-12">
                <!-- UPDATES -->
                <div class="updates-card shadow-lg border-0 rounded-3 bg-white bg-opacity-95 backdrop-blur mb-4 overflow-hidden">
                    <div class="p-4 border-bottom bg-gradient-primary text-white">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="fas fa-bullhorn me-2"></i>Dra. Charina Updates
                        </h5>
                    </div>
                    <div class="updates-list p-3">
                        @forelse($updates as $update)
                            <div class="update-item py-3 border-bottom">
                                <h6 class="fw-bold mb-1">{{ $update->title }}</h6>
                                <p class="small text-muted mb-1">{{ \Illuminate\Support\Str::limit(strip_tags($update->content), 80) }}</p>
                                <small class="text-muted">{{ $update->created_at->diffForHumans() }}</small>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-bell-slash fs-3 mb-2 opacity-50"></i>
                                <p class="mb-0">No updates available</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- SERVICES -->
                <div class="services-card shadow-lg border-0 rounded-3 bg-white bg-opacity-95 backdrop-blur">
                    <div class="p-4 border-bottom bg-gradient-info text-white">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="fas fa-list-ul me-2"></i>Services
                        </h5>
                    </div>
                    <div class="table-responsive p-3">
                        <table class="table table-hover table-sm mb-0">
                            <tbody>
                                @foreach($services as $service)
                                    <tr>
                                        <td class="fw-bold">{{ $service->service_name }}</td>
                                        <td class="text-end text-primary fw-bold">₱{{ number_format($service->price, 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODALS (unchanged - your existing modals go here) -->
{{-- Paste your existing appointmentModal, paymentModal, statusModal, updateModal here --}}

<!-- NEW MODERN STYLES -->
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.hero-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.2);
}

.status-badge {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.3);
    font-weight: 500;
}

.status-card {
    position: sticky;
    top: 20px;
    z-index: 10;
}

.pending-status {
    background: var(--warning-gradient);
    border-left: 5px solid #ff6b6b;
}

.ready-status {
    background: var(--success-gradient);
}

.status-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.status-icon.pending { background: rgba(255,193,7,0.3); }
.status-icon.ready { background: rgba(40,167,69,0.3); }

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    font-size: 0.875rem;
}

.info-grid-cards {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}

.calendar-card {
    height: 600px;
    backdrop-filter: blur(20px);
}

.availability-badge {
    font-size: 0.875rem;
    font-weight: 600;
}

.updates-card, .services-card {
    height: calc(50% - 0.5rem);
}

.updates-list {
    max-height: 300px;
    overflow-y: auto;
}

.update-item:hover {
    background: rgba(0,123,255,0.05);
    border-radius: 0.5rem;
    margin: 0 -0.75rem;
    padding: 0.75rem;
}

/* MODERN CALENDAR */
#calendar {
    height: calc(100% - 80px) !important;
}

.fc-theme-standard td, .fc-theme-standard th {
    border-color: rgba(0,0,0,0.1);
}

.fc-daygrid-day.fc-day-today {
    background: rgba(102,126,234,0.1);
}

.fc-button {
    border-radius: 0.75rem !important;
    border: none !important;
    background: var(--primary-gradient) !important;
    color: white !important;
}

.fc-button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102,126,234,0.4);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .calendar-card { height: 450px; }
    .info-grid-cards { grid-template-columns: 1fr; }
    .updates-card, .services-card { height: auto !important; }
    .hero-card h1 { font-size: 1.75rem !important; }
}

/* ANIMATIONS */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.status-card, .calendar-card, .updates-card, .services-card {
    animation: fadeInUp 0.6s ease-out;
}

.hero-card {
    animation: fadeInUp 0.8s ease-out;
}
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
