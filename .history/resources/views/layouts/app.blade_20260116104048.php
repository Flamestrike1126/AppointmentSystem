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
        /* SIMPLE + TINY spacing */
        body{font-size:14px}.main-container{padding:10px 0}.sidebar{padding:.75rem;border-radius:8px;margin-bottom:.75rem;box-shadow:0 1px 3px rgba(0,0,0,.1)}.sidebar-title{font-size:.85rem;font-weight:600;margin-bottom:.25rem;color:#333}.sidebar-text{font-size:.8rem;color:#666}.status-card{padding:1rem;text-align:center;border-radius:8px}.status-ready{background:#e8f5e8;color:#166534}.status-warning{background:#fef3c7;color:#92400e}.services-table{font-size:.75rem}.services-table th,.services-table td{padding:.4rem .3rem}.services-table th{font-weight:600;color:#fff;background:#495057}.update-item{padding:.4rem 0;font-size:.8rem}.calendar-container{padding:1.5rem;border-radius:10px;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.08)}@media(max-width:768px){.col-md-3,.col-md-6{width:100%;margin-bottom:.75rem}}
    </style>
</head>
<body class="bg-light">
    @include('layouts.navigation')
    
    <div class="main-container">
        <div class="container">
            <div class="row g-2">

                <!-- LEFT - TINY -->
                <div class="col-md-3">
                    <div class="sidebar bg-white">
                        <div class="sidebar-title">Today</div>
                        <div class="sidebar-text fw-bold">{{ now()->format('M d, Y') }}</div>
                    </div>
                    
                    <div class="sidebar bg-white">
                        <div class="sidebar-title">Schedule</div>
                        <div class="sidebar-text">0/10 booked</div>
                        <div class="sidebar-text">10 slots left</div>
                    </div>
                    
                    <div class="sidebar bg-white">
                        <div class="sidebar-title">Hours</div>
                        <div class="sidebar-text">Mon-Sun 8AM-5:30PM</div>
                        <div class="sidebar-text text-primary">Malasiqui, Pangasinan</div>
                    </div>
                    
                    <div class="status-card status-ready">
                        <i class="fas fa-check-circle fa-lg mb-1"></i><br>
                        <small>Ready to Book</small>
                    </div>
                </div>

                <!-- CENTER -->
                <div class="col-md-6">
                    @isset($slot) {{ $slot }} @endisset
                    @yield('content')
                </div>

                <!-- RIGHT - TINY -->
                <div class="col-md-3">
                    <div class="sidebar bg-white">
                        <div class="sidebar-title text-center mb-2">Updates</div>
                        <div class="update-item"><strong>test</strong></div>
                        <div class="update-item"><strong>Mental Hospital</strong></div>
                        <div class="update-item"><strong>Hello Test</strong></div>
                    </div>
                    
                    <div class="sidebar bg-white">
                        <div class="sidebar-title text-center mb-2">Services</div>
                        <table class="table services-table mb-0">
                            <thead><tr><th>Service</th><th>Price</th></tr></thead>
                            <tbody>
                                <tr><td>Eyewear</td><td>₱700</td></tr>
                                <tr><td>Exam</td><td>₱350</td></tr>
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
