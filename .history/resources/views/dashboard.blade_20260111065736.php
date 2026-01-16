<x-app-layout>
    <style>
        /* Professional Clinic Theme */
        :root {
            --clinic-primary: #0d6efd;
            --clinic-bg: #f8f9fa;
        }

        body { background-color: var(--clinic-bg); }

        /* Remove "White Space" by ensuring equal column heights */
        .dashboard-row { display: flex; flex-wrap: wrap; }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 1.5rem;
            height: 100%; /* Force height to fill column */
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0,0,0,.05);
            font-weight: 700;
            padding: 1rem;
            color: #333;
        }

        /* Calendar Styling */
        #calendar {
            background: #fff;
            padding: 10px;
            border-radius: 8px;
        }

        .fc .fc-toolbar-title { font-size: 1.2rem !important; font-weight: bold; }
        .fc .fc-button-primary { background-color: var(--clinic-primary); border: none; }
        
        /* Status Circle for Modals */
        .status-circle {
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 40px; margin: 0 auto; color: white;
        }
        .status-circle.success { background-color: #198754; }
        .status-circle.failed { background-color: #dc3545; }

        /* Custom Table for Services */
        .services-table thead { background-color: #f1f4f9; }
        .services-table td { vertical-align: middle; padding: 12px 8px; }

        /* Calendar Grid Logic */
        .fc-blocked { background-color: #ffeef0 !important; cursor: not-allowed !important; opacity: 0.8; }
        .fc-holiday { background-opacity: 0.1; }
    </style>

    <div class="container-fluid py-4 px-lg-5">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="bg-white p-3 rounded-3 shadow-sm d-flex justify-content-between align-items-center border-start border-primary border-4">
                    <div>
                        <h5 class="mb-0 fw-bold">Patient Dashboard</h5>
                        <small class="text-muted"><i class="bi bi-calendar"></i> {{ now()->format('l, F d, Y') }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary rounded-pill px-3 py-2">
                             Remaining Slots: {{ $slotsLeft }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 dashboard-row">
            
            <div class="col-lg-3 col-md-4">
                <div class="card">
                    <div class="card-header">Appointments Summary</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="small text-muted d-block">Daily Booking Capacity</label>
                            <span class="h5 fw-bold text-primary">{{ $slotsTaken }}/10</span>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: {{ ($slotsTaken/10)*100 }}%"></div>
                            </div>
                        </div>
                        <hr>
                        <div class="small">
                            <p class="mb-1"><strong>Hours:</strong> Mon - Sun (8am - 5:30pm)</p>
                            <p class="mb-0"><strong>Location:</strong> Ground Floor, Dra. Charina's Eye Care, Malasiqui</p>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">List of Services</div>
                    <div class="p-0">
                        <table class="table services-table table-hover mb-0">
                            <thead>
                                <tr class="small text-muted uppercase">
                                    <th class="ps-3">Service</th>
                                    <th class="text-end pe-3">Price</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @foreach($services as $service)
                                    <tr>
                                        <td class="ps-3 fw-medium">{{ $service->service_name }}</td>
                                        <td class="text-end pe-3 text-success fw-bold">₱{{ number_format($service->price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Appointment Calendar</span>
                        <small class="fw-normal text-muted">Click a date to book</small>
                    </div>
                    <div class="card-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-12">
                <div class="card">
                    <div class="card-header">Clinic Updates</div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush overflow-auto" style="max-height: 500px;">
                            @forelse($updates as $update)
                                <a href="#" class="list-group-item list-group-item-action py-3 border-0 border-bottom"
                                   data-bs-toggle="modal" data-bs-target="#updateModal"
                                   data-title="{{ $update->title }}"
                                   data-content="{{ $update->content }}"
                                   data-date="{{ $update->created_at->format('F d, Y') }}">
                                    <div class="fw-bold text-primary mb-1">{{ $update->title }}</div>
                                    <p class="small text-muted mb-1 text-truncate">
                                        {{ strip_tags($update->content) }}
                                    </p>
                                    <small class="text-xs text-muted">{{ $update->created_at->diffForHumans() }}</small>
                                </a>
                            @empty
                                <div class="text-center py-5">
                                    <p class="text-muted">No updates at this time.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow-lg border-0">
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold text-dark">
                            Set Appointment: <span id="modalDate" class="text-primary"></span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="date" id="selectedDate">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Select Time Slot</label>
                                <select class="form-select shadow-sm" name="Time" id="timeSelect" required>
                                    <option value="">Loading...</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="text" class="form-control shadow-sm" name="contact_number" 
                                       value="{{ Auth::user()->contact_number ?? '' }}" required placeholder="09123456789">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Select Services</label>
                                <div class="bg-light p-3 rounded border">
                                    <div class="row">
                                        @foreach($services as $service)
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="services[]" value="{{ $service->service_id }}" id="svc-{{ $service->service_id }}">
                                                <label class="form-check-label small" for="svc-{{ $service->service_id }}">
                                                    {{ $service->service_name }} (₱{{ $service->price }})
                                                </label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Notes for the Doctor</label>
                                <textarea class="form-control shadow-sm" name="notes" rows="3" placeholder="Any symptoms or concerns?"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Confirm Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="updateTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-primary fw-bold" id="updateDate"></p>
                    <div id="updateContent" class="text-muted" style="white-space: pre-line; line-height: 1.6;"></div>
                </div>
            </div>
        </div>
    </div>

    @if(session('appointment_status'))
    <div class="modal fade" id="appointmentStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4 border-0">
                <div class="status-circle {{ session('appointment_status.type') === 'failed' ? 'failed' : 'success' }}">
                    {{ session('appointment_status.type') === 'failed' ? '✕' : '✓' }}
                </div>
                <h4 class="fw-bold mt-3 {{ session('appointment_status.type') === 'failed' ? 'text-danger' : 'text-success' }}">
                    {{ session('appointment_status.title') }}
                </h4>
                <p class="text-muted">{{ session('appointment_status.message') }}</p>
                <button class="btn btn-dark w-100 mt-3 py-2" data-bs-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const blockedDates = @json($blockedDates);
        const phHolidays = {
            '01-01': 'New Year', '04-09': 'Kagitingan', '05-01': 'Labor Day', 
            '06-12': 'Independence', '12-25': 'Christmas', '12-31': 'NYE'
        };

        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 600,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth'
            },
            dayCellDidMount: function(info) {
                const dateStr = info.date.toISOString().split('T')[0];
                if (blockedDates.includes(dateStr)) {
                    info.el.classList.add('fc-blocked');
                    const dayNum = info.el.querySelector('.fc-daygrid-day-number');
                    if (dayNum) dayNum.innerHTML = '<span class="text-danger small">✕</span>';
                }
            },
            dateClick: function(info) {
                if (blockedDates.includes(info.dateStr)) {
                    alert('This date is unavailable.');
                    return;
                }
                openBookingModal(info);
            }
        });
        calendar.render();

        // Check for Status Modal
        @if(session('appointment_status'))
            new bootstrap.Modal(document.getElementById('appointmentStatusModal')).show();
        @endif

        function openBookingModal(info) {
            document.getElementById('selectedDate').value = info.dateStr;
            document.getElementById('modalDate').textContent = info.dateStr;
            
            // Fetch logic remains same as your original
            fetch(`/appointments/booked/${info.dateStr}`)
                .then(res => res.json())
                .then(data => {
                    const timeSelect = document.getElementById('timeSelect');
                    timeSelect.innerHTML = '<option value="">-- Choose a Time --</option>';
                    const times = ['8:00 AM','9:00 AM','10:00 AM','11:00 AM','1:00 PM','2:00 PM','3:00 PM','4:00 PM','5:00 PM'];
                    times.forEach(time => {
                        const opt = document.createElement('option');
                        opt.value = time;
                        const isBooked = data.bookedTimes.includes(time);
                        opt.textContent = isBooked ? `${time} (Full)` : time;
                        opt.disabled = isBooked;
                        timeSelect.appendChild(opt);
                    });
                    new bootstrap.Modal(document.getElementById('appointmentModal')).show();
                });
        }

        // Handle Update Modal Content
        const updateModalEl = document.getElementById('updateModal');
        updateModalEl.addEventListener('show.bs.modal', function(event) {
            const btn = event.relatedTarget;
            document.getElementById('updateTitle').textContent = btn.getAttribute('data-title');
            document.getElementById('updateContent').textContent = btn.getAttribute('data-content');
            document.getElementById('updateDate').textContent = btn.getAttribute('data-date');
        });
    });
    </script>

    @include('partials.chatbot')
</x-app-layout>