<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @stack('styles')
    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* 🔥 PROFESSIONAL TIGHT LAYOUT */
        .clinic-container{padding:0}.clinic-row{--bs-gutter-x:0.5rem}.clinic-card{margin-bottom:1rem;padding:1rem;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);background:#fff;border:none;transition:all .2s}.clinic-card:hover{box-shadow:0 4px 16px rgba(0,0,0,0.12);transform:translateY(-2px)}.clinic-title{font-size:1.1rem;font-weight:700;color:#1a1a1a;margin-bottom:.75rem}.clinic-text{font-size:.9rem;color:#666;line-height:1.4}.clinic-success{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%)!important;color:#fff!important}.clinic-warning{background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%)!important;color:#fff!important}.clinic-services thead th{padding:.5rem .75rem;font-weight:600;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;border:none}.clinic-services tbody td{padding:.5rem .75rem;border-color:#e9ecef;font-size:.85rem}.clinic-badge{padding:.25rem .75rem;border-radius:20px;font-size:.8rem;font-weight:600}.status-ready{background:#10b981;color:#fff}.status-pending{background:#f59e0b;color:#fff}#calendar{min-height:480px;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.1)}@media (max-width:768px){.col-md-3,.col-md-6{width:100%!important;margin-bottom:1rem}}
    </style>
</head>
<body class="bg-light">
    @include('layouts.navigation')
    
    <!-- 🔥 TIGHT PROFESSIONAL 3-COLUMN -->
    <div class="clinic-container py-3">
        <div class="container-fluid">
            <div class="row clinic-row g-3">
                
                <!-- LEFT PANEL -->
                <div class="col-md-3">
                    <div class="clinic-card">
                        <div class="clinic-title"><i class="fas fa-calendar-day me-2"></i>Today</div>
                        <div class="clinic-text fw-bold">{{ now()->format('l, F d, Y') }}</div>
                    </div>
                    
                    <div class="clinic-card">
                        <div class="clinic-title"><i class="fas fa-clock me-2"></i>Today's Schedule</div>
                        <div class="clinic-text">0/10 <span class="badge clinic-badge status-ready">Booked</span></div>
                        <div class="clinic-text">Slots left: <span class="fw-bold text-primary">10</span></div>
                    </div>
                    
                    <div class="clinic-card">
                        <div class="clinic-title"><i class="fas fa-building me-2"></i>Office Hours</div>
                        <div class="clinic-text">Mon - Sun</div>
                        <div class="clinic-text">8:00 AM - 5:30 PM</div>
                        <div class="clinic-text text-primary">Dra. Charina's Eye Care<br>Malasiqui, Pangasinan</div>
                    </div>
                    
                    <div class="clinic-card clinic-success text-center">
                        <i class="fas fa-check-circle fs-1 mb-2 opacity-75"></i>
                        <div class="fw-bold fs-5 mb-1">Ready to Book</div>
                        <div class="clinic-text">No pending appointments</div>
                    </div>
                </div>

                <!-- CENTER - CONTENT -->
                <div class="col-md-6">
                    @isset($slot) {{ $slot }} @endisset
                    @yield('content')
                </div>

                <!-- RIGHT PANEL -->
                <div class="col-md-3">
                    <div class="clinic-card">
                        <div class="clinic-title text-center mb-3">📢 Dra. Charina Updates</div>
                        <div class="d-flex flex-column gap-2">
                            <a href="#" class="text-decoration-none p-2 rounded hover-shadow" data-bs-toggle="modal" data-bs-target="#updateModal" data-title="test" data-content="test" data-date="Jan 16, 2026">
                                <strong>test</strong>
                            </a>
                            <a href="#" class="text-decoration-none p-2 rounded hover-shadow" data-bs-toggle="modal" data-bs-target="#updateModal" data-title="Mental Hospital" data-content="Mental Hospital" data-date="Jan 16, 2026">
                                <strong>Mental Hospital</strong>
                            </a>
                            <a href="#" class="text-decoration-none p-2 rounded hover-shadow" data-bs-toggle="modal" data-bs-target="#updateModal" data-title="Hello Test" data-date="Jan 16, 2026">
                                <strong>Hello Test</strong>
                            </a>
                        </div>
                    </div>

                    <div class="clinic-card">
                        <div class="clinic-title text-center mb-3">💎 Services</div>
                        <div class="table-responsive clinic-services">
                            <table class="table table-sm mb-0">
                                <thead><tr><th>Service</th><th>Price</th></tr></thead>
                                <tbody>
                                    <tr><td>Eyewear</td><td>₱700</td></tr>
                                    <tr><td>Prescription</td><td>₱150</td></tr>
                                    <tr><td>Examination</td><td>₱350</td></tr>
                                    <tr><td>Specialized</td><td>₱500</td></tr>
                                    <tr><td>Diagnostic</td><td>₱600</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Modal -->
    <div class="modal fade" id="updateModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h6 class="modal-title fw-bold" id="updateTitle">Update</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-3">
                    <small class="text-muted mb-2 d-block" id="updateDate"></small>
                    <div id="updateContent" class="fw-medium"></div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.chatbot')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded',()=>{const e=document.getElementById('updateModal');e&&e.addEventListener('show.bs.modal',e=>{const t=e.relatedTarget;document.getElementById('updateTitle').textContent=t.dataset.title,document.getElementById('updateContent').textContent=t.dataset.content,document.getElementById('updateDate').textContent=t.dataset.date})});
    </script>
</body>
</html>
