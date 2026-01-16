@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <!-- LEFT SIDEBAR (25%) -->
        <div class="col-lg-3 col-md-4">
            <!-- Today Card -->
            <div class="card shadow-sm mb-4 border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="card-title mb-2"><strong>📅 Today is:</strong></h6>
                    <h5 class="mb-0 fw-bold text-primary">{{ now()->format('l, F d, Y') }}</h5>
                </div>
            </div>

            <!-- Slots Card -->
            <div class="card shadow-sm mb-4 border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="card-title mb-3"><i class="bi bi-calendar-check text-primary"></i> Today's Slots</h6>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-primary fs-6">{{ $slotsTaken }}/10 Booked</span>
                        <span class="h5 mb-0 fw-bold text-success">{{ $slotsLeft }} left</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: {{ ($slotsTaken/10)*100 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Office Hours -->
            <div class="card shadow-sm mb-4 border-0 h-100">
                <div class="card-body p-4">
                    <h6 class="card-title mb-3"><i class="bi bi-clock text-info"></i> Office Hours</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><strong>Monday - Sunday</strong></li>
                        <li class="mb-2">8:00 AM - 5:30 PM</li>
                        <li class="mb-2">📍 Ground Floor, Dra. Charina's Eye Care</li>
                        <li>Malasiqui, Pangasinan</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- MAIN CALENDAR (50%) -->
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-gradient-primary text-white p-4">
                    <h4 class="card-title mb-0 text-center">
                        <i class="bi bi-calendar3-week me-2"></i>Appointment Calendar
                    </h4>
                </div>
                <div class="card-body p-0">
                    <div id="calendar" class="border-0"></div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDEBAR (25%) -->
        <div class="col-lg-3 col-md-12">
            <!-- Updates -->
            <div class="card shadow-sm mb-4 border-0 h-100">
                <div class="card-header bg-warning text-dark py-3">
                    <h6 class="card-title mb-0 text-center fw-bold">📢 Dra. Charina Updates</h6>
                </div>
                <div class="card-body p-3">
                    @forelse($updates as $update)
                        <div class="border-bottom py-3">
                            <a href="#" class="text-decoration-none text-dark" 
                               data-bs-toggle="modal" data-bs-target="#updateModal"
                               data-title="{{ $update->title }}"
                               data-content="{{ $update->content }}"
                               data-date="{{ $update->created_at->format('F d, Y') }}">
                                <h6 class="mb-1 fw-bold">{{ $update->title }}</h6>
                                <p class="small text-muted mb-1">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($update->content), 60) }}
                                </p>
                                <small class="text-primary">{{ $update->created_at->diffForHumans() }}</small>
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-bell-slash fs-1 mb-3 opacity-50"></i>
                            <p class="mb-0">No updates available</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Services -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white py-3">
                    <h6 class="card-title mb-0 text-center fw-bold">💎 Services & Prices</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-nowrap">Service</th>
                                    <th class="text-end text-nowrap">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                    <tr class="border-top">
                                        <td>{{ $service->service_name }}</td>
                                        <td class="text-success fw-bold text-end">₱{{ number_format($service->price, 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Your existing modals, styles, and scripts go here --}}
@stop
