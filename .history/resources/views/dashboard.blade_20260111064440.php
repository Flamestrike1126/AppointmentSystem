@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        {{-- LEFT SIDEBAR --}}
        <div class="col-xl-3 col-lg-4 col-md-12">
            <!-- Today -->
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4 bg-primary text-white rounded-3">
                    <h5 class="card-title mb-2">
                        <i class="bi bi-calendar4-week me-2"></i>Today
                    </h5>
                    <h3 class="mb-0 fw-bold">{{ now()->format('l, F d, Y') }}</h3>
                </div>
            </div>

            <!-- Slots -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h6 class="card-title mb-3">
                        <i class="bi bi-calendar-check text-primary me-2"></i>Today's Appointments
                    </h6>
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="h3 mb-0 fw-bold text-primary">{{ $slotsTaken }}/10</div>
                            <small class="text-muted">Booked</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-0 fw-bold text-success">{{ $slotsLeft }}</div>
                            <small class="text-muted">Available</small>
                        </div>
                    </div>
                    <div class="progress mt-3" style="height: 10px;">
                        <div class="progress-bar bg-primary" style="width: {{ ($slotsTaken/10)*100 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Office Hours -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h6 class="card-title mb-3">
                        <i class="bi bi-clock-history me-2 text-info"></i>Office Hours
                    </h6>
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2"><strong>Monday - Sunday</strong></li>
                        <li class="mb-2">8:00 AM - 5:30 PM</li>
                        <li class="mb-2 d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill me-2 text-danger"></i>
                            Ground Floor, Dra. Charina's Eye Care
                        </li>
                        <li class="mb-0">Malasiqui, Pangasinan</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- MAIN CALENDAR --}}
        <div class="col-xl-6 col-lg-8">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-gradient text-white p-4 rounded-top">
                    <h4 class="card-title mb-0 text-center">
                        <i class="bi bi-calendar3-event-fill me-2"></i>Appointment Calendar
                    </h4>
                </div>
                <div class="card-body p-0">
                    <div id="calendar" style="height: 550px;"></div>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDEBAR --}}
        <div class="col-xl-3 col-lg-12">
            <!-- Updates -->
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-warning text-dark py-3 rounded-top">
                    <h6 class="mb-0 fw-bold text-center">
                        <i class="bi bi-megaphone-fill me-2"></i>Dra. Charina Updates
                    </h6>
                </div>
                <div class="card-body p-3">
                    @forelse($updates as $update)
                        <div class="border-bottom py-3">
                            <a href="#" class="text-decoration-none" 
                               data-bs-toggle="modal" data-bs-target="#updateModal"
                               data-title="{{ $update->title }}"
                               data-content="{{ $update->content }}"
                               data-date="{{ $update->created_at->format('F d, Y') }}">
                                <h6 class="mb-1 fw-semibold text-dark">{{ $update->title }}</h6>
                                <p class="small text-muted mb-2">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($update->content), 70) }}
                                </p>
                                <small class="text-primary fw-medium">
                                    {{ $update->created_at->diffForHumans() }}
                                </small>
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash display-4 text-muted mb-3"></i>
                            <h6 class="text-muted">No updates available</h6>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Services -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-success text-white py-3 rounded-top">
                    <h6 class="mb-0 fw-bold text-center">💎 Services</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th class="text-end">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                    <tr>
                                        <td>{{ $service->service_name }}</td>
                                        <td class="text-success fw-bold text-end">₱{{ number_format($service->price) }}</td>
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

{{-- APPOINTMENT MODAL --}}
<div class="modal fade" id="appointmentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('appointments.store') }}">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-calendar-plus me-2"></i>
                        Book for <span id="modalDate" class="fw-bold"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="date" id="selectedDate">
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Slots available:</strong> {{ $slotsLeft }}
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Time Slot</label>
                        <select class="form-select" name="Time" id="timeSelect" required>
                            <option value="">Select time...</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="contact_number" 
                                   value="{{ Auth::user()->contact_number ?? '' }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Services</label>
                        @foreach($services as $service)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" 
                                       value="{{ $service->service_id }}" id="service{{ $service->service_id }}">
                                <label class="form-check-label" for="service{{ $service->service_id }}">
                                    {{ $service->service_name }} — ₱{{ number_format($service->price) }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Any special requirements..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>Confirm Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- UPDATE MODAL --}}
<div class="modal fade" id="updateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="updateTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" id="updateDate"></p>
                <div id="updateContent" class="text-dark"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- STATUS MODAL --}}
@if(session('appointment_status'))
<div class="modal fade show d-block" id="appointmentStatusModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-5">
            <div class="status-circle {{ session('appointment_status.type') === 'failed' ? 'failed' : 'success' }} mx-auto mb-4">
                {{ session('appointment_status.type') === 'failed' ? '✗' : '✓' }}
            </div>
            <h4 class="fw-bold mb-3 {{ session('appointment_status.type') === 'failed' ? 'text-danger' : 'text-success' }}">
                {{ session('appointment_status.title') }}
            </h4>
            <p class="text-muted mb-4">{{ session('appointment_status.message') }}</p>
            <button class="btn btn-primary" data-bs-dismiss="modal">OK</button>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
