<div>
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl">
            {{ session('message') }}
        </div>
    @endif

    <style>
        .filters-wrapper { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; justify-content: center; }
        .filter-btn { 
            @apply bg-gray-100 border border-gray-200 px-4 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-200 transform transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5; 
        }
        .filter-active { 
            @apply bg-gradient-to-r from-blue-500 to-indigo-600 text-white border-transparent shadow-lg; 
        }
        .status-pill { @apply px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-flex items-center gap-1 whitespace-nowrap; }
        .status-completed { @apply bg-gradient-to-r from-emerald-500 to-emerald-600 text-white; }
        .status-no-show { @apply bg-gradient-to-r from-amber-500 to-amber-600 text-white; }
        .status-cancelled { @apply bg-gradient-to-r from-red-500 to-red-600 text-white; }
        .status-checked-in { @apply bg-gradient-to-r from-blue-500 to-blue-600 text-white; }
        .service-badge { @apply bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium shadow-sm; }
        .icon-btn { @apply w-10 h-10 rounded-xl flex items-center justify-center text-sm font-medium shadow-lg hover:shadow-xl transform transition-all duration-200 hover:scale-105 hover:-translate-y-1; }
        .icon-btn-primary { @apply bg-gradient-to-r from-blue-500 to-indigo-600 text-white; }
        .icon-btn-success { @apply bg-gradient-to-r from-emerald-500 to-emerald-600 text-white; }
        .table-container { @apply bg-gradient-to-br from-white to-slate-50 border border-slate-200 rounded-3xl overflow-hidden shadow-2xl; }
    </style>

    <div class="max-w-7xl mx-auto p-8 lg:p-12">
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-4 bg-gradient-to-r from-blue-500 to-indigo-600 px-8 py-6 rounded-3xl shadow-2xl mb-8">
                <i class="fas fa-calendar-check text-3xl text-white"></i>
                <div>
                    <h1 class="text-4xl lg:text-5xl font-bold text-white tracking-tight">Appointments Dashboard</h1>
                    <p class="text-blue-100 text-lg font-medium mt-1">Manage clinic schedule efficiently</p>
                </div>
            </div>

            <div class="filters-wrapper">
                <a href="#" wire:click="$set('range', 'today')" class="filter-btn {{ $range == 'today' ? 'filter-active' : '' }}">Today</a>
                <a href="#" wire:click="$set('range', 'this_week')" class="filter-btn {{ $range == 'this_week' ? 'filter-active' : '' }}">This Week</a>
                <a href="#" wire:click="$set('range', 'next_week')" class="filter-btn {{ $range == 'next_week' ? 'filter-active' : '' }}">Next Week</a>
                <a href="#" wire:click="$set('range', 'this_month')" class="filter-btn {{ $range == 'this_month' ? 'filter-active' : '' }}">This Month</a>
                <a href="#" wire:click="$set('range', 'next_month')" class="filter-btn {{ $range == 'next_month' ? 'filter-active' : '' }}">Next Month</a>
                <a href="#" wire:click="$set('range', 'all')" class="filter-btn {{ $range == 'all' ? 'filter-active' : '' }}">All</a>
            </div>
        </div>

        <div class="table-container">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-50 to-slate-100">
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Client</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Services</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Time</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($schedules as $schedule)
                            <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 transform hover:-translate-y-1">
                                <td class="px-6 py-5 font-medium text-slate-900">{{ Str::limit($schedule->client_name, 15) }}</td>
                                <td class="px-6 py-5 text-sm text-slate-600">{{ Str::limit($schedule->email, 20) }}</td>
                                <td class="px-6 py-5 text-sm text-slate-600">{{ Str::limit($schedule->phone_number, 14) }}</td>
                                <td class="px-6 py-5">
                                    @php $services = json_decode($schedule->services, true) ?? []; @endphp
                                    <div class="flex flex-wrap gap-1 justify-center">
                                        @forelse(array_slice($services, 0, 2) as $service)
                                            <span class="service-badge">{{ Str::limit($service, 10) }}</span>
                                        @empty
                                            <span class="text-slate-500 text-xs px-3 py-1 rounded-full bg-slate-100">No Services</span>
                                        @endforelse
                                        @if(count($services) > 2)
                                            <span class="text-slate-600 text-xs font-bold">+{{ count($services)-2 }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-sm font-medium text-slate-900">{{ \Carbon\Carbon::parse($schedule->date)->format('M j, Y') }}</td>
                                <td class="px-6 py-5 text-sm font-semibold text-slate-900">{{ \Carbon\Carbon::parse($schedule->Time)->format('g:i A') }}</td>
                                <td class="px-6 py-5">
                                    <span class="status-pill 
                                        @if(in_array($schedule->status, ['completed', 'done'])) status-completed
                                        @elseif(in_array($schedule->status, ['no-show', 'did not attend'])) status-no-show
                                        @elseif($schedule->status == 'cancelled') status-cancelled
                                        @elseif($schedule->status == 'checked-in') status-checked-in
                                        @else status-pending
                                        @endif">
                                        {{ Str::words(ucfirst(str_replace(['-', '_'], ' ', $schedule->status)), 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex gap-2 justify-center">
                                        @if(in_array($schedule->status, ['pending', 'confirmed', 'approved']))
                                            <button wire:click="checkIn({{ $schedule->id }})" class="icon-btn icon-btn-primary" title="Check-in">
                                                <i class="fas fa-sign-in-alt"></i>
                                            </button>
                                            <button wire:click="completeAppointment({{ $schedule->id }})" class="icon-btn icon-btn-success" title="Complete">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        @else
                                            <button wire:click="openStatusModal({{ $schedule->id }})" class="icon-btn bg-slate-500 hover:bg-slate-600 text-white" title="Update Status">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-20 text-center text-xl text-slate-500">
                                    <i class="fas fa-calendar-times text-4xl mb-4 block text-slate-300"></i>
                                    No Appointments Yet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($showStatusModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" wire:click.self="$set('showStatusModal', false)">
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-6">Update Status</h3>
                    <select wire:model.live="selectedStatus" class="w-full p-4 border-2 border-slate-200 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 text-lg mb-6">
                        <option value="completed">✅ Completed</option>
                        <option value="checked-in">📍 Checked-in</option>
                        <option value="no-show">⏰ No Show</option>
                        <option value="cancelled">❌ Cancelled</option>
                        <option value="rescheduled">🔄 Rescheduled</option>
                    </select>
                    <div class="flex gap-3">
                        <button wire:click="$set('showStatusModal', false)" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium py-3 px-6 rounded-xl transition-all duration-200">Cancel</button>
                        <button wire:click="updateStatus" class="flex-1 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-medium py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 hover:-translate-y-0.5">Update & Process</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
