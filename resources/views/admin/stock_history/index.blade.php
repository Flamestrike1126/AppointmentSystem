@extends('admin.layouts.app')
@section('page-title', 'Stock History')
@section('title', 'Stock History')

@section('content')
<div class="space-y-4">
  <div class="card rounded-2xl p-4 sm:p-5" style="border:1px solid var(--border); background:var(--card);">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-3">
      <div>
        <h1 class="text-2xl font-black">Stock Movement History</h1>
        <p class="text-sm mt-1" style="color:var(--muted);">Track stock-in and stock-out for frames and lenses.</p>
      </div>
      <a href="{{ route('admin.frames') }}"
         class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-semibold text-sm"
         style="background:#eef4ff; color:#1d4ed8; border:1px solid #dbeafe;">
        <i class="fas fa-glasses"></i> Manage Inventory
      </a>
    </div>
  </div>

  <div class="card rounded-2xl p-4 sm:p-5" style="border:1px solid var(--border); background:var(--card);">
    <form method="GET" action="{{ route('admin.stock.history') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-3">
      <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search item/reason/reference"
             class="xl:col-span-2 px-3 py-2.5 rounded-xl border text-sm"
             style="background:var(--soft); border-color:var(--border); color:var(--text);" />

      <select name="source" class="px-3 py-2.5 rounded-xl border text-sm"
              style="background:var(--soft); border-color:var(--border); color:var(--text);">
        <option value="all" {{ ($source ?? 'all') === 'all' ? 'selected' : '' }}>All Sources</option>
        <option value="frames" {{ ($source ?? '') === 'frames' ? 'selected' : '' }}>Frames</option>
        <option value="lenses" {{ ($source ?? '') === 'lenses' ? 'selected' : '' }}>Lenses</option>
        <option value="products" {{ ($source ?? '') === 'products' ? 'selected' : '' }}>Products</option>
      </select>

      <select name="movement" class="px-3 py-2.5 rounded-xl border text-sm"
              style="background:var(--soft); border-color:var(--border); color:var(--text);">
        <option value="all" {{ ($movement ?? 'all') === 'all' ? 'selected' : '' }}>All Movements</option>
        <option value="in" {{ ($movement ?? '') === 'in' ? 'selected' : '' }}>Stock In</option>
        <option value="out" {{ ($movement ?? '') === 'out' ? 'selected' : '' }}>Stock Out</option>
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
        <a href="{{ route('admin.stock.history') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold"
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
            <th class="px-4 py-3 text-left font-semibold">Item</th>
            <th class="px-4 py-3 text-left font-semibold">Movement</th>
            <th class="px-4 py-3 text-left font-semibold">Stock</th>
            <th class="px-4 py-3 text-left font-semibold">Reason</th>
            <th class="px-4 py-3 text-left font-semibold">Reference</th>
            <th class="px-4 py-3 text-left font-semibold">By</th>
          </tr>
        </thead>
        <tbody>
          @forelse($movements as $row)
            @php
              $isIn = ($row->movement_type ?? '') === 'in';
              $badgeStyle = $isIn
                ? 'background:#ecfdf5;color:#047857;'
                : 'background:#fef2f2;color:#b91c1c;';
              $before = $row->quantity_before;
              $after = $row->quantity_after;
            @endphp
            <tr style="border-top:1px solid var(--border);">
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ optional($row->created_at)->format('M d, Y') }}</div>
                <div class="text-xs" style="color:var(--muted);">{{ optional($row->created_at)->format('h:i A') }}</div>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ $row->item_name }}</div>
                <div class="text-xs uppercase" style="color:var(--muted);">{{ $row->source_table }}</div>
              </td>
              <td class="px-4 py-3 align-top">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold" style="{{ $badgeStyle }}">
                  {{ $isIn ? '+' : '-' }}{{ (int) $row->quantity }} {{ strtoupper((string) $row->movement_type) }}
                </span>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">
                  {{ is_null($before) ? '-' : (int) $before }}
                  <span style="color:var(--muted);">-></span>
                  {{ is_null($after) ? '-' : (int) $after }}
                </div>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ $row->reason ?: '-' }}</div>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ $row->reference_type ?: '-' }}</div>
                <div class="text-xs" style="color:var(--muted);">{{ $row->reference_id ?: '-' }}</div>
              </td>
              <td class="px-4 py-3 align-top">
                <div class="font-semibold">{{ $row->actor?->name ?? 'System' }}</div>
                <div class="text-xs" style="color:var(--muted);">{{ $row->actor?->email ?? '-' }}</div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-4 py-10 text-center">
                <div class="font-semibold">No stock movement records found</div>
                <p class="text-xs mt-1" style="color:var(--muted);">Stock changes from POS and inventory edits will appear here.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($movements, 'hasPages') && $movements->hasPages())
      <div class="px-4 py-3 border-t" style="border-color:var(--border);">
        {{ $movements->links() }}
      </div>
    @endif
  </div>
</div>
@endsection

