@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header - Smaller font -->
        <div class="bg-white shadow-2xl rounded-3xl p-8 mb-8 border border-slate-200">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Pending Appointments</h1>
            <p class="text-slate-600 text-base">Review new appointment requests</p>
        </div>

        <!-- Table Card -->
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-100 to-slate-200">
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Client</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Email</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Phone</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Services</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Date</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Time</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Booked</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Status</th>
                            <th class="py-3 px-4 text-left font-bold text-xs text-slate-700 uppercase tracking-wide">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($appointments as $index => $app)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-4 px-4 font-semibold text-sm text-slate-900">
                                {{ $app->client_name ?? $app->user_name }}
                            </td>
                            <td class="py-4 px-4 text-sm text-slate-600">
                                {{ Str::limit($app->email ?? $app->user_email, 20) }}
                            </td>
                            <td class="py-4 px-4 text-sm text-slate-600">
                                {{ Str::limit($app->phone_number ?? $app->user_phone, 14) }}
                            </td>
                            <td class="py-4 px-4">
                                @php $services = json_decode($app->services, true) ?? []; @endphp
                                @forelse($services as $service)
                                    <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium mr-1 mb-1">
                                        {{ Str::limit($service, 12) }}
                                    </span>
                                @empty
                                    <span class="text-slate-400 text-xs">No services</span>
                                @endforelse
                            </td>
                            <td class="py-4 px-4 font-semibold text-sm text-slate-900">
                                {{ \Carbon\Carbon::parse($app->date)->format('M d') }}
                            </td>
                            <td class="py-4 px-4 font-semibold text-blue-600 text-sm font-mono">
                                {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                            </td>
                            <!-- NEW: Booking Order Column -->
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800 text-xs font-bold rounded-full">
                                    #{{ $loop->iteration }}
                                    <span class="ml-1 text-xs opacity-75">({{ \Carbon\Carbon::parse($app->created_at)->diffForHumans() }})</span>
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">
                                    ⏳ Pending
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <!-- Approve -->
                                    <form action="{{ route('admin.appointments.approve', $app->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 text-sm rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200 w-full sm:w-auto">
                                            ✅ Approve
                                        </button>
                                    </form>
                                    
                                    <!-- Decline -->
                                    <button onclick="openDeclineModal({{ $app->id }})" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 text-sm rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200 w-full sm:w-auto">
                                        ❌ Decline
                                    </button>
                                </div>

                                <!-- Decline Modal - Smaller fonts -->
                                <div id="declineModal{{ $app->id }}" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4" 
                                     x-data="{ open: false }" x-show="open" x-transition>
                                    <div class="bg-white rounded-2xl p-6 max-w-sm w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                                        <!-- Header -->
                                        <div class="flex justify-between items-center mb-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center mr-3">
                                                    <span class="text-xl">❌</span>
                                                </div>
                                                <div>
                                                    <h3 class="text-xl font-bold text-slate-900">Decline Request</h3>
                                                    <p class="text-sm text-slate-600">{{ $app->client_name ?? $app->user_name }}</p>
                                                </div>
                                            </div>
                                            <button onclick="closeDeclineModal({{ $app->id }})" 
                                                    class="text-slate-400 hover:text-slate-600 text-xl font-bold">×</button>
                                        </div>

                                        <!-- Content -->
                                        <div class="mb-5 p-3 bg-red-50 rounded-xl border border-red-100">
                                            <p class="text-slate-700 text-sm mb-1">
                                                <span class="font-semibold">{{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}</span>
                                            </p>
                                            <p class="font-semibold text-blue-600 text-base">
                                                {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                                            </p>
                                        </div>

                                        <!-- Form -->
                                        <form action="{{ route('admin.appointments.decline', $app->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-5">
                                                <label class="block text-slate-800 font-semibold mb-2 text-sm">Reason for Rejection <span class="text-red-500">*</span></label>
                                                <textarea name="admin_comment" required maxlength="255" 
                                                          class="w-full p-3 border-2 border-slate-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-200 resize-vertical text-sm font-medium" 
                                                          rows="3" 
                                                          placeholder="e.g., Double booking detected, Clinic full, Wrong info..."></textarea>
                                                <p class="text-xs text-slate-500 mt-1">Sent to client via SMS + Email</p>
                                            </div>
                                            
                                            <div class="flex flex-col sm:flex-row gap-2 pt-3 border-t border-slate-200">
                                                <button type="button" onclick="closeDeclineModal({{ $app->id }})" 
                                                        class="flex-1 bg-slate-200 hover:bg-slate-300 text-slate-800 px-4 py-2 rounded-lg font-semibold text-sm transition-colors">
                                                    Cancel
                                                </button>
                                                <button type="submit" 
                                                        class="flex-1 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-200">
                                                    Decline & Notify
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="py-20 text-center">
                                <div class="text-5xl mb-6">📅</div>
                                <h3 class="text-xl font-bold text-slate-400 mb-2">No Pending Appointments</h3>
                                <p class="text-slate-500 text-base">You're all caught up!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function openDeclineModal(id) {
    document.getElementById('declineModal' + id).classList.remove('hidden');
    document.getElementById('declineModal' + id).style.display = 'flex';
}

function closeDeclineModal(id) {
    document.getElementById('declineModal' + id).classList.add('hidden');
    document.getElementById('declineModal' + id).style.display = 'none';
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('bg-black')) {
        e.target.classList.add('hidden');
    }
});
</script>
@endsection
