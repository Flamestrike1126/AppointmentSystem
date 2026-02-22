@extends('admin.layouts.app')
@section('page-title', 'Transactions')
@section('title', 'Transactions')

@section('content')
<div class="space-y-4">
  <div class="card rounded-2xl p-4 sm:p-5" style="border:1px solid var(--border); background:var(--card);">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-3">
      <div>
        <h1 class="text-2xl font-black">Sales Transactions</h1>
        <p class="text-sm mt-1" style="color:var(--muted);">Track all payment records, status, and receipts.</p>
      </div>
      <a href="{{ route('admin.pos') }}"
         class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold text-sm"
         style="background:#eef4ff; color:#1d4ed8; border:1px solid #dbeafe;">
        <i class="fas fa-cash-register"></i> Open POS
      </a>
    </div>
  </div>

  <div class="card rounded-2xl p-4 sm:p-5" style="border:1px solid var(--border); background:var(--card);">
    <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-3">
      <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search tx/ref/customer"
             class="xl:col-span-2 px-3 py-2.5 rounded-xl border text-sm"
             style="background:var(--soft); border-color:var(--border); color:var(--text);" />

      <select name="method" class="px-3 py-2.5 rounded-xl border text-sm"
              style="background:var(--soft); border-color:var(--border); color:var(--text);">
        <option value="all" {{ ($method ?? 'all') === 'all' ? 'selected' : '' }}>All Methods</option>
        <option value="cash" {{ ($method ?? '') === 'cash' ? 'selected' : '' }}>Cash</option>
        <option value="qrph" {{ ($method ?? '') === 'qrph' ? 'selected' : '' }}>QRPH</option>
        <option value="free" {{ ($method ?? '') === 'free' ? 'selected' : '' }}>Free</option>
      </select>

      <select name="status" class="px-3 py-2.5 rounded-xl border text-sm"
              style="background:var(--soft); border-color:var(--border); color:var(--text);">
        <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>All Status</option>
        <option value="paid" {{ ($status ?? '') === 'paid' ? 'selected' : '' }}>Paid</option>
        <option value="pending_payment" {{ ($status ?? '') === 'pending_payment' ? 'selected' : '' }}>Pending Payment</option>
        <option value="failed" {{ ($status ?? '') === 'failed' ? 'selected' : '' }}>Failed</option>
      </select>

      <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}"
             class="px-3 py-2.5 rounded-xl border text-sm"
             style="background:var(--soft); border-color:var(--border); color:var(--text);" />

      <input type="date" name="date_to" value="{{ $dateTo ?? '' }}"
             class="px-3 py-2.5 rounded-xl border text-sm"
             style="background:var(--soft); border-color:var(--border); color:var(--text);" />

      <div class="xl:col-span-6 flex items-center gap-2">
        <button type="submit" class="px-4 py-2.5 rounded-xl text-white text-sm font-bold"
                style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">
          <i class="fas fa-filter mr-1"></i> Apply Filters
        </button>
        <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold"
           style="background:var(--soft); color:var(--text); border:1px solid var(--border);">
          Reset
        </a>
      </div>
    </form>
  </div>

  <div class="card rounded-2xl overflow-hidden" style="border:1px solid var(--border); background:var(--card);">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr style="background:rgba(99,102,241,.06); color:var(--muted);">
            <th class="px-4 py-3 text-left font-semibold">Date</th>
            <th class="px-4 py-3 text-left font-semibold">TX / Ref</th>
            <th class="px-4 py-3 text-left font-semibold">Customer</th>
            <th class="px-4 py-3 text-left font-semibold">Method</th>
            <th class="px-4 py-3 text-left font-semibold">Status</th>
            <th class="px-4 py-3 text-left font-semibold">Items</th>
            <th class="px-4 py-3 text-right font-semibold">Final</th>
            <th class="px-4 py-3 text-left font-semibold">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $tx)
            @php
              $isPaid = ($tx->payment_status ?? '') === 'paid';
              $isPending = ($tx->payment_status ?? '') === 'pending_payment';
              $statusClass = $isPaid
                ? 'background:#ecfdf5;color:#047857;'
                : ($isPending ? 'background:#fff7ed;color:#b45309;' : 'background:#fef2f2;color:#b91c1c;');
              $customerName = $tx->customer_name ?: ($tx->user?->name ?? 'Walk-in');
              $customerMeta = $tx->customer_email ?: ($tx->user?->email ?? ($tx->customer_phone ?? '-'));
            @endphp
            <tr style="border-top:1px solid var(--border);">
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ optional($tx->created_at)->format('M d, Y') }}</div>
                <div class="text-xs" style="color:var(--muted);">{{ optional($tx->created_at)->format('h:i A') }}</div>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">TX-{{ $tx->id }}</div>
                <div class="text-xs break-all" style="color:var(--muted);">{{ $tx->reference_code ?: '-' }}</div>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ $customerName }}</div>
                <div class="text-xs break-all" style="color:var(--muted);">{{ $customerMeta }}</div>
              </td>
              <td class="px-4 py-3 align-top uppercase font-semibold">{{ $tx->payment_method ?: '-' }}</td>
              <td class="px-4 py-3 align-top">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold" style="{{ $statusClass }}">
                  {{ str_replace('_', ' ', (string) ($tx->payment_status ?: 'unknown')) }}
                </span>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ (int) ($tx->items_count ?? 0) }} item(s)</div>
                <div class="text-xs" style="color:var(--muted);">Qty: {{ (int) $tx->items->sum('quantity') }}</div>
              </td>
              <td class="px-4 py-3 align-top text-right font-extrabold">
                PHP {{ number_format((float) ($tx->final_amount ?? 0), 2) }}
              </td>
              <td class="px-4 py-3 align-top">
                <a href="{{ route('admin.pos.receipt.txt', ['tx' => $tx->id]) }}"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold"
                   style="background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;"
                   target="_blank">
                  <i class="fas fa-file-lines"></i> Receipt
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-4 py-10 text-center">
                <div class="font-semibold">No transactions found</div>
                <p class="text-xs mt-1" style="color:var(--muted);">Try changing your filters or create a sale in POS.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($transactions, 'hasPages') && $transactions->hasPages())
      <div class="px-4 py-3 border-t" style="border-color:var(--border);">
        {{ $transactions->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
