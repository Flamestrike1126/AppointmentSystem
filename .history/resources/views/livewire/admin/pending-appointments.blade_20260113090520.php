<div class="relative">
    {{-- Notification Popup --}}
    @if($notification)
    <div 
        x-data 
        x-init="
            $nextTick(() => {
                setTimeout(() => notificationVisible = false, 4000);
            })"
        x-show="notificationVisible = true" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-x-full"
        x-transition:enter-end="opacity-100 transform translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-x-0"
        x-transition:leave-end="opacity-0 transform translate-x-full"
        class="fixed top-20 right-4 z-[100] max-w-sm w-full mx-2"
    >
        <div class="bg-white border-2 shadow-2xl rounded-xl p-5 ring-4 ring-opacity-20 @if($notificationType === 'success') ring-green-500 @else ring-red-500 @endif">
            <div class="flex items-start">
                <div class="flex-shrink-0 pt-0.5">
                    @if($notificationType === 'success')
                        <svg class="h-7 w-7 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    @else
                        <svg class="h-7 w-7 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    @endif
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-semibold text-gray-900 leading-relaxed">{{ $notification }}</p>
                </div>
                <button 
                    @click="notificationVisible = false; $wire.clearNotification()" 
                    class="ml-2 flex-shrink-0 -mr-1 p-1 hover:bg-gray-100 rounded-full transition-colors"
                    title="Close"
                >
                    <svg class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
    <tr class="bg-gradient-to-r from-slate-100 to-slate-200">
        <th>Client</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Services</th>
        <th>Date</th>
        <th>Time</th>
        <th>Booked</th>
        <th>Status</th>
        <th>Payment Status</th>
        <th>Payment Proof</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody class="divide-y divide-slate-200">
    @forelse ($appointments as $app)
    <tr class="hover:bg-slate-50">
        <td>{{ $app->client_name ?? $app->user_name }}</td>
        <td>{{ Str::limit($app->email ?? $app->user_email, 20) }}</td>
        <td>{{ Str::limit($app->phone_number ?? $app->user_phone, 14) }}</td>
        <td>
            @php $services = json_decode($app->services, true) ?? []; @endphp
            @forelse($services as $service)
                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-1">{{ Str::limit($service, 12) }}</span>
            @empty
                <span class="text-xs text-slate-400">No services</span>
            @endforelse
        </td>
        <td>{{ \Carbon\Carbon::parse($app->date)->format('M d') }}</td>
        <td>{{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}</td>
        <td>#{{ $loop->iteration }}</td>
        <td>{{ ucfirst($app->status) }}</td>
        <td>
            @if($app->payment_status === 'paid')
                <span class="text-green-600 font-semibold">Paid</span>
            @elseif($app->payment_status === 'pending')
                <span class="text-yellow-600 font-semibold">Pending</span>
            @else
                <span class="text-red-600 font-semibold">{{ ucfirst($app->payment_status) }}</span>
            @endif
        </td>
        <td>
            @if($app->payment_proof)
                <a href="{{ asset('storage/' . $app->payment_proof) }}" target="_blank" class="text-blue-600 underline text-sm">View</a>
            @else
                <span class="text-gray-400 text-sm">N/A</span>
            @endif
        </td>
        <td class="flex gap-2">
            <button wire:click="approve({{ $app->id }})" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg font-medium transition-all shadow-sm">✅ Approve</button>
            <button wire:click="openDecline({{ $app->id }})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg font-medium transition-all shadow-sm">❌ Decline</button>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="11" class="text-center py-10">No pending appointments.</td>
    </tr>
    @endforelse
</tbody>

        </table>

        <!-- Decline Modal -->
        @if($declineId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="bg-white p-8 rounded-2xl w-full max-w-md mx-4 shadow-2xl border border-slate-200">
                <h3 class="font-bold text-xl mb-6 text-slate-900">Decline Appointment</h3>
                <textarea 
                    wire:model.live="admin_comment" 
                    placeholder="Enter reason for declining this appointment..."
                    class="w-full p-4 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-vertical min-h-[100px] transition-all"
                    rows="4"
                ></textarea>
                @error('admin_comment') 
                    <span class="text-red-500 text-sm mt-1 block font-medium">{{ $message }}</span> 
                @enderror
                <div class="mt-6 flex justify-end gap-3">
                    <button 
                        wire:click="$set('declineId', null)" 
                        class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl transition-all shadow-sm"
                    >
                        Cancel
                    </button>
                    <button 
                        wire:click="decline" 
                        class="px-6 py-2.5 bg-red-500 hover:bg-red-600 text-white font-medium rounded-xl transition-all shadow-sm flex items-center gap-2"
                        wire:loading.attr="disabled"
                        wire:target="decline"
                    >
                        <svg wire:loading.remove wire:target="decline" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        <span wire:loading.remove wire:target="decline">Decline Appointment</span>
                        <span wire:loading wire:target="decline">Declining...</span>
                    </button>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Alpine.js - Add this if not already in your layout --}}
@once
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endonce
