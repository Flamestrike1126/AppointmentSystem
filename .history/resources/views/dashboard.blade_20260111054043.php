<x-app-layout>
    <div class="py-5" style="padding-top: 30px;">
        <div class="container">
            <div class="row g-4">
                <!-- LEFT SIDEBAR (unchanged) -->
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
                        <!-- ✅ FIXED: Calendar container -->
                        <div id="calendar" style="height: 500px; background: #f8f9fa;"></div>
                    </div>
                </div>

                <!-- RIGHT SIDEBAR (unchanged) -->
                <div class="col-md-3">
                    <div class="mb-4 p-3 bg-light rounded-lg shadow-sm">
                        <div class="fw-bold text-center mb-2">Dra. Charina Updates</div>
                        @forelse($updates as $update)
                            <div class="border-bottom py-2">
                                <a href="#" class="text-decoration-none"
                                   data-bs-toggle="modal" data-bs-target="#updateModal"
                                   data-title="{{ $update->title }}"
                                   data-content="{{ $update->content }}"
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

    <!-- ✅ FIXED: FullCalendar CSS & JS in HEAD section (BEFORE closing body) -->
    @push('styles')
        <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.css' rel='stylesheet'/>
    @endpush

    @push('scripts')
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.js'></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const blockedDates = @json($blockedDates || []);
            
            // Philippine holidays pattern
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

            let calendar = null;

            // Generate holidays function
            function generateHolidays(start, end) {
                const holidays = [];
                let currentDate = new Date(start);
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

            // ✅ FIXED: Initialize calendar after confirming FullCalendar is loaded
            function initCalendar() {
                if (typeof FullCalendar === 'undefined') {
                    console.error('FullCalendar not loaded');
                    setTimeout(initCalendar, 100); // Retry after 100ms
                    return;
                }

                const calendarEl = document.getElementById('calendar');
                if (!calendarEl) {
                    console.error('Calendar element not found');
                    return;
                }

                calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    height: 500,
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    dayMaxEvents: true,
                    events: function(fetchInfo, successCallback, failureCallback) {
                        // Blocked dates
                        const blockedEvents = blockedDates.map(date => ({
                            title: 'Blocked',
                            start: date,
                            allDay: true,
                            display: 'background',
                            backgroundColor: '#dc3545',
                            textColor: 'white',
                            extendedProps: { isBlocked: true }
                        }));

                        // Holidays
                        const holidays = generateHolidays(fetchInfo.startStr, fetchInfo.endStr);

                        successCallback([...blockedEvents, ...holidays]);
                    },
                    dateClick: function(info) {
                        const dateStr = info.dateStr;
                        
                        // Check blocked dates
                        if (blockedDates.includes(dateStr)) {
                            alert('⚠️ This date is blocked and unavailable.');
                            return;
                        }

                        // Check holidays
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
                console.log('✅ Calendar rendered successfully');
            }

            // Modal functions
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
                    }).catch(console.error);
            }

            function showModal() {
                const modalElement = document.getElementById('appointmentModal');
                if (modalElement) {
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                }
            }

            // Initialize calendar
            initCalendar();

            // Status modal
            @if(session('appointment_status'))
                const statusModalEl = document.getElementById('appointmentStatusModal');
                if (statusModalEl) {
                    new bootstrap.Modal(statusModalEl).show();
                }
            @endif

            // Update modal
            document.getElementById('updateModal')?.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                document.getElementById('updateTitle').textContent = button.getAttribute('data-title');
                document.getElementById('updateContent').textContent = button.getAttribute('data-content');
                document.getElementById('updateDate').textContent = button.getAttribute('data-date');
            });
        });
        </script>
    @endpush

    @include('partials.chatbot')
</x-app-layout>
