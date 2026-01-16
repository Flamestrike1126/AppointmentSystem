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

    <!-- REDESIGNED APPOINTMENT FORM MODAL -->
    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow-lg">
                <form method="POST" action="{{ route('appointments.store') }}" id="appointmentForm">
                    @csrf

                    <!-- HEADER -->
                    <div class="modal-header bg-primary text-white border-0 pb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white bg-opacity-20 p-3 rounded-circle">
                                <i class="fas fa-calendar-check fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title mb-1 fw-bold fs-5">Book Your Appointment</h5>
                                <p class="mb-0 opacity-90 fs-6" id="modalDateDisplay"></p>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- BODY -->
                    <div class="modal-body p-4">
                        <input type="hidden" name="date" id="selectedDate">

                        <!-- AVAILABILITY CARD -->
                        <div class="alert alert-success border-0 bg-success bg-opacity-10 mb-4 p-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-success fs-5"></i>
                                <div>
                                    <strong id="modalSlotsLeft">{{ $slotsLeft }} slots available</strong> today
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <!-- LEFT COLUMN - TIME & SERVICES -->
                            <div class="col-lg-7">
                                
                                <!-- TIME SELECTION -->
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <label class="form-label fw-semibold text-dark mb-3 fs-6">
                                            <i class="fas fa-clock text-primary me-2"></i>
                                            Select Time Slot
                                        </label>
                                        <select class="form-select form-select-lg border-primary shadow-sm" 
                                                name="Time" id="timeSelect" required>
                                            <option value="">Choose your preferred time...</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- SERVICES -->
                                <div class="card border-0 shadow-sm mt-4">
                                    <div class="card-body p-4">
                                        <label class="form-label fw-semibold text-dark mb-4 fs-6">
                                            <i class="fas fa-list-check text-primary me-2"></i>
                                            Select Services
                                        </label>
                                        <div class="row g-3">
                                            @foreach($services as $service)
                                            <div class="col-12">
                                                <div class="form-check service-card">
                                                    <input class="form-check-input service-checkbox" 
                                                           type="checkbox" 
                                                           name="services[]" 
                                                           value="{{ $service->service_id }}"
                                                           id="service_{{ $service->service_id }}">
                                                    <label class="form-check-label w-100 p-3 border rounded-3 service-label 
                                                                 {{ $service->service_id == 1 ? 'border-primary' : '' }}"
                                                           for="service_{{ $service->service_id }}">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <div class="fw-semibold">{{ $service->service_name }}</div>
                                                                <small class="text-muted">Duration: {{ $service->duration ?? '30 min' }}</small>
                                                            </div>
                                                            <div class="text-end">
                                                                <div class="fw-bold fs-5 text-primary">₱{{ $service->price }}</div>
                                                                <small class="text-success fw-semibold">Popular</small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT COLUMN - CONTACT & NOTES -->
                            <div class="col-lg-5">
                                
                                <!-- CONTACT INFO -->
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-dark mb-4 border-bottom pb-3">
                                            <i class="fas fa-user text-primary me-2"></i>
                                            Contact Information
                                        </h6>
                                        
                                        <!-- EMAIL -->
                                        <div class="mb-4">
                                            <label class="form-label fw-semibold text-muted mb-2 small">Email</label>
                                            <div class="input-group input-group-lg">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="fas fa-envelope text-muted"></i>
                                                </span>
                                                <input type="email" class="form-control border-start-0 ps-0 shadow-none" 
                                                       value="{{ Auth::user()->email }}" readonly>
                                            </div>
                                        </div>

                                        <!-- PHONE -->
                                        <div class="mb-4">
                                            <label class="form-label fw-semibold text-muted mb-2 small">Phone Number <span class="text-danger">*</span></label>
                                            <div class="input-group input-group-lg">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="fas fa-phone text-muted"></i>
                                                </span>
                                                <input type="tel" class="form-control border-start-0 ps-0 shadow-none" 
                                                       name="contact_number" 
                                                       value="{{ Auth::user()->contact_number ?? '' }}" 
                                                       placeholder="+63 912 345 6789" required>
                                            </div>
                                        </div>

                                        <!-- NOTES -->
                                        <div>
                                            <label class="form-label fw-semibold text-muted mb-2 small">Special Instructions</label>
                                            <textarea class="form-control shadow-sm" name="notes" rows="4" 
                                                      placeholder="Any special requirements or notes..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FOOTER -->
                    <div class="modal-footer border-0 bg-light px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary px-5 shadow-sm" id="confirmBtn">
                            <i class="fas fa-calendar-check me-2"></i>
                            Confirm Appointment
                            <span class="badge bg-white text-primary ms-2" id="totalPriceBadge" style="display: none;"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- STATUS MODAL -->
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

    <!-- ENHANCED STYLES -->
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

        /* SERVICE CARD STYLES */
        .service-card .service-label {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .service-card .service-label:hover {
            background-color: #f8f9ff;
            border-color: #0d6efd;
            transform: translateY(-1px);
        }

        .service-card input:checked + .service-label {
            background-color: #e3f2fd;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
        }

        .modal-dialog.modal-xl { max-width: 900px; }
        .form-control, .form-select { padding: 0.25rem !important; font-size: 0.9rem !important; }
    </style>

    <!-- SCRIPTS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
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

    // Service prices for total calculation
    const servicePrices = {
        @foreach($services as $service)
        '{{ $service->service_id }}': {{ $service->price }},
        @endforeach
    };

    document.addEventListener('DOMContentLoaded', function () {
        let appointmentModal = null;
        let statusModal = null;

        @if(session('appointment_status'))
            statusModal = new bootstrap.Modal(document.getElementById('appointmentStatusModal'));
            statusModal.show();
        @endif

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
            document.getElementById('modalDateDisplay').textContent = new Date(info.dateStr).toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            fetch(`/appointments/booked/${info.dateStr}`)
                .then(res => res.json())
                .then(data => {
                    const timeSelect = document.getElementById('timeSelect');
                    timeSelect.innerHTML = '<option value="">Choose your preferred time...</option>';
                    const times = ['8:00 AM','9:00 AM','10:00 AM','11:00 AM','1:00 PM','2:00 PM','3:00 PM','4:00 PM','5:00 PM'];
                    times.forEach(time => {
                        const opt = document.createElement('option');
                        opt.value = time;
                        opt.textContent = data.bookedTimes.includes(time) ? `${time} (Booked)` : time;
                        opt.disabled = data.bookedTimes.includes(time);
                        timeSelect.appendChild(opt);
                    });
                    document.getElementById('modalSlotsLeft').textContent = `${10 - data.bookedTimes.length} slots available`;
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

        // Service selection total price calculation
        document.querySelectorAll('.service-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateTotalPrice);
        });

        function updateTotalPrice() {
            let total = 0;
            document.querySelectorAll('.service-checkbox:checked').forEach(cb => {
                const serviceId = cb.value;
                total += servicePrices[serviceId] || 0;
            });

            const badge = document.getElementById('totalPriceBadge');
            if (total > 0) {
                badge.textContent = `₱${total}`;
                badge.style.display = 'inline';
            } else {
                badge.style.display = 'none';
            }
        }

        const updateModalEl = document.getElementById('updateModal');
        updateModalEl.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('updateTitle').textContent = button.getAttribute('data-title');
            document.getElementById('updateContent').textContent = button.getAttribute('data-content');
            document.getElementById('updateDate').textContent = button.getAttribute('data-date');
        });

        window.addEventListener('beforeunload', () => {
            if (appointmentModal) appointmentModal.dispose();
            if (statusModal) statusModal.dispose();
        });
    });
    </script>

    @include('partials.chatbot')
</x-app-layout>
