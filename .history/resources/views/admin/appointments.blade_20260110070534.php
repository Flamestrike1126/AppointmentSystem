@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')
@section('page-title', 'Upcoming Appointments')

@section('content')
<style>
/* Professional Card-Based Design */
.appointments-card {
    background: var(--bg-primary);
    border: 1px solid var(--border);
    border-radius: 20px;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
}

.filters-container {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid var(--border);
    padding: 24px;
}

/* Large Professional Filters */
.filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    font-size: 16px;
    font-weight: 500;
    border: 2px solid transparent;
    border-radius: 50px;
    text-decoration: none;
    color: var(--text-secondary);
    background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(10px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    min-height: 48px;
    white-space: nowrap;
    box-shadow: var(--shadow-sm);
}

.filter-chip:hover {
    background: white;
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.filter-chip.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
    transform: translateY(-1px);
}

/* Professional Status Pills - LARGER */
.status-pill {
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 36px;
    box-shadow: var(--shadow-sm);
}

.status-pending { 
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e; 
}
.status-approved, .status-confirmed { 
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af; 
}
.status-completed, .status-done { 
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46; 
}
.status-no-show, .status-did-not-attend { 
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #78350f; 
}
.status-cancelled, .status-declined { 
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b; 
}
.status-rescheduled { 
    background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
    color: #3730a3; 
}

/* Service Badges - Professional */
.service-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
    margin: 2px 4px 2px 0;
    box-shadow: var(--shadow-sm);
}

/* Appointments List - Cards */
.appointment-card {
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    background: var(--bg-primary);
    transition: all 0.3s ease;
    box-shadow: var(--shadow-sm);
}

.appointment-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
    border-color: var(--primary-light);
}

/* Action Buttons - Large Professional */
.action-btn {
    width: 56px !important;
    height: 56px !important;
    padding: 0 !important;
    border-radius: 14px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 20px !important;
    border: 2px solid transparent !important;
    transition: all 0.2s ease !important;
    box-shadow: var(--shadow-sm) !important;
}

.action-btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
    color: white !important;
}

.action-btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary)) !important;
    transform: translateY(-2px) !important;
    box-shadow: var(--shadow-lg) !important;
}

.action-btn-outline {
    background: transparent !important;
    color: var(--primary) !important;
    border-color: var(--primary) !important;
}

.action-btn-outline:hover {
    background: var(--primary) !important;
    color: white !important;
    transform: translateY(-1px) !important;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 40px;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 1.5rem;
}
</style>

<div class="py-8">
    <!-- Professional Header Card -->
    <div class="appointments-card mb-8">
        <div class="filters-container">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <i class="fas fa-calendar-check text-2xl text-blue-600"></i>
                <h1 class="text-3xl font-bold text-gray-900">Upcoming Appointments</h1>
            </div>
            
            <!-- Professional Filter Chips -->
            <div class="flex flex-wrap gap-3">
                <a href="?range=today" class="filter-chip {{ request('range') == 'today' ? 'active' : '' }}">
                    <i class="fas fa-calendar-day"></i> Today
                </a>
                <a href="?range=this_week" class="filter-chip {{ request('range') == 'this_week' ? 'active' : '' }}">
                    <i class="fas fa-calendar-week"></i> This Week
                </a>
                <a href="?range=next_week" class="filter-chip {{ request('range') == 'next_week' ? 'active' : '' }}">
                    <i class="fas fa-forward"></i> Next Week
                </a>
                <a href="?range=this_month" class="filter-chip {{ request('range') == 'this_month' ? 'active' : '' }}">
                    <i class="fas fa-calendar-month"></i> This Month
                </a>
                <a href="?range=next_month" class="filter-chip {{ request('range') == 'next_month' ? 'active' : '' }}">
                    Today +1 Month
                </a>
                <a href="?range=all" class="filter-chip {{ !request('range') || request('range') == 'all' ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i> All Upcoming
                </a>
            </div>
        </div>
    </div>

    <!-- Appointments Content -->
    <div class="max-w-7xl mx-auto">
        @forelse($appointments as $app)
            <!-- Individual Appointment Card -->
            <div class="appointment-card">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                    <!-- Client Info -->
                    <div>
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-xl">
                                {{ substr($app->client_name ?? $app->user_name ?? '', 0, 2) }}
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">{{ $app->client_name ?? $app->user_name }}</h3>
                                <p class="text-gray-600">{{ $app->email ?? $app->user_email }}</p>
                                <p class="text-gray-500 font-mono">{{ $app->phone_number ?? $app->user_phone }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Services & Status -->
                    <div class="lg:col-span-2">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Services -->
                            <div>
                                <label class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3 block">Services</label>
                                <div class="flex flex-wrap gap-2">
                                    @php $services = json_decode($app->services, true) ?? []; @endphp
                                    @forelse($services as $service)
                                        <span class="service-badge">
                                            <i class="fas fa-check-circle text-xs"></i>
                                            {{ $service }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400 italic text-sm">No services selected</span>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Date/Time & Status -->
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-2 block">Date & Time</label>
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-3 text-lg font-semibold text-gray-900">
                                            <i class="fas fa-calendar text-blue-500"></i>
                                            {{ \Carbon\Carbon::parse($app->date)->format('MMM D, YYYY') }}
                                        </div>
                                        <div class="flex items-center gap-3 text-lg font-semibold text-gray-900">
                                            <i class="fas fa-clock text-purple-500"></i>
                                            {{ \Carbon\Carbon::parse($app->Time)->format('h:mm A') }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div>
                                    @if($app->admin_comment)
                                        <div class="mb-2 p-3 bg-orange-50 border border-orange-200 rounded-2xl text-sm text-orange-800">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            {{ $app->admin_comment }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons - Bottom Right -->
                <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
                    <button class="action-btn action-btn-primary" onclick="sendReminder({{ $app->id }})" title="Send Reminder SMS">
                        <i class="fas fa-bell"></i>
                    </button>
                    <button class="action-btn action-btn-outline" data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}" title="Update Status">
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            </div>

            <!-- Status Update Modal -->
            @include('admin.appointments.partials.status-modal', ['appointment' => $app])

        @empty
            <div class="appointments-card text-center empty-state">
                <i class="fas fa-calendar-times"></i>
                <h3 class="text-2xl font-bold text-gray-500 mb-4">No Upcoming Appointments</h3>
                <p class="text-lg text-gray-400 mb-6">All caught up! No appointments in the selected time range.</p>
                <a href="{{ url('/admin/appointments') }}" class="filter-chip active inline-flex">
                    <i class="fas fa-calendar-check mr-2"></i>
                    View All Appointments
                </a>
            </div>
        @endforelse
    </div>
</div>

<script>
function sendReminder(appointmentId) {
    if (confirm('📱 Send reminder SMS to this client?')) {
        const button = event.target.closest('button');
        const originalIcon = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(`{{ url('admin/appointments') }}/${appointmentId}/reminder`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                button.innerHTML = '<i class="fas fa-check text-green-400"></i>';
                setTimeout(() => {
                    alert('✅ ' + data.message);
                }, 500);
            } else {
                alert('❌ ' + (data.error || 'Failed to send reminder'));
                button.innerHTML = originalIcon;
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error(error);
            alert('❌ Network error. Please try again.');
            button.innerHTML = originalIcon;
            button.disabled = false;
        });
    }
}
</script>
@endsection
