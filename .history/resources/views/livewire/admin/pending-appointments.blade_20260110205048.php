<div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="bg-gradient-to-r from-slate-100 to-slate-200">
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Client</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Email</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Phone</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Services</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Date</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Time</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Booked</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Status</th>
                <th class="py-3 px-4 text-left text-xs font-bold text-slate-700 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($appointments as $app)
                <tr class="hover:bg-slate-50 transition">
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
                            <span class="text-xs text-slate-400">No services</span>
                        @endforelse
                    </td>
                    <td class="py-4 px-4 font-semibold text-sm">
                        {{ \Carbon\Carbon::parse($app->date)->format('M d') }}
                    </td>
                    <td class="py-4 px-4 font-mono font-semibold text-blue-600 text-sm">
                        {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-indigo-100 text-indigo-800">
                            #{{ $loop->iteration }}
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">
                            ⏳ Pending
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <div class="flex flex-col gap-2">
                            <button wire:click="approve({{ $app->id }})"
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 text-sm rounded-lg font-semibold shadow">
                                ✅ Approve
                            </button>
                            <button wire:click="openDecline({{ $app->id }})"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 text-sm rounded-lg font-semibold shadow">
                                ❌ Decline
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="py-20 text-center">
                        <div class="text-5xl mb-4">📅</div>
                        <h3 class="text-xl font-bold text-slate-400">No Pending Appointments</h3>
                        <p class="text-slate-500">You're all caught up!</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{-- Success / Declined popup --}}
@if (session()->has('success'))
    @php
        $message = session('success');
        $color = str_contains($message, 'declined') ? 'bg-red-500' : 'bg-green-500';
    @endphp
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-init="setTimeout(() => show = false, 3000)" 
        class="fixed top-5 right-5 {{ $color }} text-white px-4 py-3 rounded-lg shadow-lg z-50"
    >
        {{ $message }}
    </div>
@endif
</div>
<script>
    window.addEventListener('appointment-notification', event => {
        const type = event.detail.type; // success or error
        const message = event.detail.message;

        // Create popup div
        const popup = document.createElement('div');
        popup.textContent = message;
        popup.className = `fixed top-5 right-5 px-4 py-3 rounded-lg shadow-lg z-50 text-white ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        }`;

        document.body.appendChild(popup);

        // Auto-remove after 3 seconds
        setTimeout(() => popup.remove(), 3000);
    });
</script>

