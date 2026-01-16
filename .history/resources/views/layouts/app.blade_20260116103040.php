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

                <!-- LEFT SIDEBAR (CUT FROM DASHBOARD) -->
                <div class="col-md-3">
                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
                        <p><strong>Today is:</strong></p>
                        <p class="text-lg">{{ now()->format('l, F d, Y') }}</p>
                    </div>

                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
                        <strong>Today's Appointments:</strong><br>
                        <span id="slotCount">{{ $slotsTaken ?? '0' }}/10 booked</span><br>
                        Slots left: <span id="slotsLeft">{{ $slotsLeft ?? '10' }}</span>
                    </div>

                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm">
                        <strong>Office Hours</strong>
                        <p>Monday - Sunday</p>
                        <p>8:00 am to 5:30 pm</p>
                        <p>Ground Floor, Dra. Charina's Eye Care</p>
                        <p>Malasiqui, Pangasinan</p>
                    </div>

                    <!-- ✅ YOUR PENDING APPOINTMENTS WIDGET -->
                    <div class="mb-4 p-4 {{ isset($pending) && $pending ? 'bg-warning' : 'bg-success' }} rounded-lg shadow-sm">
                        @php
                            $pending = \App\Models\Schedule::where('member_id', Auth::id())
                                ->whereIn('payment_status', ['unpaid', 'pending_verification'])
                                ->first();
                        @endphp
                        
                        @if($pending)
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-warning p-2 rounded-circle me-3 mt-1">
                                    <i class="fas fa-clock text-dark fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold">🚨 {{ ucfirst(str_replace('_', ' ', $pending->payment_status)) }}</h6>
                                    <div>Ref: <code class="small bg-light px-2 py-1 rounded">{{ $pending->reference_code }}</code></div>
                                    <small class="text-muted">{{ $pending->date }} @ {{ $pending->Time }}</small>
                                </div>
                            </div>
                            <div class="alert alert-danger small mb-0 p-2">
                                <strong>⚠️ Cannot book new appointments</strong><br>
                                <small>Await admin verification first</small>
                            </div>
                        @else
                            <div class="text-center">
                                <i class="fas fa-check-circle text-success fs-3 mb-3"></i>
                                <span class="fw-bold fs-5 d-block">✅ Ready to Book Appointments</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- MAIN CONTENT AREA -->
                <div class="col-md-6">
                    @isset($slot)
                        {{ $slot }}
                    @endisset
                    @yield('content')
                </div>

                <!-- RIGHT SIDEBAR (CUT FROM DASHBOARD) -->
                <div class="col-md-3">
                    <div class="mb-4 p-3 bg-light rounded-lg shadow-sm">
                        <div class="fw-bold text-center mb-2">Dra. Charina Updates</div>
                        @forelse($updates ?? [] as $update)
                            <div class="border-bottom py-2">
                                <a href="#"
                                   class="text-decoration-none"
                                   data-bs-toggle="modal"
                                   data-bs-target="#updateModal"
                                   data-title="{{ $update->title }}"
                                   data-content="{{ $update->content }}"
                                   data-date="{{ $update->created_at->format('F d, Y') }}">
                                    <strong>{{ $update->title }}</strong><br>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($update->content), 80) }}
                                    </small>
                                </a>
                            </div>
                        @empty
                            <p class="text-muted text-center">No updates available.</p>
                        @endforelse
                    </div>

                    <div class="mb-4 p-4 bg-light rounded-lg shadow-sm text-center font-semibold">
                        List of Services
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered text-center table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services ?? [] as $service)
                                    <tr>
                                        <td>{{ $service->service_name }}</td>
                                        <td>₱{{ $service->price }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
