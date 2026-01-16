<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @stack('styles')
    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans antialiased">
    <!-- NAVIGATION -->
    @include('layouts.navigation')

    <!-- 🌟 GLOBAL 3-COLUMN LAYOUT WITH YOUR EXACT SIDEBARS -->
    <div class="py-5" style="padding-top: 30px;">
        <div class="container">
            <div class="row g-4">

                <!-- LEFT SIDEBAR (SAFE VERSION) -->
<div class="col-md-3">
    {{-- Today - SAFE --}}
    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
        <p><strong>Today is:</strong></p>
        <p class="text-lg">{{ now()->format('l, F d, Y') }}</p>
    </div>

    {{-- Slots - SAFE --}}
    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
        <strong>Today's Appointments:</strong><br>
        <span id="slotCount">{{ request()->get('slotsTaken', 0) }}/10 booked</span><br>
        Slots left: <span id="slotsLeft">{{ request()->get('slotsLeft', 10) }}</span>
    </div>

    {{-- Office Hours - SAFE --}}
    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
        <strong>Office Hours</strong>
        <p>Monday - Sunday</p>
        <p>8:00 am to 5:30 pm</p>
        <p>Ground Floor, Dra. Charina's Eye Care</p>
        <p>Malasiqui, Pangasinan</p>
    </div>

    {{-- Pending - SAFE (no DB query in layout) --}}
    <div class="mb-4 p-4 bg-success rounded-lg shadow-sm text-center">
        <i class="fas fa-check-circle fs-3 mb-3"></i>
        <span class="fw-bold fs-5 d-block">✅ Ready to Book Appointments</span>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="col-md-6">
    @isset($slot)
        {{ $slot }}
    @endisset
    @yield('content')
</div>

<!-- RIGHT SIDEBAR (SAFE VERSION) -->
<div class="col-md-3">
    <div class="mb-4 p-3 bg-light rounded-lg shadow-sm">
        <div class="fw-bold text-center mb-2">Dra. Charina Updates</div>
        <p class="text-muted text-center small">[test]<br>[Mental Hospital]<br>[Hello Test]</p>
    </div>

    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm text-center font-semibold">
        List of Services
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered text-center table-sm">
            <thead class="table-light">
                <tr><th>Service</th><th>Price</th></tr>
            </thead>
            <tbody>
                <tr><td>Eyewear Services</td><td>₱700.00</td></tr>
                <tr><td>Prescription Services</td><td>₱150.00</td></tr>
                <tr><td>Eye Examination</td><td>₱350.00</td></tr>
                <tr><td>Specialized Eye Care</td><td>₱500.00</td></tr>
            </tbody>
        </table>
    </div>
</div>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
