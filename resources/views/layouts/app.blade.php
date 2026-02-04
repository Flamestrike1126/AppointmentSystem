<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>

    <!-- Google Fonts: Inter for that professional UI look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --primary-color: #2563eb;
            --accent-success: #10b981;
            --border-color: #e2e8f0;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-main);
            font-size: 0.925rem;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }

        /* LAYOUT */
        .app-wrapper {
            padding: 24px;
            max-width: 1600px;
            margin: 10px auto;
        }
    /* ✅ Slightly reduce sidebars, expand main content */
@media (min-width: 992px) {

  .sidebar-left,
  .sidebar-right {
    flex: 0 0 23%;      /* instead of 25% */
    max-width: 23%;
  }

  .main-center {
    flex: 0 0 54%;      /* instead of 50% */
    max-width: 54%;
  }
}

       .card-box {
    background: var(--card-bg);
    border-radius: 12px;
    border: 1px solid var(--border-color);
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    padding: 1.25rem; /* This remains for the sidebars */
    transition: transform 0.2s ease;
    overflow: hidden; /* Add this */
}

/* Add this to handle the "no padding" override for the main center */
.main-center .card-box {
    padding: 0 !important; 
}

        .card-box + .card-box {
            margin-top: 16px;
        }

        /* TEXT STYLES */
        .section-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 8px;
            font-size: 0.85rem;
        }

        .small-text {
            font-size: 0.85rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .fw-semibold {
            color: var(--text-main);
            font-weight: 600 !important;
        }

        /* STATUS BADGE */
        .status-badge {
            background: #ecfdf5;
            color: var(--accent-success);
            border: 1px solid #d1fae5;
            border-radius: 8px;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
        }

        /* TABLE CUSTOMIZATION */
        .table {
            margin-bottom: 0;
        }
        .table td {
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
            font-size: 0.85rem;
        }
        .table tr:last-child td {
            border-bottom: none;
        }
        .price-text {
            font-weight: 600;
            color: var(--primary-color);
        }

        /* UPDATE LINKS */
        .update-link {
            text-decoration: none;
            color: var(--text-main);
            display: block;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .update-link:hover {
            color: var(--primary-color);
        }
        .update-link:last-child {
            border-bottom: none;
        }

        /* NAVIGATION OVERRIDE (Optional adjustment) */
        nav {
            background: white !important;
            border-bottom: 1px solid var(--border-color) !important;
            box-shadow: none !important;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .app-wrapper { padding: 12px; }
            aside { margin-bottom: 16px; }
        }
    </style>
</head>

<body class="antialiased">

@include('layouts.navigation')

<div class="container app-wrapper">

    <div class="row g-4">

        <!-- LEFT SIDEBAR -->
        <aside class="col-lg-3 sidebar-left"> 
            <div class="card-box">
                <div class="section-title"><i class="fa-regular fa-calendar"></i> Today</div>
                <div class="fw-semibold fs-5">{{ now()->format('l') }}</div>
                <div class="text-muted">{{ now()->format('F d, Y') }}</div>
            </div>

            <div class="card-box">
                <div class="section-title"><i class="fa-regular fa-clock"></i> Appointments</div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small-text">Slots Booked</span>
                    <span class="badge bg-light text-dark border" id="slotCount">0 / 10</span>
                </div>
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 0%"></div>
                </div>
            </div>

            <div class="card-box">
                <div class="section-title"><i class="fa-solid fa-circle-info"></i> Clinic Info</div>
                <div class="small-text mb-2">
                    <i class="fa-regular fa-clock me-1"></i> Mon – Sun • 8:00 AM – 5:30 PM
                </div>
                <div class="small-text">
                    <i class="fa-solid fa-location-dot me-1"></i> Ground Floor, Dra. Charina's Eye Care<br>
                    <span class="ms-3">Malasiqui, Pangasinan</span>
                </div>
            </div>

            <div class="status-badge">
                <i class="fa-solid fa-circle-check"></i>
                Booking Available
            </div>
        </aside>

        <!-- MAIN CONTENT -->
       <!-- MAIN CONTENT -->
<main class="col-lg-6 main-center">
    <div class="card-box p-0 overflow-hidden"> <!-- Added p-0 and overflow-hidden -->
        @isset($slot)
            {{ $slot }}
        @endisset
        @yield('content')
        
        {{-- Placeholder --}}
        @if(!isset($slot) && !View::hasSection('content'))
            <div class="text-center py-5">
                <img src="https://illustrations.popsy.co/slate/doctor.svg" alt="Doctor" style="width: 200px;" class="mb-4">
                <h5 class="fw-bold">Welcome to the Clinic Portal</h5>
                <p class="text-muted">Select an action or view your appointments here.</p>
            </div>
        @endif
    </div>
</main>

        <!-- RIGHT SIDEBAR -->
        <aside class="col-lg-3 sidebar-right"> 
            <div class="card-box">
                <div class="section-title text-center justify-content-center">Clinic Updates</div>
                
              <div class="updates-list">
    @forelse($updates as $u)
        <a href="#"
           data-bs-toggle="modal"
           data-bs-target="#updateModal"
           data-title="{{ $u->title }}"
           data-content="{{ e($u->content) }}"
           data-date="{{ $u->created_at->format('M d, Y') }}"
           class="update-link">

            {{ $u->title }}

        </a>
    @empty
        <div class="small-text text-center text-muted py-2">
            No clinic updates yet.
        </div>
    @endforelse
</div>

            </div>

            <div class="card-box">
                <div class="section-title mb-3">Services & Fees</div>
                <table class="table table-borderless">
                    <tbody>
                        <tr><td>Eyewear Services</td><td class="text-end price-text">₱700</td></tr>
                        <tr><td>Prescription</td><td class="text-end price-text">₱150</td></tr>
                        <tr><td>Eye Exam</td>   <td class="text-end price-text">₱350</td></tr>
                        <tr><td>Specialized Care</td><td class="text-end price-text">₱500</td></tr>
                        <tr><td>Diagnostics</td><td class="text-end price-text">₱600</td></tr>
                        <tr><td>Optical Products</td><td class="text-end price-text">₱1200</td></tr>
                    </tbody>
                </table>
                <div class="text-center mt-3">
                    <button class="btn btn-light btn-sm w-100 border text-muted">View All Services</button>
                </div>
            </div>
        </aside>

    </div>
</div>

@include('partials.chatbot')

<!-- MODAL REDESIGN -->
<div class="modal fade" id="updateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h5 class="fw-bold mb-1" id="updateTitle"></h5>
                <p class="text-primary small mb-3" id="updateDate" style="font-weight: 500;"></p>
                <div id="updateContent" class="text-muted" style="white-space: pre-line; line-height: 1.6;"></div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-primary w-100" style="border-radius: 10px; padding: 10px;" data-bs-dismiss="modal">Close</button>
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
