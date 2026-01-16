<x-app-layout>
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
            <!-- LEFT PANEL -->
            <div class="col-lg-3 col-md-4">
                <!-- STATUS CARD -->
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

                <!-- INFO CARDS -->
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
                <div class="calendar-card shadow-xl border-0 rounded-4 overflow-hidden bg-white bg-opacity-95 backdrop-blur" style="height: 600px;">
                    <div class="p-4 border-bottom bg-light">
                        <h3 class="mb-0 fw-bold text-dark d-flex align-items-center justify-content-between">
                            <span>📅 Appointment Calendar</span>
                            <div class="availability-badge px-3 py-2 rounded-pill {{ $slotsLeft > 0 ? 'bg-success bg-opacity-20 text-success' : 'bg-danger bg-opacity-20 text-danger' }}">
                                {{ $slotsLeft }} Slots Left Today
                            </div>
                        </h3>
                    </div>
                    <div id="calendar" class="p-3" style="height: calc(100% - 80px);"></div>
                </div>
            </div>

            <!-- RIGHT PANEL -->
            <div class="col-lg-3">
                <!-- UPDATES -->
                <div class="updates-card shadow-lg border-0 rounded-3 bg-white bg-opacity-95 backdrop-blur mb-4" style="height: calc(50% - 0.5rem);">
                    <div class="p-4 border-bottom bg-gradient-primary text-white">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="fas fa-bullhorn me-2"></i>Dra. Charina Updates
                        </h5>
                    </div>
                    <div class="updates-list p-3" style="max-height: 300px; overflow-y: auto;">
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
                <div class="services-card shadow-lg border-0 rounded-3 bg-white bg-opacity-95 backdrop-blur" style="height: calc(50% - 0.5rem);">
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

<!-- COMPLETE MODALS -->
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

<!-- STYLES -->
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.hero-card { background: rgba(255,255,255,0.15); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.2); }
.status-badge { backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); font-weight: 500; }
.status-card { position: sticky; top: 20px; z-index: 10; }
.pending-status { background: var(--warning-gradient); border-left: 5px solid #ff6b6b; }
.ready-status { background: var(--success-gradient); }
.status-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
.status-icon.pending { background: rgba(255,193,7,0.3); }
.status-icon.ready { background: rgba(40,167,69,0.3); }
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.875rem; }
.info-grid-cards { display: grid; grid-template-columns: 1fr; gap: 1rem; }
.availability-badge { font-size: 0.875rem; font-weight: 600; }
.status-circle { width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 50px; margin: 0 auto; color: white; }
.status-circle.success { background-color: #28a745; }
.status-circle.failed { background-color: #dc3545; }
.update-item:hover { background: rgba(0,123,255,0.05); border-radius: 0.5rem; margin: 0 -0.75rem; padding: 0.75rem; }
.fc-button { border-radius: 0.75rem !important; border: none !important; background: var(--primary-gradient) !important; color: white !important; }
.fc-button:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(102,126,234,0.4); }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.status-card, .calendar-card, .updates-card, .services-card { animation: fadeInUp 0.6s ease-out; }
.hero-card { animation: fadeInUp 0.8s ease-out; }
@media (max-width: 768px) { .calendar-card { height: 450px !important; } }
</style>

<!-- SCRIPTS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const blockedDates = @json($blockedDates);
    
    // Show status modal if exists
    setTimeout(() => {
        const statusModalEl = document.getElementById('appointmentStatusModal');
        if (statusModalEl) {
            new bootstrap.Modal(statusModalEl).show();
        }
    }, 500);

    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: '100%',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
        dayMaxEvents: true,
        dayCellDidMount: function(info) {
            const dateStr = info.date.toISOString().split('T')[0];
            if (blockedDates.includes(dateStr)) {
                info.el.classList.add('fc-blocked');
                info.el.style.pointerEvents = 'none';
                const dayNumEl = info.el.querySelector('.fc-daygrid-day-number');
                if (dayNumEl) {
                    dayNumEl.innerHTML = '✗';
                    dayNumEl.style.color = '#dc3545';
                }
            }
        },
        dateClick: function(info) {
            if (blockedDates.includes(info.dateStr)) {
                alert('❌ Date unavailable');
                return;
            }
            alert(`Selected: ${info.dateStr}\n\n📱 Contact clinic to book: 0917 123 4567`);
        }
    });
    calendar.render();
});
</script>

@include('partials.chatbot')
</x-app-layout>
