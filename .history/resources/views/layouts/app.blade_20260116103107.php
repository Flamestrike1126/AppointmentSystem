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
</head>

<body class="bg-gray-100 font-sans antialiased">
    <!-- NAVIGATION -->
    @include('layouts.navigation')

    <!-- 🌟 GLOBAL 3-COLUMN LAYOUT -->
    <div class="py-5" style="padding-top: 30px;">
        <div class="container">
            <div class="row g-4">

                <!-- LEFT SIDEBAR - SAFE VERSION -->
                <div class="col-md-3">
                    <!-- Today -->
                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
                        <p><strong>Today is:</strong></p>
                        <p class="text-lg">{{ now()->format('l, F d, Y') }}</p>
                    </div>

                    <!-- Slots -->
                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
                        <strong>Today's Appointments:</strong><br>
                        <span id="slotCount">0/10 booked</span><br>
                        Slots left: <span id="slotsLeft">10</span>
                    </div>

                    <!-- Office Hours -->
                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
                        <strong>Office Hours</strong>
                        <p>Monday - Sunday</p>
                        <p>8:00 am to 5:30 pm</p>
                        <p>Ground Floor, Dra. Charina's Eye Care</p>
                        <p>Malasiqui, Pangasinan</p>
                    </div>

                    <!-- Pending Appointments - SAFE (No DB query) -->
                    <div class="mb-4 p-4 bg-success rounded-lg shadow-sm text-center">
                        <i class="fas fa-check-circle text-success fs-3 mb-3"></i>
                        <span class="fw-bold fs-5 d-block">✅ Ready to Book Appointments</span>
                    </div>
                </div>

                <!-- MAIN CONTENT AREA -->
                <div class="col-md-6">
                    @isset($slot)
                        {{ $slot }}
                    @endisset
                    @yield('content')
                </div>

                <!-- RIGHT SIDEBAR - SAFE VERSION -->
                <div class="col-md-3">
                    <!-- Updates -->
                    <div class="mb-4 p-3 bg-light rounded-lg shadow-sm">
                        <div class="fw-bold text-center mb-2">Dra. Charina Updates</div>
                        <div class="border-bottom py-2">
                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#updateModal"
                               data-title="test" data-content="test" data-date="Jan 16, 2026">
                                <strong>test</strong>
                            </a>
                        </div>
                        <div class="border-bottom py-2">
                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#updateModal"
                               data-title="Mental Hospital" data-content="Mental Hospital" data-date="Jan 16, 2026">
                                <strong>Mental Hospital</strong>
                            </a>
                        </div>
                        <div class="py-2">
                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#updateModal"
                               data-title="Hello Test" data-content="Hello Test" data-date="Jan 16, 2026">
                                <strong>Hello Test</strong>
                            </a>
                        </div>
                    </div>

                    <!-- Services Header -->
                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm text-center font-semibold">
                        List of Services
                    </div>
                    
                    <!-- Services Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered text-center table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Eyewear Services</td><td>₱700.00</td></tr>
                                <tr><td>Prescription Services</td><td>₱150.00</td></tr>
                                <tr><td>Eye Examination and Consultation</td><td>₱350.00</td></tr>
                                <tr><td>Specialized Eye Care</td><td>₱500.00</td></tr>
                                <tr><td>Diagnostic and Imaging Tests</td><td>₱600.00</td></tr>
                                <tr><td>Optical Products</td><td>₱1200.00</td></tr>
                                <tr><td>Repair and Adjustment</td><td>₱550.00</td></tr>
                                <tr><td>Premium & Add-On Services</td><td>₱800.00</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- GLOBAL UPDATE MODAL -->
    <div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="updateTitle">Update</h5>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Update Modal Handler -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const updateModalEl = document.getElementById('updateModal');
            if (updateModalEl) {
                updateModalEl.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const title = button.getAttribute('data-title');
                    const content = button.getAttribute('data-content');
                    const date = button.getAttribute('data-date');
                    
                    document.getElementById('updateTitle').textContent = title;
                    document.getElementById('updateContent').textContent = content;
                    document.getElementById('updateDate').textContent = date;
                });
            }
        });
    </script>
</body>
</html>