.status-circle {
    width: 100px; height: 100px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 48px; color: white; font-weight: bold;
}
.status-circle.success { background: linear-gradient(135deg, #28a745, #20c997); }
.status-circle.failed { background: linear-gradient(135deg, #dc3545, #fd7e14); }

#calendar { background: #fff; border-radius: 0 0 15px 15px; }
.fc-daygrid-day.fc-blocked { 
    background-color: #ffebee !important; 
    opacity: 0.7 !important; 
    pointer-events: none !important; 
    cursor: not-allowed !important;
    border: 2px solid #dc3545 !important;
}
.fc-daygrid-day.fc-blocked .fc-daygrid-day-number {
    color: #dc3545 !important; font-weight: bold !important;
}
.fc .fc-daygrid-day-number { font-size: 0.85rem !important; }
.fc .fc-toolbar-title { font-size: 1.1rem !important; }
.fc .fc-button { font-size: 0.8rem !important; padding: 0.3rem 0.6rem !important; }
</style>
@endpush

@push('scripts')
<script>
const blockedDates = @json($blockedDates);
const phHolidays = {
    '01-01': '🔔 New Year', '02-25': 'EDSA', '04-09': 'Kagitingan', '05-01': 'Labor Day',
    '06-12': '🇵🇭 Independence', '11-01': 'All Saints', '11-02': 'All Souls',
    '12-24': 'Xmas Eve', '12-25': '🎄 Christmas', '12-30': 'Rizal Day', '12-31': 'NYE'
};

document.addEventListener('DOMContentLoaded', function() {
    @if(session('appointment_status'))
        new bootstrap.Modal(document.getElementById('appointmentStatusModal')).show();
    @endif

    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: '100%',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
        dayMaxEvents: true,
        
        dayCellDidMount(info) {
            const dateStr = info.date.toISOString().split('T')[0];
            if (blockedDates.includes(dateStr)) {
                info.el.classList.add('fc-blocked');
                info.el.title = 'Admin blocked - Unavailable';
                const dayNum = info.el.querySelector('.fc-daygrid-day-number');
                if (dayNum) dayNum.innerHTML = '✗';
            }
        },

        events(fetchInfo, successCallback) {
            const events = [];
            
            // Blocked dates
            blockedDates.forEach(date => {
                events.push({
                    title: 'BLOCKED', start: date, display: 'background',
                    backgroundColor: '#dc3545', classNames: ['fc-blocked']
                });
            });

            // Holidays (simplified)
            let current = new Date(fetchInfo.start);
            const end = new Date(fetchInfo.end);
            while (current <= end) {
                const monthDay = `${String(current.getMonth()+1).padStart(2,'0')}-${String(current.getDate()).padStart(2,'0')}`;
                if (phHolidays[monthDay]) {
                    events.push({
                        title: phHolidays[monthDay], 
                        start: current.toISOString().split('T')[0],
                        display: 'background',
                        backgroundColor: '#ffc107',
                        classNames: ['fc-holiday']
                    });
                }
                current.setDate(current.getDate() + 1);
            }
            successCallback(events);
        },

        dateClick(info) {
            if (blockedDates.includes(info.dateStr)) {
                return alert('🚫 This date is blocked by admin.');
            }
            openBookingModal(info);
        }
    });
    calendar.render();

    window.openBookingModal = function(info) {
        document.getElementById('selectedDate').value = info.dateStr;
        document.getElementById('modalDate').textContent = new Date(info.dateStr).toLocaleDateString('en-US', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
        });

        fetch(`/appointments/booked/${info.dateStr}`)
            .then(res => res.json())
            .then(data => {
                const timeSelect = document.getElementById('timeSelect');
                timeSelect.innerHTML = '<option value="">Select time...</option>';
                const times = ['8:00 AM','9:00 AM','10:00 AM','11:00 AM','1:00 PM','2:00 PM','3:00 PM','4:00 PM','5:00 PM'];
                times.forEach(time => {
                    const opt = document.createElement('option');
                    opt.value = time;
                    opt.textContent = data.bookedTimes.includes(time) ? `${time} (Booked)` : time;
                    opt.disabled = data.bookedTimes.includes(time);
                    timeSelect.appendChild(opt);
                });
                new bootstrap.Modal(document.getElementById('appointmentModal')).show();
            });
    };

    // Update modal
    document.getElementById('updateModal').addEventListener('show.bs.modal', function(event) {
        const btn = event.relatedTarget;
        document.getElementById('updateTitle').textContent = btn.dataset.title;
        document.getElementById('updateContent').textContent = btn.dataset.content;
        document.getElementById('updateDate').textContent = btn.dataset.date;
    });
});
</script>
@endpush
@endsection
