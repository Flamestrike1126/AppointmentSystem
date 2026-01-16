<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>
    
    <!-- Basic fonts only -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8f9fa; 
            font-size: 14px;
            line-height: 1.5;
        }
        
        .sidebar {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
        }
        
        .sidebar-title {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .sidebar-text {
            font-size: 12px;
            color: #666;
        }
        
        .status-ready {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            text-align: center;
            padding: 0.75rem;
            border-radius: 6px;
        }
        
        .services-table td {
            padding: 0.5rem 0.25rem;
            font-size: 12px;
            border-color: #e9ecef;
        }
        
        .main-content {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #e9ecef;
            min-height: 450px;
        }
        
        .container-fluid {
            padding: 1rem;
        }
        
        .row {
            --bs-gutter-x: 1rem;
            --bs-gutter-y: 1rem;
        }
        
        @media (max-width: 768px) {
            .col-lg-3, .col-lg-6 { width: 100%; margin-bottom: 1rem; }
        }
    </style>
</head>

<body>
    @include('layouts.navigation')
    
    <div class="container-fluid">
        <div class="row">
            
            <!-- LEFT SIDEBAR -->
            <div class="col-lg-3">
                <div class="sidebar">
                    <div class="sidebar-title">Today</div>
                    <div class="sidebar-text fw-bold">{{ now()->format('M d, Y') }}</div>
                </div>
                
                <div class="sidebar">
                    <div class="sidebar-title">Appointments</div>
                    <div class="sidebar-text">0/10 booked</div>
                    <div class="sidebar-text">10 slots left</div>
                </div>
                
                <div class="sidebar">
                    <div class="sidebar-title">Hours</div>
                    <div class="sidebar-text">Mon-Sun 8AM-5:30PM</div>
                    <div class="sidebar-text">Malasiqui, Pangasinan</div>
                </div>
                
                <div class="status-ready">
                    <i class="fas fa-check-circle me-1"></i>
                    Ready to Book
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <div class="col-lg-6">
                <div class="main-content">
                    @isset($slot) {{ $slot }} @endisset
                    @yield('content')
                </div>
            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="col-lg-3">
                <div class="sidebar">
                    <div class="sidebar-title text-center mb-2">Updates</div>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal" 
                       data-title="test" data-content="test" data-date="Jan 16, 2026"
                       class="sidebar-text d-block mb-1 fw-bold">test</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal" 
                       data-title="Mental Hospital" data-content="Mental Hospital" data-date="Jan 16, 2026"
                       class="sidebar-text d-block mb-1 fw-bold">Mental Hospital</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal" 
                       data-title="Hello Test" data-content="Hello Test" data-date="Jan 16, 2026"
                       class="sidebar-text d-block fw-bold">Hello Test</a>
                </div>
                
                <div class="sidebar">
                    <div class="sidebar-title text-center mb-2">Services</div>
                    <table class="table services-table mb-0">
                        <tbody>
                            <tr><td>Eye Exam</td><td>₱350</td></tr>
                            <tr><td>Eyewear</td><td>₱700</td></tr>
                            <tr><td>Specialized</td><td>₱500</td></tr>
                            <tr><td>Prescription</td><td>₱150</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('partials.chatbot')

    <!-- Simple Update Modal -->
    <div class="modal fade" id="updateModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="updateTitle"></h6>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <small class="text-muted d-block mb-2" id="updateDate"></small>
                    <div id="updateContent"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('updateModal').addEventListener('show.bs.modal', function(e) {
            const btn = e.relatedTarget;
            document.getElementById('updateTitle').textContent = btn.dataset.title;
            document.getElementById('updateContent').textContent = btn.dataset.content;
            document.getElementById('updateDate').textContent = btn.dataset.date;
        });
    </script>
</body>
</html>
