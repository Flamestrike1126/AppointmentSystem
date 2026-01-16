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
        *{margin:0;padding:0;box-sizing:border-box}body{font-size:13px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background:#f8f9fa}.layout-container{padding:5px 0}.layout-row{--bs-gutter-x:0.25rem;row-gap:.25rem}.sidebar{width:100%;height:70px;padding:.5rem .75rem;border-radius:6px;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.06);display:flex;flex-direction:column;justify-content:center;font-size:.78rem}.sidebar-title{font-weight:600;color:#374151;font-size:.75rem;margin-bottom:1px}.sidebar-text{color:#6b7280;font-size:.72rem}.status-card{height:60px;padding:.75rem .5rem;border-radius:6px;background:#ecfdf5;color:#166534;text-align:center;font-size:.75rem;display:flex;align-items:center;justify-content:center}.services-table{font-size:.7rem;margin:0}.services-table th,.services-table td{padding:.25rem .2rem;font-size:.7rem}.services-table th{font-weight:600;color:#fff;background:#6b7280}.update-item{padding:.25rem 0;font-size:.75rem;border-bottom:.5px solid #f3f4f6}.update-item:last-child{border-bottom:none}a.update-item{color:#374151;text-decoration:none}a.update-item:hover{color:#1f2937;background:#f9fafb;padding-left:.25rem;transition:all .1s}.calendar-container{padding:1rem;border-radius:8px;background:#fff;box-shadow:0 2px 4px rgba(0,0,0,.05)}@media(max-width:768px){.col-md-3,.col-md-6{width:100%!important;margin-bottom:.25rem}}
    </style>
</head>
<body>
    @include('layouts.navigation')
    
    <div class="layout-container">
        <div class="container-fluid px-2">
            <div class="row layout-row">

                <!-- LEFT - NO SPACE -->
                <div class="col-md-3 pe-1">
                    <div class="sidebar">
                        <div class="sidebar-title">Today</div>
                        <div class="sidebar-text fw-bold">{{ now()->format('M d, Y') }}</div>
                    </div>
                    <div class="sidebar">
                        <div class="sidebar-title">Schedule</div>
                        <div class="sidebar-text">0/10 booked</div>
                    </div>
                    <div class="sidebar">
                        <div class="sidebar-title">Hours</div>
                        <div class="sidebar-text">8AM-5:30PM</div>
                    </div>
                    <div class="status-card"><i class="fas fa-check me-1"></i>Ready</div>
                </div>

                <!-- CENTER -->
                <div class="col-md-6 px-2">
                    @isset($slot) {{ $slot }} @endisset
                    @yield('content')
                </div>

                <!-- RIGHT - NO SPACE -->
                <div class="col-md-3 ps-1">
                    <div class="sidebar">
                        <div class="sidebar-title text-center mb-1">Updates</div>
                        <div class="update-item"><strong>test</strong></div>
                        <div class="update-item"><strong>Mental Hospital</strong></div>
                        <div class="update-item"><strong>Hello Test</strong></div>
                    </div>
                    <div class="sidebar">
                        <div class="sidebar-title text-center mb-1">Services</div>
                        <table class="table services-table mb-0">
                            <thead><tr><th>Service</th><th>Price</th></tr></thead>
                            <tbody>
                                <tr><td>Eye Exam</td><td>₱350</td></tr>
                                <tr><td>Eyewear</td><td>₱700</td></tr>
                                <tr><td>Specialized</td><td>₱500</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('partials.chatbot')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
