<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg-body: #f5f9f7;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --primary-color: #059669;
            --accent-success: #10b981;
            --border-color: #d7ece3;
            --page-max-width: 1680px;
        }

        html {
            scrollbar-gutter: stable;
        }

        body {
            background:
                radial-gradient(900px 400px at 50% -220px, rgba(16, 185, 129, 0.12), transparent 70%),
                var(--bg-body);
            font-family: 'Manrope', 'Nunito Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-main);
            font-size: 0.89rem;
            letter-spacing: -0.006em;
            -webkit-font-smoothing: antialiased;
            overflow-y: scroll;
        }

        /* LAYOUT */
        .app-wrapper {
            width: 100%;
            max-width: var(--page-max-width);
            padding-top: 96px;
            padding-bottom: 14px;
            padding-left: 0.3rem;
            padding-right: 0.3rem;
            margin: 0 auto;
        }

        @media (min-width: 640px) {
            .app-wrapper {
                padding-left: 0.45rem;
                padding-right: 0.45rem;
            }
        }

        @media (min-width: 1024px) {
            .app-wrapper {
                padding-left: 0.6rem;
                padding-right: 0.6rem;
            }
        }

        .app-wrapper > .row {
            --bs-gutter-x: 0.72rem;
            --bs-gutter-y: 0.82rem;
            margin-left: 0;
            margin-right: 0;
        }

        .app-wrapper > .row > * {
            padding-left: calc(var(--bs-gutter-x) * 0.5);
            padding-right: calc(var(--bs-gutter-x) * 0.5);
        }
        .row.g-3 > * {
            min-width: 0;
        }
    /* âœ… Slightly reduce sidebars, expand main content */
@media (min-width: 992px) {

  .sidebar-left,
  .sidebar-right {
    flex: 0 0 22%;
    max-width: 22%;
    position: sticky;
    top: 98px;
    max-height: none;
    overflow: visible;
    padding-right: 0;
  }

  .main-center {
    flex: 0 0 56%;
    max-width: 56%;
  }
}

@media (min-width: 1400px) {
  .sidebar-left,
  .sidebar-right {
    flex: 0 0 21%;
    max-width: 21%;
  }

  .main-center {
    flex: 0 0 58%;
    max-width: 58%;
  }
}

       .card-box {
    background: var(--card-bg);
    border-radius: 18px;
    border: 1px solid var(--border-color);
    box-shadow: 0 14px 30px rgba(2, 6, 23, 0.05);
    padding: 1.1rem;
    transition: transform 0.2s ease;
    overflow: hidden; /* Add this */
}

