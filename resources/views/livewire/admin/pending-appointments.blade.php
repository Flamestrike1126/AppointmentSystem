{{-- resources/views/livewire/admin/pending-appointments.blade.php --}}
<div class="relative space-y-4"
     @if(!$declineId && !$refundId && !$reschedId) wire:poll.5s="loadAppointments" @endif>


    {{-- Notification --}}
    @if($notification)
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition.opacity.duration.200ms
            x-init="setTimeout(() => { show = false; $wire.clearNotification() }, 3000)"
            class="fixed top-20 right-4 z-50 w-[320px] rounded-2xl border bg-white shadow-2xl"
        >
            <div class="flex items-start gap-3 p-4">
                <div class="mt-0.5">
                    @if($notificationType === 'success')
                        <div class="h-9 w-9 rounded-xl bg-green-50 text-green-700 flex items-center justify-center font-bold">✓</div>
                    @else
                        <div class="h-9 w-9 rounded-xl bg-red-50 text-red-700 flex items-center justify-center font-bold">!</div>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold {{ $notificationType === 'success' ? 'text-green-700' : 'text-red-700' }}">
                        {{ $notification }}
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">This message will disappear automatically.</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        {{-- Top Bar --}}
        <div class="p-5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between border-b border-slate-200">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Pending Appointments</h2>
                <p class="text-sm text-slate-500">Approve/decline paid bookings, review reschedules, handle refund requests.</p>
            </div>

            {{-- Chips --}}
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                    wire:click="setFilter('payment')"
                    wire:dblclick="setFilter('all')"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-full border text-sm font-semibold transition
                    {{ $filter === 'payment'
                        ? 'bg-blue-600 text-white border-blue-600'
                        : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}"
                    title="Click = Payment only • Double-click = All"
                >
                    <span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                    Payment
                </button>

                <button type="button"
                    wire:click="setFilter('reschedule')"
                    wire:dblclick="setFilter('all')"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-full border text-sm font-semibold transition
                    {{ $filter === 'reschedule'
                        ? 'bg-purple-600 text-white border-purple-600'
                        : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}"
                    title="Click = Reschedule only • Double-click = All"
                >
                    <span class="h-2.5 w-2.5 rounded-full bg-purple-500"></span>
                    Reschedule
                </button>

                <button type="button"
                    wire:click="setFilter('refunds')"
                    wire:dblclick="setFilter('all')"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-full border text-sm font-semibold transition
                    {{ $filter === 'refunds'
                        ? 'bg-amber-600 text-white border-amber-600'
                        : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}"
                    title="Click = Refunds • Double-click = All"
                >
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    Refunds
                </button>

                <button type="button"
                    wire:click="setFilter('all')"
                    class="inline-flex items-center px-3 py-2 rounded-full border text-sm font-semibold transition
                    {{ $filter === 'all'
                        ? 'bg-slate-900 text-white border-slate-900'
                        : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}"
                >
                    All
                </button>

                <span class="ml-1 inline-flex items-center px-3 py-2 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-sm font-semibold">
                    Total: {{ count($appointments) }}
                </span>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr class="text-left">
                        <th class="px-5 py-3 font-semibold">Client</th>
                        <th class="px-5 py-3 font-semibold">Contact</th>
                        <th class="px-5 py-3 font-semibold">Schedule</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Payment</th>
                        <th class="px-5 py-3 font-semibold text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($appointments as $app)
                        @php
                            $rowRefundCode = null;
                            if (!empty($app->admin_comment) && preg_match('/REFUND_CODE:([A-Z0-9-]+)/', $app->admin_comment, $rm)) {
                                $rowRefundCode = $rm[1] ?? null;
                            }
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900">
                                    {{ $app->client_name ?? $app->user_name }}
                                </div>
                                <div class="text-xs text-slate-500">ID: #{{ $app->id }}</div>
                                @if($app->status === 'declined' && $app->decline_type)
                                    <div class="text-xs mt-1">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full border
                                            {{ $app->decline_type === 'clinic_fault'
                                                ? 'bg-amber-50 text-amber-700 border-amber-100'
                                                : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                            Decline: {{ $app->decline_type === 'clinic_fault' ? 'Clinic Fault' : 'User Fault' }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="text-slate-700 break-all">{{ $app->email ?? $app->user_email }}</div>
                                <div class="text-xs text-slate-500">{{ $app->phone_number ?? $app->user_phone }}</div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="text-slate-900 font-semibold">
                                    {{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                @if($app->status === 'pending')
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 font-semibold text-xs">
                                        <span class="h-2 w-2 rounded-full bg-blue-500"></span> Pending Admin Decision
                                    </span>
                                @elseif($app->status === 'reschedule_requested')
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-purple-50 text-purple-700 border border-purple-100 font-semibold text-xs">
                                        <span class="h-2 w-2 rounded-full bg-purple-500"></span> Reschedule Request
                                    </span>
                                @elseif($app->status === 'declined')
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 text-red-700 border border-red-100 font-semibold text-xs">
                                        <span class="h-2 w-2 rounded-full bg-red-500"></span> Declined
                                    </span>
                                @elseif($app->status === 'approved')
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 font-semibold text-xs">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Approved
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif

                                @if($app->refund_requested_at)
                                    <div class="text-xs text-amber-700 mt-2 font-semibold">
                                        💰 Refund requested
                                    </div>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($app->payment_status === 'paid' || $app->payment_status === 'verified')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 font-semibold text-xs">
                                        ✓ Paid
                                    </span>
                                @elseif($app->payment_status === 'pending_payment')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-yellow-50 text-yellow-700 border border-yellow-100 font-semibold text-xs">
                                        ⏳ Pending Payment
                                    </span>
                                @elseif($app->payment_status === 'refunded')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-semibold text-xs">
                                        ↩ Refunded
                                    </span>
                                @elseif($app->payment_status === 'refund_for_claim')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 border border-amber-100 font-semibold text-xs">
                                        🧾 Refund For Claim
                                    </span>
                                @elseif($app->payment_status === 'refund_claim_expired')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-red-50 text-red-700 border border-red-100 font-semibold text-xs">
                                        Refund Claim Expired
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                {{-- PENDING + PAID: Approve / Decline --}}
                                @if($app->status === 'pending' && in_array($app->payment_status, ['paid','verified']))
                                    <div class="inline-flex gap-2">
                                        <button
                                            wire:click="approveAppointment({{ $app->id }})"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-300"
                                        >
                                            ✅ <span>Approve</span>
                                        </button>

                                        <button
                                            wire:click="openDecline({{ $app->id }})"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-red-300"
                                        >
                                            ❌ <span>Decline</span>
                                        </button>
                                    </div>

                                {{-- RESCHEDULE --}}
                                @elseif($app->status === 'reschedule_requested')
                                    <button
                                        wire:click="openReschedule({{ $app->id }})"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300"
                                    >
                                        🗓 <span>Review</span>
                                    </button>

                                {{-- REFUND action for refund requests or clinic-fault declines --}}
                                @elseif(
                                    in_array($app->payment_status, ['paid','verified'])
                                    && is_null($app->refunded_at)
                                    && (
                                        !is_null($app->refund_requested_at)
                                        || ($app->status === 'declined' && $app->decline_type === 'clinic_fault')
                                    )
                                )
                                    <button
                                        wire:click="openRefund({{ $app->id }})"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-amber-300"
                                    >
                                        @if(!is_null($app->refund_requested_at))
                                            👁️ <span>Review</span>
                                        @else
                                            💰 <span>Refund</span>
                                        @endif
                                    </button>
                                @elseif($app->payment_status === 'refund_for_claim')
                                    <button
                                        wire:click="markRefundClaimed({{ $app->id }})"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-300"
                                    >
                                        ✅ <span>Mark Claimed (Cash Released)</span>
                                    </button>
                                @else
                                    <span class="text-slate-400 text-sm">—</span>
                                @endif

                                @if($rowRefundCode)
                                    <div class="text-xs text-slate-600 mt-2">
                                        Code: <span class="font-mono font-semibold">{{ $rowRefundCode }}</span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10">
                                <div class="mx-auto max-w-md">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-100 mx-auto flex items-center justify-center text-slate-500 font-bold">—</div>
                                    <p class="mt-3 font-semibold text-slate-700">No pending actions</p>
                                    <p class="text-sm text-slate-500">When users book, request reschedule, or request refund, they will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RESCHEDULE REVIEW MODAL --}}
    @if($reschedId)
        @php
            $reschedApp = collect($appointments)->firstWhere('id', $reschedId);
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="w-full max-w-xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900">Review Reschedule Request</h3>
                        <button wire:click="closeReschedule" class="text-slate-500 hover:text-slate-700">×</button>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">Approve the new schedule or decline the request and keep current approved schedule.</p>
                </div>

                <div class="p-5 space-y-4">
                    @if($reschedApp)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-700 space-y-1">
                            <div><span class="font-semibold">Client:</span> {{ $reschedApp->client_name ?? $reschedApp->user_name ?? 'N/A' }}</div>
                            <div>
                                <span class="font-semibold">Current:</span>
                                {{ !empty($reschedApp->date) ? \Carbon\Carbon::parse($reschedApp->date)->format('M d, Y') : 'N/A' }}
                                {{ !empty($reschedApp->Time) ? \Carbon\Carbon::parse($reschedApp->Time)->format('h:i A') : '' }}
                            </div>
                            <div>
                                <span class="font-semibold">Requested:</span>
                                {{ !empty($reschedApp->reschedule_date) ? \Carbon\Carbon::parse($reschedApp->reschedule_date)->format('M d, Y') : 'N/A' }}
                                {{ !empty($reschedApp->reschedule_time) ? \Carbon\Carbon::parse($reschedApp->reschedule_time)->format('h:i A') : '' }}
                            </div>
                            <div><span class="font-semibold">Reason:</span> {{ $reschedApp->reschedule_reason ?? 'No reason provided.' }}</div>
                            @if(!empty($reschedApp->reschedule_notes))
                                <div><span class="font-semibold">Notes:</span> {{ $reschedApp->reschedule_notes }}</div>
                            @endif
                        </div>
                    @endif

                    <div>
                        <label class="text-sm font-semibold text-slate-700">Decline note (required if declining)</label>
                        <textarea
                            wire:model="declineReason"
                            rows="3"
                            class="mt-2 w-full rounded-xl border border-slate-200 p-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-200"
                            placeholder="Reason if you decline this reschedule request"
                        ></textarea>
                        @error('declineReason') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="p-5 border-t border-slate-200 flex justify-end gap-2">
                    <button wire:click="closeReschedule" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50">
                        Close
                    </button>
                    <button wire:click="declineReschedule" class="px-4 py-2 rounded-xl bg-slate-700 hover:bg-slate-800 text-white font-semibold shadow-sm">
                        Decline Request
                    </button>
                    <button wire:click="approveReschedule" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-semibold shadow-sm">
                        Approve New Schedule
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- DECLINE MODAL --}}
    @if($declineId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900">Decline Appointment</h3>
                        <button wire:click="closeDecline" class="text-slate-500 hover:text-slate-700">✕</button>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">Choose decline type and leave a short comment.</p>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-700">Decline Type</label>
                        <div class="mt-2 space-y-2">
    <label class="flex items-center gap-2">
        <input
            type="radio"
            name="decline_type"
            wire:model="decline_type"
            value="user_fault"
        >
        <span class="text-sm text-slate-700">User Fault (no refund)</span>
    </label>

    <label class="flex items-center gap-2">
        <input
            type="radio"
            name="decline_type"
            wire:model="decline_type"
            value="clinic_fault"
        >
        <span class="text-sm text-slate-700">Clinic Fault (eligible for reschedule/refund)</span>
    </label>
</div>

                        @error('decline_type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700">Admin Comment</label>
                        <textarea
                            wire:model="decline_comment"
                            rows="3"
                            class="mt-2 w-full rounded-xl border border-slate-200 p-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-200"
                            placeholder="e.g. Doctor emergency / user unavailable / incomplete info..."
                        ></textarea>
                        @error('decline_comment') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror

                        @if($decline_type === 'clinic_fault')
                            <p class="text-xs text-amber-700 mt-2">
                                Clinic fault: user can reschedule for free or request a refund (admin must confirm).
                            </p>
                        @endif
                    </div>
                </div>

                <div class="p-5 border-t border-slate-200 flex justify-end gap-2">
                    <button wire:click="closeDecline" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50">
                        Cancel
                    </button>
                    <button wire:click="submitDecline" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold shadow-sm">
                        Decline
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- REFUND MODAL --}}
    @if($refundId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900">Process Refund</h3>
                        <button wire:click="closeRefund" class="text-slate-500 hover:text-slate-700">✕</button>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">
                        This will approve refund for in-clinic payout. User must present their refund claim code.
                    </p>
                </div>

                <div class="p-5 space-y-3">
                    @if($refund_preview)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-700 space-y-1">
                            <div><span class="font-semibold">Client:</span> {{ $refund_preview['client_name'] ?? 'N/A' }}</div>
                            <div><span class="font-semibold">Schedule:</span>
                                {{ !empty($refund_preview['date']) ? \Carbon\Carbon::parse($refund_preview['date'])->format('M d, Y') : 'N/A' }}
                                {{ !empty($refund_preview['time']) ? \Carbon\Carbon::parse($refund_preview['time'])->format('h:i A') : '' }}
                            </div>
                            <div><span class="font-semibold">Cancellation reason:</span> {{ $refund_preview['admin_comment'] ?? 'No reason provided.' }}</div>
                            @if(!empty($refund_preview['refund_code']))
                                <div><span class="font-semibold">Refund claim code:</span> <span class="font-mono">{{ $refund_preview['refund_code'] }}</span></div>
                            @endif
                            @if(!empty($refund_preview['refund_requested_at']))
                                <div><span class="font-semibold">Requested at:</span> {{ \Carbon\Carbon::parse($refund_preview['refund_requested_at'])->format('M d, Y h:i A') }}</div>
                            @endif
                        </div>
                    @endif

                    <label class="text-sm font-semibold text-slate-700">Notes (optional)</label>
                    <textarea
                        wire:model="refund_note"
                        rows="3"
                        class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-200"
                        placeholder="e.g. Clinic schedule conflict refund"
                    ></textarea>

                    <p class="text-xs text-slate-500">
                        Note: Refund will fail if <span class="font-semibold">paymongo_payment_id</span> is missing.
                        Store it from your PayMongo webhook when payment succeeds.
                    </p>

                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="refund_review_confirmed" class="rounded border-slate-300">
                        I reviewed the cancellation reason and approve this refund.
                    </label>
                </div>

                <div class="p-5 border-t border-slate-200 flex justify-end gap-2">
                    <button wire:click="closeRefund" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50">
                        Cancel
                    </button>
                    <button wire:click="processRefund" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-semibold shadow-sm">
                        Approve In-Clinic Refund
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
