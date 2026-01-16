@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="row g-5">
        <!-- LEFT PANEL -->
        <div class="col-lg-3">
            <!-- DATE CARD -->
            <div class="glass-card position-relative overflow-hidden mb-4">
                <div class="glass-overlay"></div>
                <div class="card-body p-5 text-center">
                    <div class="h1 fw-bold text-white mb-1">{{ now()->format('d') }}</div>
                    <div class="h6 text-white-50 mb-2">{{ now()->format('M Y') }}</div>
                    <div class="h5 fw-light text-white">{{ now()->format('l') }}</div>
                </div>
            </div>

            <!-- SLOTS -->
            <div class="glass-card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-gradient-primary rounded-circle p-3 me-3">
                            <i class="bi bi-calendar-check fs-4 text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Today's Slots</h6>
                            <small class="text-muted">10 total capacity</small>
                        </div>
                    </div>
                    <div class="row text-center mb-4">
                        <div class="col-6">
                            <div class="h2 fw-bold text-danger">{{ $slotsTaken }}</div>
                            <small class="text-muted">Booked</small>
                        </div>
                        <div class="col-6">
                            <div class="h2 fw-bold text-success">{{ $slotsLeft }}</div>
                            <small class="text-muted">Available</small>
                        </div>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-gradient-danger" style="width: {{ ($slotsTaken/10)*100 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- LOCATION -->
            <div class="glass-card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-muted">📍 Location</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><i class="bi bi-clock me-2 text-primary"></i>Mon-Sun 8AM-5:30PM</li>
                        <li class="mb-2 d-flex align-items-start">
                            <i class="bi bi-geo-alt me-2 text-danger mt-1"></i>
                            <div>
                                <div class="fw-bold small">Dra. Charina's Eye Care</div>
                                <div class="text-muted">Ground Floor, Malasiqui, Pangasinan</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CALENDAR -->
        <div class="col-lg-6">
            <div class="glass-card h-100">
                <div class="card-body p-0">
                    <div id="calendar" style="height: 580px; border-radius: 0 0 20px 20px;"></div>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="col-lg-3">
            <!-- UPDATES -->
            <div class="glass-card mb-4">
                <div class="card-header border-0 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-megaphone me-2 text-warning"></i>Updates
                    </h6>
                </div>
                <div class="card-body p-3">
                    @forelse($updates as $update)
                        <div class="update-item p-3 rounded-3 mb-3 position-relative overflow-hidden">
                            <div class="update-badge">{{ $loop->index + 1 }}</div>
                            <a href="#" class="text-decoration-none stretched-link" 
                               data-bs-toggle="modal" data-bs-target="#updateModal"
                               data-title="{{ $update->title }}"
                               data-content="{{ $update->content }}"
                               data-date="{{ $update->created_at->format('M d, Y') }}">
                                <h6 class="fw-semibold mb-2 lh-sm">{{ $update->title }}</h6>
                                <p class="small text-muted mb-2 lh-sm">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($update->content), 60) }}
                                </p>
                                <small class="text-muted">{{ $update->created_at->diffForHumans() }}</small>
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-5 opacity-50">
                            <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                            <p class="mb-0">No updates yet</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- SERVICES -->
            <div class="glass-card">
                <div class="card-header border-0 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-list-check me-2 text-success"></i>Services
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="list-group list-group-flush">
                        @foreach($services as $service)
                            <div class="list-group-item px-0 border-0 py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-medium">{{ $service->service_name }}</span>
                                    <span class="h6 fw-bold text-success mb-0">₱{{ number_format($service->price) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Keep all your modals exactly the same as before --}}
{{-- [All modals from previous code stay identical] --}}

@push('styles')
<style>
:root {
    --glass-bg: rgba(255, 255, 255, 0.25);
    --glass-border: rgba(255, 255, 255, 0.18);
    --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.glass-card {
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    box-shadow: var(--glass-shadow);
    transition: all 0.3s ease;
    overflow: hidden;
}

.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.glass-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(135deg, rgba(13,110,253,0.3), rgba(40,167,69,0.2));
    z-index: 0;
}

.card-body { position: relative; z-index: 1; }

.update-item {
    background: rgba(255,255,255,0.7);
    transition: all 0.2s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.update-item:hover {
    background: rgba(255,255,255,0.9);
    transform: translateX(5px);
}

.update-badge {
    position: absolute;
    top: -10px; left: 15px;
    background: #ff6b6b;
    color: white;
    width: 24px; height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: bold;
    box-shadow: 0 4px 12px rgba(255,107,107,0.4);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

#calendar {
    background: rgba(255,255,255,0.9) !important;
    border-radius: 0 0 20px 20px !important;
}

.fc-daygrid-day.fc-blocked {
    background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%) !important;
    border: 2px solid #f44336 !important;
    opacity: 0.8 !important;
    pointer-events: none !important;
    position: relative;
}

.fc-daygrid-day.fc-blocked::after {
    content: '✗';
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    font-size: 16px;
    font-weight: bold;
    color: #d32f2f;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
    z-index: 2;
}

@media (max-width: 992px) {
    .glass-card { margin-bottom: 1.5rem; }
}
</style>
@endpush

{{-- Your existing JavaScript stays EXACTLY THE SAME --}}
@push('scripts')
{{-- [Copy your existing calendar script here - no changes needed] --}}
@endpush
@endsection
