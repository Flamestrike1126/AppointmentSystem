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
                        <!-- FIXED: Removed conflicting padding and border -->
                        <div id="calendar" style="height: 500px;"></div>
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

    <!-- MODALS (keeping all existing modals unchanged) -->
    <!-- APPOINTMENT FORM MODAL -->
    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            Set Appointment for <span id="modalDate"></span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="date" id="selectedDate">
                        <div class="alert alert-info">
                            Available slots: {{ $slotsLeft }}
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Choose Time</label>
                            <select class="form-select" name="Time" id="timeSelect" required>
                                <option value="">Loading...</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Email Address</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" name="contact_number" 
                                   value="{{ Auth::user()->contact_number ?? '' }}" required>
                        </div>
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
                        <div class="mb-3">
                            <label class="form-label fw-bold">Notes (Optional)</label>
                            <textarea class="form-control" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-success">Confirm Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

    <!-- FIXED CSS - Moved above scripts and simplified -->
    <style>
        .status-circle {
            width: 100px; height: 100px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 50px; margin: 0 auto; color: white;
        }
        .status-circle.success { background-color: #28a745; }
        .status-circle.failed { background-color: #dc3545; }
        
        /* Calendar specific fixes */
        #calendar {
            min-height: 450px !important;
        }
        .fc { 
            font-size: 0.9em !important;
        }
    </style>

    <!-- FIXED SCRIPTS - Proper order and complete functions -->
    <!-- Load FullCalendar FIRST -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.js'></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Global blocked dates
        const blockedDates = @json($blockedDates || []);

        // FIXED: Single DOMContentLoaded with ALL functions defined BEFORE calendar init
        document.addEventListener('DOMContentLoaded', function () {
            let appointmentModal = null;
            let statusModal = null;
            let calendar = null; // Declare globally

            // Philippine Holidays Pattern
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

            // Status modal
            @if(session('appointment_status'))
                const statusModalEl = document.getElementById('appointmentStatusModal');
                if (statusModalEl) {
                    statusModal = new bootstrap.Modal(statusModalEl);
                    statusModal.show();
                }
            @endif

            // FIXED: Generate holidays function (MOVED BEFORE calendar init)
            function generateHolidays(start, end) {
                const holidays = [];
                const currentDate = new Date(start);
                const endDate = new Date(end);
                
                while (currentDate <= endDate) {
                    const year = currentDate.getFullYear();
                    const month = String(currentDate.getMonth() + 1).padStart(2, '0');
                    const day = String(currentDate.getDate()).padStart(2, '0');
                    const monthDay = `${month}-${day}`;
                    
                    if (phHolidaysPattern[monthDay]) {
                        const holiday = phHolidaysPattern[monthDay];
                        holidays.push({
                            title: holiday.title,
                            start: `${year}-${monthDay}`,
                            backgroundColor: holiday.color,
                            textColor: 'white',
                            classNames: ['fc-holiday'],
                            extendedProps: { isHoliday: true }
                        });
                    }
                    currentDate.setDate(currentDate.getDate() + 1);
                }
                return holidays;
            }

            // FIXED: Open booking modal function (MOVED BEFORE calendar init)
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
                            const option = document.createElement('option');
                            option.value = time;
                            option.textContent = data.bookedTimes.includes(time) ? `${time} (Booked)` : time;
                            option.disabled = data.bookedTimes.includes(time);
                            timeSelect.appendChild(option);
                        });

                        showModal();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error loading slots. Please try again.');
                    });
            }

            // FIXED: Show modal function (MOVED BEFORE calendar init)
            function showModal() {
                const modalElement = document.getElementById('appointmentModal');
                if (appointmentModal) appointmentModal.dispose();
                
                appointmentModal = new bootstrap.Modal(modalElement, { backdrop: true, keyboard: true });
                appointmentModal.show();
            }

            // FIXED: Initialize calendar AFTER all functions are defined
            const calendarEl = document.getElementById('calendar');
            if (calendarEl) {
                calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    height: '100%',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    dayMaxEvents: true,
                    
                    datesSet: function(info) {
                        const start = info.start;
                        const end = info.end;

                        // Mark blocked dates
                        const blockedEvents = blockedDates.map(date => ({
                            title: 'Blocked',
                            start: date,
                            allDay: true,
                            display: 'background',
                            backgroundColor: '#dc3545',
                            textColor: 'white',
                            extendedProps: { isBlocked: true }
                        }));

                        // Remove old blocked events
                        calendar.getEvents().forEach(event => {
                            if (event.extendedProps.isBlocked) event.remove();
                        });

                        // Add new blocked events
                        blockedEvents.forEach(event => {
                            calendar.addEvent(event);
                        });

                        // Add holidays
                        const holidays = generateHolidays(start, end);
                        calendar.addEventSource(holidays);
                    },

                    dateClick: function(info) {
                        const dateStr = info.dateStr;

                        if (blockedDates.includes(dateStr)) {
                            alert('⚠️ This date is blocked and unavailable.');
                            return;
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
            }

            // Update modal handler
            const updateModalEl = document.getElementById('updateModal');
            if (updateModalEl) {
                updateModalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    document.getElementById('updateTitle').textContent = button.getAttribute('data-title');
                    document.getElementById('updateContent').textContent = button.getAttribute('data-content');
                    document.getElementById('updateDate').textContent = button.getAttribute('data-date');
                });
            }
        });
    </script>

    @include('partials.chatbot')
</x-app-layout>
