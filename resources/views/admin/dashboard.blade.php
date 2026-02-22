@extends('admin.layouts.app')
@section('page-title', 'Advanced Analytics')

@section('content')
@php
  $period = request()->get('period', 'today'); // fallback to today

  $periods = [
      'today'        => ['label' => 'Today',        'icon' => 'calendar-day'],
      'week'         => ['label' => 'This Week',    'icon' => 'calendar-week'],
      'month'        => ['label' => 'This Month',   'icon' => 'calendar'],
      'quarter'      => ['label' => 'This Quarter', 'icon' => 'calendar-alt'],
      'year'         => ['label' => '2026 YTD',     'icon' => 'chart-bar'],
      'last_month'   => ['label' => 'Last Month',   'icon' => 'calendar-times'],
      'last_quarter' => ['label' => 'Last Qtr',     'icon' => 'history'],
      'last_year'    => ['label' => '2025 Year',    'icon' => 'calendar-check'],
  ];

  // Only use valid keys
  if (!array_key_exists($period, $periods)) {
      $period = 'today';
  }

  $periodLabel = $periods[$period]['label'];
@endphp

<div class="space-y-6">

  {{-- FILTER BAR (mobile friendly) --}}
  <div class="card rounded-2xl p-4 sm:p-5">
    <div class="flex items-start sm:items-center justify-between gap-3 mb-3">
      <div>
        <div class="text-base font-semibold">Time range</div>
        <div class="text-xs mt-1" style="color: var(--muted);">Currently showing: <span class="font-semibold" style="color: var(--text);">{{ $periodLabel }}</span></div>
      </div>

      <div class="hidden sm:flex items-center gap-2 text-xs px-3 py-2 rounded-xl"
           style="border:1px solid var(--border); background: rgba(79,70,229,.08); color: var(--accent);">
        <i class="fas fa-filter"></i>
        Filters
      </div>
    </div>

    {{-- scroll pills --}}
    <div class="-mx-1 overflow-x-auto">
      <div class="flex gap-2 px-1 pb-1 min-w-max">
        @foreach($periods as $key => $info)
          <a href="?period={{ $key }}"
             class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-medium border transition whitespace-nowrap"
             style="
               border-color: var(--border);
               background: {{ $period == $key ? 'rgba(79,70,229,.10)' : 'transparent' }};
               color: {{ $period == $key ? 'var(--accent)' : 'var(--muted)' }};
             "
             onmouseover="this.style.background='var(--hover)'; this.style.color='var(--text)';"
             onmouseout="this.style.background='{{ $period == $key ? 'rgba(79,70,229,.10)' : 'transparent' }}'; this.style.color='{{ $period == $key ? 'var(--accent)' : 'var(--muted)' }}';"
          >
            <i class="fas fa-{{ $info['icon'] }} text-[12px]"></i>
            {{ $info['label'] }}
          </a>
        @endforeach
      </div>
    </div>
  </div>

  {{-- KPI CARDS --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    {{-- Revenue --}}
    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-start justify-between gap-3">
        <div>
          <div class="text-xs font-semibold uppercase tracking-wider" style="color: var(--muted);">Total Revenue</div>
          <div class="text-2xl sm:text-3xl font-extrabold mt-2">₱{{ number_format($currentRevenue ?? 0, 0) }}</div>
        </div>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center"
             style="background: rgba(16,185,129,.12); color:#10b981;">
          <i class="fas fa-coins"></i>
        </div>
      </div>
      <div class="mt-3 text-xs" style="color: var(--muted);">Revenue in selected range</div>
    </div>

    {{-- Transactions --}}
    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-start justify-between gap-3">
        <div>
          <div class="text-xs font-semibold uppercase tracking-wider" style="color: var(--muted);">Transactions</div>
          <div class="text-2xl sm:text-3xl font-extrabold mt-2">{{ number_format($totalTransactions ?? 0) }}</div>
        </div>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center"
             style="background: rgba(59,130,246,.12); color:#3b82f6;">
          <i class="fas fa-receipt"></i>
        </div>
      </div>
      <div class="mt-3 text-xs" style="color: var(--muted);">Completed sales records</div>
    </div>

    {{-- Growth --}}
    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-start justify-between gap-3">
        <div>
          <div class="text-xs font-semibold uppercase tracking-wider" style="color: var(--muted);">Growth vs Prior</div>
          <div class="text-2xl sm:text-3xl font-extrabold mt-2"
               style="color: {{ ($revenueGrowth ?? 0) >= 0 ? '#10b981' : '#ef4444' }};">
            {{ ($revenueGrowth ?? 0) >= 0 ? '+' : '' }}{{ number_format($revenueGrowth ?? 0, 1) }}%
          </div>
        </div>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center"
             style="background: rgba(168,85,247,.12); color:#a855f7;">
          <i class="fas fa-chart-line"></i>
        </div>
      </div>
      <div class="mt-3 text-xs" style="color: var(--muted);">Compared to previous period</div>
    </div>

    {{-- Completion --}}
    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-start justify-between gap-3">
        <div>
          <div class="text-xs font-semibold uppercase tracking-wider" style="color: var(--muted);">Completion Rate</div>
          <div class="text-2xl sm:text-3xl font-extrabold mt-2">
            {{ ($totalAppointments ?? 0) > 0 ? number_format((($completedAppts ?? 0) / ($totalAppointments ?? 1)) * 100, 0) : 0 }}%
          </div>
        </div>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center"
             style="background: rgba(245,158,11,.12); color:#f59e0b;">
          <i class="fas fa-check-circle"></i>
        </div>
      </div>
      <div class="mt-3 text-xs" style="color: var(--muted);">Completed appointments</div>
    </div>
  </div>

  {{-- LOW STOCK TRACKER --}}
  <div class="card rounded-2xl p-4 sm:p-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
      <div>
        <div class="text-base font-semibold">Low Stock Tracker</div>
        <div class="text-xs mt-1" style="color: var(--muted);">
          Threshold: {{ $lowStockThreshold ?? 10 }} pcs | Items flagged: {{ $lowStockCount ?? 0 }}
        </div>
      </div>
      <div class="flex items-center gap-2 text-xs">
        <span class="px-2.5 py-1 rounded-full font-semibold" style="background: rgba(239,68,68,.12); color:#ef4444;">
          Critical: {{ $criticalStockCount ?? 0 }}
        </span>
      </div>
    </div>

    @if(($lowStockCount ?? 0) > 0)
      <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
        @foreach(($lowStockItems ?? collect())->take(8) as $item)
          <a
            href="{{ ($item->item_type ?? '') === 'frame' ? route('admin.frames', ['stock_filter' => 'low']) : route('admin.lenses.index', ['stock_filter' => 'low']) }}"
            class="rounded-xl p-3 flex items-center justify-between transition"
            style="border:1px solid var(--border); background: var(--bg);"
          >
            <div class="min-w-0">
              <div class="text-sm font-semibold truncate">
                {{ $item->label ?? 'Item' }}
              </div>
              <div class="text-xs mt-1" style="color: var(--muted); text-transform: uppercase;">
                {{ $item->item_type ?? 'item' }}
              </div>
            </div>
            <span
              class="text-xs font-bold px-2.5 py-1 rounded-full"
              style="background: {{ ($item->quantity ?? 0) <= 0 ? 'rgba(239,68,68,.12)' : 'rgba(245,158,11,.16)' }}; color: {{ ($item->quantity ?? 0) <= 0 ? '#ef4444' : '#b45309' }};"
            >
              {{ (int) ($item->quantity ?? 0) }} pcs
            </span>
          </a>
        @endforeach
      </div>
    @else
      <div class="rounded-xl px-4 py-3 text-sm" style="border:1px solid var(--border); background: var(--bg); color: var(--muted);">
        No low-stock frames or lenses right now.
      </div>
    @endif
  </div>

  {{-- CHARTS --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-center justify-between mb-3">
        <div>
          <div class="text-base font-semibold">Revenue Split</div>
          <div class="text-xs mt-1" style="color: var(--muted);">Frames vs Lenses vs Services</div>
        </div>
        <i class="fas fa-chart-pie" style="color: var(--muted);"></i>
      </div>
      <div class="relative w-full" style="height: 320px;">
        <canvas id="revenuePie"></canvas>
      </div>
    </div>

    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-center justify-between mb-3">
        <div>
          <div class="text-base font-semibold">Revenue Trend</div>
          <div class="text-xs mt-1" style="color: var(--muted);">Last 12 months</div>
        </div>
        <i class="fas fa-chart-line" style="color: var(--muted);"></i>
      </div>
      <div class="relative w-full" style="height: 320px;">
        <canvas id="revenueTrend"></canvas>
      </div>
    </div>
  </div>

  {{-- TOP + FUNNEL --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    {{-- Top Frames --}}
    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-center justify-between mb-3">
        <div>
          <div class="text-base font-semibold">Top 5 Frames</div>
          <div class="text-xs mt-1" style="color: var(--muted);">Best selling brands</div>
        </div>
        <i class="fas fa-trophy" style="color: var(--muted);"></i>
      </div>

      {{-- mobile cards --}}
      <div class="space-y-2 lg:hidden">
        @forelse($topFrames as $index => $frame)
          <div class="rounded-xl p-3 flex items-center justify-between"
               style="border:1px solid var(--border); background: var(--bg);">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold"
                   style="background: rgba(79,70,229,.12); color: var(--accent);">
                {{ $index + 1 }}
              </div>
              <div>
                <div class="text-sm font-semibold">{{ $frame->brand }}</div>
                <div class="text-xs" style="color: var(--muted);">Units sold</div>
              </div>
            </div>
            <div class="text-lg font-extrabold">{{ $frame->units_sold }}</div>
          </div>
        @empty
          <div class="py-10 text-center text-sm" style="color: var(--muted);">No frame sales yet</div>
        @endforelse
      </div>

      {{-- desktop table --}}
      <div class="hidden lg:block">
        <div class="overflow-hidden rounded-xl" style="border:1px solid var(--border);">
          <table class="w-full text-sm">
            <thead>
              <tr style="background: rgba(99,102,241,.06); color: var(--muted);">
                <th class="text-left px-4 py-3 font-semibold w-16">#</th>
                <th class="text-left px-4 py-3 font-semibold">Brand</th>
                <th class="text-right px-4 py-3 font-semibold w-28">Units</th>
              </tr>
            </thead>
            <tbody>
              @forelse($topFrames as $index => $frame)
                <tr style="border-top:1px solid var(--border);">
                  <td class="px-4 py-3 font-semibold">{{ $index + 1 }}</td>
                  <td class="px-4 py-3">{{ $frame->brand }}</td>
                  <td class="px-4 py-3 text-right font-extrabold">{{ $frame->units_sold }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" class="px-4 py-10 text-center" style="color: var(--muted);">No frame sales yet</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- Funnel --}}
    <div class="card rounded-2xl p-4 sm:p-5">
      <div class="flex items-center justify-between mb-3">
        <div>
          <div class="text-base font-semibold">Appointment Funnel</div>
          <div class="text-xs mt-1" style="color: var(--muted);">Booked vs Completed</div>
        </div>
        <i class="fas fa-calendar-check" style="color: var(--muted);"></i>
      </div>

      <div class="relative w-full" style="height: 280px;">
        <canvas id="funnelChart"></canvas>
      </div>
    </div>
  </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
window.addEventListener('load', function() {
  const revenueFrames   = {{ $revenueFrames ?? 0 }};
  const revenueLenses   = {{ $revenueLenses ?? 0 }};
  const revenueServices = {{ $revenueServices ?? 0 }};
  const totalAppts      = {{ $totalAppointments ?? 0 }};
  const completedAppts  = {{ $completedAppts ?? 0 }};
  const monthlyTrends   = @json($monthlyTrends);

  // Common options
  Chart.defaults.font.family = 'Inter, system-ui, -apple-system, Segoe UI, Roboto, sans-serif';
  Chart.defaults.color = getComputedStyle(document.documentElement).getPropertyValue('--muted').trim() || '#6b7280';

  // REVENUE PIE
  new Chart(document.getElementById('revenuePie'), {
    type: 'doughnut',
    data: {
      labels: ['Frames', 'Lenses', 'Services'],
      datasets: [{
        data: [revenueFrames, revenueLenses, revenueServices],
        backgroundColor: ['#4f46e5', '#06b6d4', '#10b981'],
        borderWidth: 0
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '68%',
      plugins: { legend: { position: 'bottom' } }
    }
  });

  // 12-MONTH TREND
  new Chart(document.getElementById('revenueTrend'), {
    type: 'line',
    data: {
      labels: Object.keys(monthlyTrends || {}),
      datasets: [{
        label: 'Revenue (₱)',
        data: Object.values(monthlyTrends || {}),
        borderColor: '#10b981',
        backgroundColor: 'rgba(16,185,129,.12)',
        fill: true,
        tension: 0.35,
        pointRadius: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });

  // FUNNEL CHART
  new Chart(document.getElementById('funnelChart'), {
    type: 'bar',
    data: {
      labels: ['Booked', 'Completed'],
      datasets: [{
        data: [totalAppts, completedAppts],
        backgroundColor: ['#94a3b8', '#4f46e5'],
        borderWidth: 0,
        borderRadius: 10
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });
});
</script>
@endsection
