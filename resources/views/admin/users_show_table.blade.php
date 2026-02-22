@extends('admin.layouts.app')

@section('page-title', 'User Profile')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 p-6">
    {{-- User Header --}}
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <div class="flex flex-col lg:flex-row lg:items-center gap-6">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                    {{ strtoupper(substr(($user->name ?? 'User'), 0, 2)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $user->name ?? 'User' }}</h1>
                    <p class="text-lg text-gray-600">{{ $user->email ?? 'No email' }}</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ count($schedules ?? []) }}</div>
                    <div class="text-sm text-gray-500">Appointments</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ count($transactions ?? []) }}</div>
                    <div class="text-sm text-gray-500">Purchases</div>
                </div>
            </div>
        </div>
    </div>
    {{-- Admin Restriction Panel --}}
<div class="bg-white rounded-lg shadow-sm border p-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Account Status</h2>

            @if($user->isRestricted())
    @if(is_null($user->blocked_until))
        <span class="inline-block mt-2 px-3 py-1 bg-red-100 text-red-800 text-sm font-semibold rounded-full">
            Permanently Restricted
        </span>
    @else
        <span class="inline-block mt-2 px-3 py-1 bg-orange-100 text-orange-800 text-sm font-semibold rounded-full">
            Temporarily Restricted
        </span>
        <p class="text-sm text-gray-600 mt-1">
            Until: <strong>{{ $user->blocked_until->format('M d, Y H:i') }}</strong>
        </p>
    @endif

    @if($user->blocked_reason)
        <p class="text-sm text-gray-600 mt-1">
            Reason: {{ $user->blocked_reason }}
        </p>
    @endif
@else
    <span class="inline-block mt-2 px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
        Active
    </span>
@endif

        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-3">
            @if($user->isRestricted())
                <form method="POST" action="{{ route('admin.users.unblock', $user->id) }}">
                    @csrf
                    <button class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700">
                        Unblock User
                    </button>
                </form>
            @else
                <button onclick="document.getElementById('restrictModal').classList.remove('hidden')"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700">
                    Restrict User
                </button>
            @endif
        </div>
    </div>
