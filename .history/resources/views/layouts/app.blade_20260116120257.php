```html
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* GLOBAL RESET */
        body {
            background-color: #f4f6f9;
            font-size: 0.9rem;
        }

        /* LAYOUT */
        .app-wrapper {
            padding: 8px 12px;
        }

        /* CARDS */
        .card-box {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .card-box + .card-box {
            margin-top: 10px;
        }

        /* TEXT */
        .section-title {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .03em;
            color: #555;
            margin-bottom: 6px;
        }

        .small-text {
            font-size: 0.8rem;
            color: #666;
        }

        /* TABLE */
        table td {
            padding: 4px 0;
        }

        /* MAIN CONTENT */
        .main-content {
            min-height: calc(100vh - 80px);
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            aside {
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body class="font-sans antialiased">

@include('layouts.navigation')

<div class="container-fluid app-wrapper">
    <div class="row g-2">

        <!-- LEFT SIDEBAR -->
        <aside class="col-lg-3">
            <div class="card-box p-3">
                <div class="section-title">Today</div>
                <div class="fw-semibold">{{ now()->format('l, F d, Y') }}</div>
            </div>

            <div class="card-box p-3">
                <div class="section-title">Appointments</div>
                <div class="small-text">Booked: <span id="slotCount">0 / 10</span></div>
                <div class="small-text">Available: <span id="slotsLeft">10</span></div>
            </div>

            <div class="card-box p-3">
                <div class="section-title">Clinic Info</div>
                <div class="small-text">Mon – Sun • 8:00 AM – 5:30 PM</div>
                <div class="small-text">Ground Floor, Dra. Charina's Eye Care</div>
                <div class="small-text">Malasiqui, Pangasinan</div>
            </div>

            <div class="card-box p-3 text-center border border-success">
                <i class="fa-solid fa-calendar-check text-success fs-5 mb-1"></i>
                <div class="fw-semibold text-success">Booking Available</div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="col-lg-6 main-content">
            <div class="card-box p-3">
                @isset($slot)
                    {{ $slot }}
                @endisset
                @yield('content')
            </div>
        </main>

        <!-- RIGHT SIDEBAR -->
        <aside class="col-lg-3">
            <div class="card-box p-3">
                <div class="section-title text-center">Clinic Updates</div>

                <div class="border-bottom py-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal"
                       data-title="test" data-content="test" data-date="Jan 16, 2026"
                       class="text-decoration-none fw-semibold">test</a>
                </div>

                <div class="border-bottom py-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal"
                       data-title="Mental Hospital" data-content="Mental Hospital" data-date="Jan 16, 2026"
                       class="text-decoration-none fw-semibold">Mental Hospital</a>
                </div>

                <div class="pt-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#updateModal"
                       data-title="Hello Test" data-content="Hello Test" data-date="Jan 16, 2026"
                       class="text-decoration-none fw-semibold">Hello Test</a>
                </div>
            </div>

            <div class="card-box p-3 text-center">
                <div class="section-title">Services & Fees</div>
            </div>

            <div class="card-box p-3">
                <table class="table table-borderless table-sm mb-0">
                    <tbody>
                        <tr><td>Eyewear Services</td><td class="text-end">₱700</td></tr>
                        <tr><td>Prescription</td><td class="text-end">₱150</td></tr>
                        <tr><td>Eye Exam & Consultation</td><td class="text-end">₱350</td></tr>
                        <tr><td>Specialized Care</td><td class="text-end">₱500</td></tr>
                        <tr><td>Diagnostics</td><td class="text-end">₱600</td></tr>
                        <tr><td>Optical Products</td><td class="text-end">₱1200</td></tr>
                        <tr><td>Repair & Adjustment</td><td class="text-end">₱550</td></tr>
                        <tr><td>Premium Services</td><td class="text-end">₱800</td></tr>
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
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold" id="updateTitle"></h6>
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
        updateTitle.textContent = b.dataset.title;
        updateContent.textContent = b.dataset.content;
        updateDate.textContent = b.dataset.date;
    });
</script>

</body>
</html>
```