/* Main content wrapper */
.card-box--main {
    padding: 0 !important; 
    overflow: visible !important;
}

        .card-box + .card-box {
            margin-top: 16px;
        }

        /* TEXT STYLES */
        .section-title {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 8px;
            font-size: 0.8rem;
        }

        .small-text {
            font-size: 0.8rem;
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
            border-radius: 12px;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
        }

        .tips-list {
            margin: 0;
            padding-left: 1.1rem;
            color: var(--text-main);
            font-size: 0.82rem;
            line-height: 1.55;
        }

        .tips-list li + li {
            margin-top: 6px;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            border: 1px solid;
        }

        .status-chip--open {
            background: #ecfdf5;
            color: #047857;
            border-color: #6ee7b7;
        }

        .status-chip--closed {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .muted-note {
            font-size: 0.78rem;
            color: #64748b;
            line-height: 1.5;
        }

        .contact-actions {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            margin-top: 10px;
        }

        .contact-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            border-radius: 12px;
            padding: 9px 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.86rem;
            border: 1px solid #d7ece3;
            color: #0f172a;
            background: #f7fcfa;
            transition: all 0.2s ease;
        }

        .contact-btn:hover {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #0f172a;
        }

        .contact-btn--call {
            background: linear-gradient(180deg, #10b981 0%, #059669 100%);
            border-color: transparent;
            color: #ffffff;
        }

        .contact-btn--call:hover {
            color: #ffffff;
            filter: brightness(0.98);
        }

        .urgent-note {
            margin-top: 10px;
            padding: 9px;
            border-radius: 10px;
            border: 1px solid #fecaca;
            background: #fff1f2;
            color: #9f1239;
            font-size: 0.76rem;
            line-height: 1.45;
        }

        .faq-item + .faq-item {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #edf2f7;
        }

        .faq-q {
            font-size: 0.8rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 3px;
        }

        .faq-a {
            font-size: 0.77rem;
            color: #64748b;
            line-height: 1.45;
            margin: 0;
        }

        /* TABLE CUSTOMIZATION */
        .table {
            margin-bottom: 0;
        }
        .table td {
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
            font-size: 0.8rem;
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

        .progress {
            border-radius: 999px;
            background-color: #e2f7ed;
        }

        .progress-bar.bg-primary {
            background: linear-gradient(180deg, #10b981 0%, #059669 100%) !important;
        }

        .badge.bg-light.text-dark.border {
            background: #ecfdf5 !important;
            color: #065f46 !important;
            border-color: #a7f3d0 !important;
            font-weight: 700;
        }

        /* NAVIGATION OVERRIDE (Optional adjustment) */
        nav:not(.topbar-wrap) {
            background: rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(6px);
            border-bottom: 1px solid var(--border-color) !important;
            box-shadow: none !important;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .app-wrapper {
                padding-top: 88px;
                padding-bottom: 8px;
            }
            aside { margin-bottom: 16px; }
            .card-box { padding: 1rem; }
        }
    </style>
</head>

<body class="antialiased">

@include('layouts.navigation')

<div class="container-fluid app-wrapper">

    <div class="row g-3">
        @php
            $isAboutPage = request()->routeIs('user.about');
        @endphp

        <!-- LEFT SIDEBAR -->
        @if(!$isAboutPage)
        <aside class="col-12 col-lg-3 order-2 order-lg-1 sidebar-left"> 
            <div class="card-box">
                <div class="section-title"><i class="fa-regular fa-calendar"></i> Today</div>
                <div class="fw-semibold fs-5">{{ now()->format('l') }}</div>
                <div class="text-muted">{{ now()->format('F d, Y') }}</div>
            </div>

            <div class="card-box">
                <div class="section-title"><i class="fa-solid fa-signal"></i> Clinic Status</div>
                @php
                    $currentTime = now();
                    $openAt = $currentTime->copy()->setTime(8, 0);
                    $closeAt = $currentTime->copy()->setTime(17, 30);
                    $clinicOpen = $currentTime->between($openAt, $closeAt);
                    $nextOpenAt = $clinicOpen
                        ? null
                        : ($currentTime->lt($openAt)
                            ? $openAt
                            : $currentTime->copy()->addDay()->setTime(8, 0));
                @endphp
                <div class="mb-2">
                    <span class="status-chip {{ $clinicOpen ? 'status-chip--open' : 'status-chip--closed' }}">
                        <i class="fa-solid {{ $clinicOpen ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                        {{ $clinicOpen ? 'Open now' : 'Closed' }}
                    </span>
                </div>
                <div class="muted-note">
                    @if($clinicOpen)
                        Accepting patients until {{ $closeAt->format('h:i A') }} today.
                    @else
                        Next opening: {{ $nextOpenAt->format('M d, h:i A') }}.
                    @endif
                </div>
            </div>

            <div class="card-box">
                <div class="section-title"><i class="fa-regular fa-folder-open"></i> Your Last Visit</div>
                @if(($lastVisit ?? null))
                    @php
                        $lastVisitDate = \Carbon\Carbon::parse($lastVisit->visited_at ?? $lastVisit->schedule_datetime ?? $lastVisit);
                        $recommendedFollowUp = isset($lastVisit->recommended_follow_up_at)
                            ? \Carbon\Carbon::parse($lastVisit->recommended_follow_up_at)
                            : $lastVisitDate->copy()->addMonths(6);
                    @endphp
                    <div class="fw-semibold fs-6">{{ $lastVisitDate->format('F d, Y') }}</div>
                    <div class="muted-note mt-1">Recommended follow-up: {{ $recommendedFollowUp->format('F Y') }}</div>
                @else
                    <div class="muted-note">No previous visit record yet. Your follow-up recommendation will appear after your first checkup.</div>
                @endif
            </div>

            <div class="card-box">
                <div class="section-title"><i class="fa-solid fa-circle-info"></i> Clinic Info</div>
                <div class="small-text mb-2">
                    <i class="fa-regular fa-clock me-1"></i> Mon - Sun | 8:00 AM - 5:30 PM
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
        @endif

        <!-- MAIN CONTENT -->
       <!-- MAIN CONTENT -->
<main class="{{ $isAboutPage ? 'col-12 order-1' : 'col-12 col-lg-6 order-1 order-lg-2 main-center' }}">
    <div class="card-box card-box--main p-0">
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
        @if(!$isAboutPage)
        <aside class="col-12 col-lg-3 order-3 sidebar-right"> 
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
                <div class="section-title mb-3"><i class="fa-solid fa-list-check"></i> Preparation Tips</div>
                <ul class="tips-list">
                    <li>Arrive at least 10 to 15 minutes before your schedule.</li>
                    <li>Bring your latest prescription or previous eye records.</li>
                    <li>Avoid heavy screen use right before your exam if possible.</li>
                </ul>
            </div>

        </aside>
        @endif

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
@livewireScripts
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