</div>

    {{-- Tabs --}}
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="border-b">
            <nav class="flex -mb-px">
                <button onclick="showTab('appointments', this)" class="tab-btn px-6 py-3 font-semibold border-b-2 border-blue-500 text-blue-600">Appointments</button>
                <button onclick="showTab('purchases', this)" class="tab-btn px-6 py-3 font-semibold text-gray-600 hover:text-gray-900">Purchases</button>
                <button onclick="showTab('summary', this)" class="tab-btn px-6 py-3 font-semibold text-gray-600 hover:text-gray-900">Summary</button>
            </nav>
        </div>

        {{-- Appointments --}}
        <div id="appointments" class="p-6">
            @isset($schedules)
                @forelse($schedules as $schedule)
                    <div class="bg-gray-50 rounded-lg p-4 mb-4 border-l-4 border-blue-400">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <div class="font-semibold text-lg">
                                @if(isset($schedule->date))
                                    {{ date('M d, Y', strtotime($schedule->date)) }}
                                @else
                                    N/A
                                @endif
                                @if(isset($schedule->Time))
                                    <span class="text-gray-600 ml-1">@ {{ $schedule->Time }}</span>
                                @endif
                            </div>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                {{ ucfirst($schedule->status ?? 'pending') }}
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                            @if(isset($schedule->client_name))
                                <div>Client: {{ $schedule->client_name }}</div>
                            @endif
                            @if(isset($schedule->phone_number))
                                <div>Phone: {{ $schedule->phone_number }}</div>
                            @endif
                            @if(isset($schedule->services))
                                <div>Services: {{ $schedule->services }}</div>
                            @endif
                            @if(isset($schedule->admin_comment) && $schedule->admin_comment)
                                <div>Comment: {{ $schedule->admin_comment }}</div>
                            @endif
                            @if(isset($schedule->is_read))
                                <div>Read: {{ $schedule->is_read ? 'Yes' : 'No' }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-calendar-times text-3xl mb-3 block"></i>
                        <p class="text-lg font-medium">No appointments found</p>
                    </div>
                @endforelse
            @else
                <div class="text-center py-12 text-gray-500">
                    <p class="text-lg font-medium">No appointments data available</p>
                </div>
            @endisset
        </div>

        {{-- Purchases --}}
        <div id="purchases" class="p-6 hidden">
            @isset($transactions)
                @forelse($transactions as $txn)
                    @php
                        $status = strtolower((string) ($txn->payment_status ?? 'unknown'));
                        $statusClass = $status === 'paid'
                            ? 'bg-green-100 text-green-800'
                            : ($status === 'pending_payment'
                                ? 'bg-amber-100 text-amber-800'
                                : 'bg-red-100 text-red-800');
                        $items = $txn->items ?? collect();
                        $qty = $items->sum('quantity');
                    @endphp
                    <div class="bg-gray-50 rounded-lg p-4 mb-4 border-l-4 border-green-400">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <div class="font-semibold text-lg">
                                TX-{{ $txn->id }} • {{ optional($txn->created_at)->format('M d, Y h:i A') }}
                            </div>
                            <div class="text-xl font-bold text-green-600">PHP {{ number_format((float) ($txn->final_amount ?? 0), 2) }}</div>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusClass }}">
                                {{ strtoupper(str_replace('_', ' ', $status)) }}
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-gray-700 mb-2">
                            <div>Method: {{ strtoupper($txn->payment_method ?? '-') }}</div>
                            <div>Items: {{ $items->count() }} (Qty {{ (int) $qty }})</div>
                            <div>Reference: {{ $txn->reference_code ?: '-' }}</div>
                            <div>Customer: {{ $txn->customer_name ?: ($txn->user->name ?? 'Walk-in') }}</div>
                        </div>

                        @if($items->count())
                            <div class="mt-3 border-t border-gray-200 pt-3">
                                <div class="text-xs uppercase tracking-wide font-semibold text-gray-500 mb-2">Purchased Items</div>
                                <div class="space-y-1.5">
                                    @foreach($items as $item)
                                        <div class="flex items-center justify-between text-sm">
                                            <span>{{ $item->display_name ?? ('Item #' . $item->product_id) }}</span>
                                            <span class="text-gray-600">
                                                x{{ (int) $item->quantity }} • PHP {{ number_format((float) ($item->subtotal ?? 0), 2) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-shopping-cart text-3xl mb-3 block"></i>
                        <p class="text-lg font-medium">No purchases found</p>
                    </div>
                @endforelse
            @else
                <div class="text-center py-12 text-gray-500">
                    <p class="text-lg font-medium">No purchases data available</p>
                </div>
            @endisset
        </div>

        {{-- Summary --}}
        <div id="summary" class="p-6 hidden">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="border rounded-lg p-6 text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ count($schedules ?? []) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Appointments</div>
                </div>
                <div class="border rounded-lg p-6 text-center">
                    <div class="text-2xl font-bold text-green-600">{{ count($transactions ?? []) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Purchases</div>
                </div>
                <div class="border rounded-lg p-6 text-center">
                    <div class="text-2xl font-bold text-purple-600">PHP {{ number_format((float) ($paidTotalSpent ?? 0), 2) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Total Spent</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tab, button) {
    const panes = ['appointments', 'purchases', 'summary'];

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-blue-500', 'text-blue-600');
        btn.classList.add('border-transparent', 'text-gray-600');
    });

    panes.forEach(paneId => {
        const pane = document.getElementById(paneId);
        if (pane) pane.classList.add('hidden');
    });

    if (button) {
        button.classList.add('border-blue-500', 'text-blue-600');
        button.classList.remove('text-gray-600', 'border-transparent');
    }

    const activePane = document.getElementById(tab);
    if (activePane) activePane.classList.remove('hidden');
}

// Load first tab
document.addEventListener('DOMContentLoaded', () => {
    const firstTab = document.querySelector('.tab-btn');
    if (firstTab) firstTab.click();
});
</script>

<style>
.tab-btn {
    border-bottom: 2px solid transparent;
}
</style>
{{-- Restrict User Modal --}}
<div id="restrictModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
        <h3 class="text-xl font-bold mb-4 text-gray-900">Restrict User</h3>

        <form method="POST" action="{{ route('admin.users.restrict', $user->id) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold mb-1">Restriction Type</label>
                <select name="type" class="w-full border rounded-lg p-2" required>
                    <option value="temporary">Temporary</option>
                    <option value="permanent">Permanent</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Days (temporary only)</label>
                <input type="number" name="days" min="1"
                       class="w-full border rounded-lg p-2"
                       placeholder="e.g. 7">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Reason</label>
                <textarea name="reason" required
                          class="w-full border rounded-lg p-2"
                          placeholder="Reason for restriction..."></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button"
                        onclick="document.getElementById('restrictModal').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg font-semibold">
                    Cancel
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700">
                    Apply Restriction
                </button>
            </div>
        </form>
    </div>
</div>

@endsection


