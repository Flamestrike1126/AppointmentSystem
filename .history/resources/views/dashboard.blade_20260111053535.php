<x-app-layout>
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --light-bg: #f8f9fa;
            --white: #ffffff;
            --shadow-sm: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --shadow-md: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .clinic-card {
            border: none;
            border-radius: 1rem;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }
        .clinic-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.2);
        }
        .sidebar-widget {
            background: var(--white);
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid #e9ecef;
            margin-bottom: 1.5rem;
        }
        .calendar-container {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            height: 550px;
        }
        .status-badge {
            position: relative;
            top: -0.25rem;
        }
        .service-table {
            background: var(--white);
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .service-table th {
            background: linear-gradient(135deg, var(--primary-color), #0056b3);
            color: white;
            font-weight: 600;
        }
        .service-table td {
            border-color: #e9ecef;
        }
        .update-item {
            transition: background-color 0.2s;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            border-left: 3px solid var(--primary-color);
        }
        .update-item:hover {
            background-color: var(--light-bg);
        }
        .slots-progress {
            background: #e9ecef;
            height: 8px;
            border-radius: 10px;
            overflow: hidden;
            margin: 0.5rem 0;
        }
        .slots-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success-color), #20c997);
            transition: width 0.3s ease;
        }
        @media (max-width: 991.98px) {
            .calendar-container {
                height: 450px;
                margin-bottom: 1rem;
            }
        }
        @media (max-width: 767.98px) {
            .sidebar-widget {
                margin-bottom: 1rem;
            }
        }
        .fc-holiday {
            font-size: 0.8em;
            font-weight: 600;
        }
        .status-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
        }
        .status-circle.success {
            background: linear-gradient(135deg, var(--success-color), #20c997);
            color: white;
        }
        .status-circle.failed {
            background: linear-gradient(135deg, var(--danger-color), #c82333);
            color: white;
        }
    </style>

    <div class="py-4 py-md-5" style="background: linear-gradient(to bottom, #f0f8ff, #ffffff); min-height: 100vh;">
        <div class="container-fluid px-3 px-md-4">
            <div class="row g-4 g-md-5">

                <!-- LEFT SIDEBAR - col-lg-3 col-xl-2 -->
                <div class="col-lg-3 col-xl-2">
                    <!-- Today Card -->
                    <div class="sidebar-widget text-center">
                        <i class="fas fa-calendar-day text-primary mb-2" style="font-size: 2rem;"></i>
                        <h6 class="fw-bold mb-1">Today is:</h6>
                        <p class="h5 fw-semibold text-primary mb-0">{{ now()->format('l, F d, Y') }}</p>
                    </div>

                    <!-- Appointments Card -->
                    <div class="sidebar-widget">
                        <h6 class="fw-bold mb-3 d-flex align-items-center">
                            <i class="fas fa-clock me-2 text-success"></i>
                            Today's Appointments
                        </h6>
                        <div class="mb-3">
                            <span class="badge bg-success fs-6 status-badge">{{ $slotsTaken }}/10 Booked</span>
                        </div>
                        <div class="slots-progress">
                            <div class="slots-progress-fill" style="width: {{ ($slotsTaken / 10) * 100 }}%;"></div>
                        </div>
                        <p class="mb-0 mt-2 fw-semibold">Slots left: <span class="text-success h6">{{ $slotsLeft }}</span></p>
                    </div>

                    <!-- Office Hours Card -->
                    <div class="sidebar-widget">
                        <h6 class="fw-bold mb-3 d-flex align-items-center">
                            <i class="fas fa-map-marker-alt me-2 text-info"></i>
                            Office Hours & Location
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fas fa-clock me-2 text-muted"></i>Monday - Sunday, 8:00 AM - 5:30 PM</li>
                            <li class="mb-2"><i class="fas fa-building me-2 text-muted"></i>Ground Floor</li>
                            <li class="mb-2"><i class="fas fa-eye me-2 text-muted"></i>Dra. Charina's Eye Care</li>
                            <li><i class="fas fa-map-pin me-2 text-muted"></i>Malasiqui, Pangasinan</li>
                        </ul>
                    </div>
                </div>

                <!-- MAIN CONTENT - col-lg-6 col-xl-7 -->
                <div class="col-lg-6 col-xl-7">
                    <div class="calendar-container">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-dark mb-1">Appointment Calendar</h2>
                            <p class="text-muted mb-0">Click any available date to book</p>
                        </div>
                        <div id="calendar" class="fc"></div>
                    </div>
                </div>

                <!-- RIGHT SIDEBAR - col-lg-3 col-xl-3 -->
                <div class="col-lg-3">
                    <!-- Updates Card -->
                    <div class="sidebar-widget clinic-card h-100">
                        <h6 class="fw-bold text-center mb-4 pb-2 border-bottom">
                            <i class="fas fa-info-circle me-2 text-primary"></i>
                            Dra. Charina Updates
                        </h6>
                        @forelse($updates as $update)
                            <div class="update-item">
                                <a href="#" class="text-decoration-none text-dark"
                                   data-bs-toggle="modal" data-bs-target="#updateModal"
                                   data-title="{{ $update->title }}"
                                   data-content="{{ $update->content }}"
                                   data-date="{{ $update->created_at->format('F d, Y') }}">
                                    <strong class="d-block mb-1">{{ $update->title }}</strong>
                                    <small class="text-muted d-block">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($update->content), 70) }}...
                                    </small>
                                </a>
                            </div>
                        @empty
                            <p class="text-muted text-center py-4 mb-0">No updates available.</p>
                        @endforelse
                    </div>

                    <!-- Services Section -->
                    <div class="mt-4">
                        <h6 class="fw-bold text-center mb-3 pb-2 border-bottom text-primary">
                            <i class="fas fa-list-ul me-2"></i>List of Services
                        </h6>
                        <div class="service-table">
                            <table class="table table-hover table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-nowrap">Service</th>
                                        <th class="text-nowrap">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $service)
                                        <tr>
                                            <td class="fw-semibold">{{ $service->service_name }}</td>
                                            <td class="text-success fw-bold">₱{{ number_format($service->price, 0) }}</td>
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

    <!-- APPOINTMENT FORM MODAL -->
    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-primary">
                            <i class="fas fa-calendar-plus me-2"></i>
                            Set Appointment for <span id="modalDate" class="text-success fw-semibold"></span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body pt-0">
                        <input type="hidden" name="date" id="selectedDate">
                        <div class="alert alert-info border-0 d-flex align-items-center mb-4">
                            <i class="fas fa-info-circle me-2 flex-shrink-0"></i>
                            <strong>Available slots:</strong> {{ $slotsLeft }}
                        </div>

                        <!-- TIME SLOT -->
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Choose Time Slot</label>
                            <select class="form-select form-select-lg shadow-sm" name="Time" id="timeSelect" required>
                                <option value="">Select preferred time...</option>
                            </select>
                        </div>

                        <!-- CUSTOMER INFO -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control form-control-lg shadow-sm" 
                                       value="{{ Auth::user()->email ?? '' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control form-control-lg shadow-sm" name="contact_number" 
                                       value="{{ Auth::user()->contact_number ?? '' }}" required>
                            </div>
                        </div>

                        <!-- SERVICES -->
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-3">Select Services</label>
                            <div class="row g-2">
                                @foreach($services as $service)
                                    <div class="col-12 col-md-6">
                                        <div class="form-check ps-0 border rounded p-2 hover-bg-light">
                                            <input class="form-check-input me-3" type="checkbox" name="services[]" 
                                                   value="{{ $service->service_id }}" id="service-{{ $service->service_id }}">
                                            <label class="form-check-label w-100 p-2 mb-0 fw-semibold" 
                                                   for="service-{{ $service->service_id }}">
                                                {{ $service->service_name }}
                                                <span class="badge bg-success float-end ms-2">₱{{ $service->price }}</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- NOTES -->
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Additional Notes (Optional)</label>
                            <textarea class="form-control shadow-sm" name="notes" rows="3" 
                                      placeholder="Any special requirements or comments..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-success px-4 fw-bold">
                            <i class="fas fa-check me-1"></i>Confirm Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- UPDATE MODAL (Missing in original - added) -->
    <div class="modal fade" id="updateModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-primary" id="updateTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2"><strong>Date:</strong> <span id="updateDate" class="text-muted"></span></p>
                    <div id="updateContent" class="text-muted"></div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- STATUS MODAL -->
    @if(session('appointment_status'))
    <div class="modal fade show d-block" id="appointmentStatusModal" tabindex="-1" data-bs-backdrop="static" style="background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-5 border-0 shadow-lg">
                <div class="status-circle {{ session('appointment_status.type') === 'failed' ? 'failed' : 'success' }}">
                    {{ session('appointment_status.type') === 'failed' ? '✗' : '✓' }}
                </div>
                <h4 class="fw-bold mt-3 mb-2 {{ session('appointment_status.type') === 'failed' ? 'text-danger' : 'text-success' }}">
                    {{ session('appointment_status.title') }}
                </h4>
                <p class="lead text-muted mb-4">{{ session('appointment_status.message') }}</p>
                <button class="btn btn-primary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-check me-1"></i>OK
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Enhanced FullCalendar Script -->
    <script>
    // Your existing JavaScript code here (keeping the functionality intact)
    // ... (paste the entire original script content here)
    // Added: themeSystem: 'bootstrap5' for better integration
    var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        themeSystem: 'bootstrap5',
        // ... rest of your config
    });
    </script>

    @include('partials.chatbot')
</x-app-layout>
