<div class="relative space-y-4" wire:poll.5s="loadAppointments">

    {{-- Notification (keep yours) --}}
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

    {{-- ✅ ONE CLEAN CARD --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        {{-- ✅ Top Bar (chips live here) --}}
        <div class="p-5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between border-b border-slate-200">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Pending Appointments</h2>
                <p class="text-sm text-slate-500">Confirm payment or review reschedule requests.</p>
            </div>

            {{-- Chips --}}
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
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

                <button
                    type="button"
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

                <button
                    type="button"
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

        {{-- ✅ Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr class="text-left">
                        <th class="px-5 py-3 font-semibold">Client</th>
                        <th class="px-5 py-3 font-semibold">Contact</th>
                        <th class="px-5 py-3 font-semibold">Schedule</th>
                        <th class="px-5 py-3 font-semibold">Type</th>
                        <th class="px-5 py-3 font-semibold">Payment</th>
                        <th class="px-5 py-3 font-semibold text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($appointments as $app)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900">
                                    {{ $app->client_name ?? $app->user_name }}
                                </div>
                                <div class="text-xs text-slate-500">ID: #{{ $app->id }}</div>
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
                                        <span class="h-2 w-2 rounded-full bg-blue-500"></span> Payment Review
                                    </span>
                                @elseif($app->status === 'reschedule_requested')
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-purple-50 text-purple-700 border border-purple-100 font-semibold text-xs">
                                        <span class="h-2 w-2 rounded-full bg-purple-500"></span> Reschedule Request
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($app->payment_proof)
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 font-semibold text-xs">
                                        ✓ Proof uploaded
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-50 text-slate-500 border border-slate-200 font-semibold text-xs">
                                        — No proof
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if($app->status === 'pending')
                                    @if($app->payment_proof)
                                        <button
                                            wire:click="openVerifyPayment({{ $app->id }})"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                                        >
                                            💳 <span>Confirm</span>
                                        </button>
                                    @else
                                        <button disabled class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-200 text-slate-500 font-semibold cursor-not-allowed">
                                            Waiting
                                        </button>
                                    @endif

                                @elseif($app->status === 'reschedule_requested')
                                    <button
                                        wire:click="openReschedule({{ $app->id }})"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-300"
                                    >
                                        🗓 <span>Review</span>
                                    </button>
                                @else
                                    <span class="text-slate-400 text-sm">N/A</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10">
                                <div class="mx-auto max-w-md">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-100 mx-auto flex items-center justify-center text-slate-500 font-bold">—</div>
                                    <p class="mt-3 font-semibold text-slate-700">No pending actions</p>
                                    <p class="text-sm text-slate-500">When users book or request a reschedule, they will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- keep your modals below unchanged --}}
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
