
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>

    <!-- Google Fonts: Playfair Display & IBM Plex -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* ============================================
           MINIMALIST PROFESSIONAL DESIGN SYSTEM
           Clean typography, generous whitespace, teal accents
           ============================================ */

        :root {
            --primary: #4B9B8E;
            --primary-dark: #3D7A6F;
            --bg-main: #FAFAF9;
            --bg-secondary: #F5F5F0;
            --bg-card: #FFFFFF;
            --text-primary: #1A1A1A;
            --text-secondary: #3F3F46;
            --text-muted: #71717A;
            --border-color: #E4E4E7;
            --accent: #4B9B8E;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
            font-weight: 400;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            line-height: 1.2;
            color: var(--text-primary);
        }

        h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        h2 { font-size: 2rem; margin-bottom: 0.875rem; }
        h3 { font-size: 1.5rem; margin-bottom: 0.75rem; }
        h4 { font-size: 1.25rem; margin-bottom: 0.625rem; }
        h5 { font-size: 1.125rem; margin-bottom: 0.5rem; }
        h6 { font-size: 1rem; margin-bottom: 0.5rem; }

        p {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.8;
        }

        a {
            color: var(--accent);
            text-decoration: none;
            transition: all 150ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        a:hover {
            color: var(--primary-dark);
        }

        /* Card Component */
        .card-box {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            transition: all 200ms ease-out;
        }

        .card-box:hover {
            border-color: var(--accent);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Section Title */
        .section-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-primary);
            letter-spacing: -0.5px;
        }

        /* Small Text */
        .small-text {
            font-size: 0.875rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Container Spacing */
        .container-fluid {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        .px-3 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        /* Grid Gaps */
        .gx-3 {
            --bs-gutter-x: 1rem;
        }

        .gy-2 {
            --bs-gutter-y: 0.5rem;
        }

        /* Sidebar Styling */
        aside {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* Today Card */
        .today-card {
            border-top: 3px solid var(--accent);
        }

        .today-date {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        /* Appointments Card */
        .appointments-card {
            border-left: 4px solid var(--accent);
        }

        .slot-info {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
            padding-top: 0.5rem;
            border-top: 1px solid var(--border-color);
        }

        .slot-number {
            font-family: 'IBM Plex Mono', 'Courier New', monospace;
            font-weight: 600;
            color: var(--accent);
        }

        /* Clinic Info Card */
        .clinic-info-card {
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-main) 100%);
        }

        .clinic-info-card .small-text {
            margin-bottom: 0.375rem;
        }

        /* Availability Badge */
        .availability-badge {
            border: 2px solid var(--accent);
            border-radius: 0.5rem;
            padding: 1.5rem;
            text-align: center;
            background: var(--bg-card);
        }

        .availability-badge i {
            color: var(--accent);
            font-size: 2rem;
            margin-bottom: 0.75rem;
            display: block;
        }

        .availability-badge .fw-semibold {
            color: var(--accent);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.125rem;
        }

        /* Main Content Area */
        main {
            display: flex;
            flex-direction: column;
        }

        main .card-box {
            padding: 2rem;
            min-height: 400px;
        }

        /* Clinic Updates Section */
        .updates-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .updates-header .section-title {
            margin: 0;
        }

        .update-item {
            padding: 0.875rem 0;
            border-bottom: 1px solid var(--border-color);
            transition: all 150ms ease-out;
        }

        .update-item:last-child {
            border-bottom: none;
        }

        .update-item a {
            color: var(--text-primary);
            font-weight: 500;
            display: block;
            transition: all 150ms ease-out;
        }

        .update-item a:hover {
            color: var(--accent);
            padding-left: 0.5rem;
        }

        /* Services & Fees Section */
        .services-header {
            text-align: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 0.5rem;
        }

        .services-header .section-title {
            margin: 0;
        }

        /* Table Styling */
        .table {
            margin-bottom: 0;
        }

        .table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 150ms ease-out;
        }

        .table tbody tr:hover {
            background-color: var(--bg-secondary);
        }

        .table td {
            padding: 0.75rem 0.5rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .table td:first-child {
            padding-left: 0;
        }

        .table td:last-child {
            padding-right: 0;
            text-align: right;
            font-weight: 500;
            color: var(--accent);
            font-family: 'IBM Plex Mono', 'Courier New', monospace;
        }

        /* Modal Styling */
        .modal-content {
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
            background-color: var(--bg-card);
        }

        .modal-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-primary);
        }

        .modal-body {
            padding: 1.5rem;
            color: var(--text-secondary);
        }

        .modal-body .text-muted {
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        #updateContent {
            font-family: 'IBM Plex Sans', sans-serif;
            line-height: 1.8;
            color: var(--text-secondary);
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            h1 { font-size: 2rem; }
            h2 { font-size: 1.5rem; }
            h3 { font-size: 1.25rem; }

            .container-fluid {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            aside {
                margin-top: 1rem;
            }

            main .card-box {
                padding: 1.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .px-3 {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            main .card-box {
                padding: 1rem;
            }

            .table td {
                padding: 0.5rem 0.25rem;
                font-size: 0.85rem;
            }

            .modal-title {
                font-size: 1.25rem;
            }
        }

        /* Accessibility */
        a:focus,
        button:focus {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .btn-close:focus {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        /* Utility Classes */
        .fw-semibold {
            font-weight: 500;
        }

        .text-success {
            color: var(--accent) !important;
        }

        .border-success {
            border-color: var(--accent) !important;
        }

        .text-decoration-none {
            text-decoration: none;
        }

        .text-muted {
            color: var(--text-muted);
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .mb-1 {
            margin-bottom: 0.25rem;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .mt-2 {
            margin-top: 0.5rem;
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        .p-2 {
            padding: 0.5rem;
        }

        .p-3 {
            padding: 1rem;
        }

        .p-4 {
            padding: 1.5rem;
        }

        .fs-4 {
            font-size: 1.5rem;
        }
    </style>
</head>

<body class="font-sans antialiased">

@include('layouts.navigation')

<div class="container-fluid px-3 py-2">
    <div class="row gx-3 gy-2">

        <!-- LEFT SIDEBAR -->
        <aside class="col-lg-3">
            <!-- Today Card -->
            <div class="card-box today-card p-3 mb-3">
                <div class="section-title mb-2">Today</div>
                <div class="today-date">{{ now()->format('l, F d, Y') }}</div>
            </div>

            <!-- Appointments Card -->
            <div class="card-box appointments-card p-3 mb-3">
                <div class="section-title mb-2">Appointments</div>
                <div class="small-text">
                    <div class="slot-info">
                        <span>Booked:</span>
                        <span class="slot-number"><span id="slotCount">0</span> / 10</span>
                    </div>
                </div>
                <div class="small-text">
                    <div class="slot-info">
                        <span>Available:</span>
                        <span class="slot-number"><span id="slotsLeft">10</span></span>
                    </div>
                </div>
            </div>

            <!-- Clinic Info Card -->
            <div class="card-box clinic-info-card p-3 mb-3">
                <div class="section-title mb-2">Clinic Info</div>
                <div class="small-text">Mon – Sun • 8:00 AM – 5:30 PM</div>
                <div class="small-text">Ground Floor, Dra. Charina's Eye Care</div>
                <div class="small-text">Malasiqui, Pangasinan</div>
            </div>

            <!-- Availability Badge -->
            <div class="availability-badge">
                <i class="fa-solid fa-calendar-check"></i>
                <div class="fw-semibold">Appointments Available</div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="col-lg-6">
            <div class="card-box p-4 mb-3">
                @isset($slot)
                    {{ $slot }}
                @endisset
                @yield('content')
            </div>
        </main>

        <!-- RIGHT SIDEBAR -->
        <aside class="col-lg-3">
            <!-- Clinic Updates Card -->
            <div class="card-box p-3 mb-3">
                <div class="updates-header">
                    <div class="section-title">Clinic Updates</div>
                </div>

                <div class="update-item">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal"
                       data-title="test" data-content="test" data-date="Jan 16, 2026">test</a>
                </div>

                <div class="update-item">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal"
                       data-title="Mental Hospital" data-content="Mental Hospital" data-date="Jan 16, 2026">Mental Hospital</a>
                </div>

                <div class="update-item">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal"
                       data-title="Hello Test" data-content="Hello Test" data-date="Jan 16, 2026">Hello Test</a>
                </div>
            </div>

            <!-- Services & Fees Card -->
            <div class="card-box p-3 mb-3">
                <div class="services-header">
                    <div class="section-title">Services & Fees</div>
                </div>

                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr><td>Eyewear Services</td><td>₱700</td></tr>
                        <tr><td>Prescription</td><td>₱150</td></tr>
                        <tr><td>Eye Exam & Consultation</td><td>₱350</td></tr>
                        <tr><td>Specialized Care</td><td>₱500</td></tr>
                        <tr><td>Diagnostics</td><td>₱600</td></tr>
                        <tr><td>Optical Products</td><td>₱1200</td></tr>
                        <tr><td>Repair & Adjustment</td><td>₱550</td></tr>
                        <tr><td>Premium Services</td><td>₱800</td></tr>
                    </tbody>
                </table>
            </div>
        </aside>

    </div>
</div>

@include('partials.chatbot')

<!-- UPDATE MODAL -->
<div class="modal fade" id="updateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <small class="text-muted" id="updateDate"></small>
                <div id="updateContent" class="mt-2" style="white-space: pre-line;"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('updateModal')?.addEventListener('show.bs.modal', e => {
        const b = e.relatedTarget;
        document.getElementById('updateTitle').textContent = b.dataset.title;
        document.getElementById('updateContent').textContent = b.dataset.content;
        document.getElementById('updateDate').textContent = b.dataset.date;
    });
</script>

</body>
</html>
