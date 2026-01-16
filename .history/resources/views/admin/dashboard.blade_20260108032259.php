@extends('admin.layouts.app')
@section('page-title', 'Advanced Analytics')

@section('content')
<!-- 🕐 FULL TIME FILTERS -->
<div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white p-6 rounded-3xl mb-8 shadow-2xl">
    <div class="flex flex-wrap gap-2 justify-center lg:justify-start">
        @php $periods = [
            'today' => ['label' => 'Today', 'icon' => 'calendar-day'],
            'week' => ['label' => 'This Week', 'icon' => 'calendar-week'],
            'month' => ['label' => 'This Month', 'icon' => 'calendar'],
            'quarter' => ['label' => 'This Quarter', 'icon' => 'calendar-alt'],
            'year' => ['label' => '2026 YTD', 'icon' => 'chart-bar'],
            'last_month' => ['label' => 'Last Month', 'icon' => 'calendar-times'],
            'last_quarter' => ['label' => 'Last Qtr', 'icon' => 'history'],
            'last_year' => ['label' => '2025 Full Year', 'icon' => 'calendar-check']
        ]; @endphp
        
        @foreach($periods as $key => $info)
        <a href="?period={{ $key }}" 
           class="flex items-center px-6 py-3 {{ $period == $key ? 'bg-white/20 backdrop-blur-xl shadow-2xl' : 'hover:bg-white/10' }} rounded-2xl transition-all duration-300 border-2 border-white/20 hover:border-white/40">
            <i class="fas fa-{{ $info['icon'] }} mr-3"></i>
            {{ $info['label'] }}
        </a>
        @endforeach
    </div>
    <div class="text-center mt-4 text-lg opacity-90">
        {{ $period == 'today' ? 'Today' : ucwords(str_replace('_', ' ', $period)) }}
        @if($period == 'last_year') (2025) @elseif($period == 'year') (2026 YTD) @endif
    </div>
</div>

<div class="space-y-8">
    {{-- 🤑 EXECUTIVE REVENUE CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="group bg-gradient-to-br from-emerald-500/90 to-green-600 text-white rounded-3xl p-8 shadow-2xl hover:scale-105 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg opacity-90">TOTAL REVENUE</p>
                    <p class="text-4xl font-black">₱{{ number_format($currentRevenue ?? 0, 0) }}</p>
                </div>
                <i class="fas fa-coins text-5xl opacity-75"></i>
            </div>
        </div>

        <div class="group bg-gradient-to-br from-blue-500/90 to-cyan-600 text-white rounded-3xl p-8 shadow-2xl hover:scale-105 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg opacity-90">TRANSACTIONS</p>
                    <p class="text-4xl font-black">{{ number_format($totalTransactions ?? 0) }}</p>
                </div>
                <i class="fas fa-receipt text-5xl opacity-75"></i>
            </div>
        </div>

        <div class="group bg-gradient-to-br from-purple-500/90 to-pink-600 text-white rounded-3xl p-8 shadow-2xl hover:scale-105 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg opacity-90">GROWTH vs PRIOR</p>
                    <span class="text-4xl font-black {{ $revenueGrowth >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                        {{ $revenueGrowth >= 0 ? '+' : '' }}{{ number_format($revenueGrowth, 1) }}%
                    </span>
                </div>
                <i class="fas fa-chart-line text-5xl opacity-75"></i>
            </div>
        </div>

        <div class="group bg-gradient-to-br from-orange-500/90 to-red-600 text-white rounded-3xl p-8 shadow-2xl hover:scale-105 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg opacity-90">COMPLETION RATE</p>
                    <p class="text-4xl font-black text-emerald-300">
                        {{ ($totalAppointments > 0) ? number_format(($completedAppts / $totalAppointments) * 100, 0) : 0 }}%
                    </p>
                </div>
                <i class="fas fa-check-circle text-5xl opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- 💰 REVENUE BY PRODUCT --}}
        <div class="bg-white/80 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-white/50">
            <h2 class="text-3xl font-black mb-8 flex items-center text-slate-900 dark:text-white">
                <i class="fas fa-chart-pie mr-3 text-purple-500"></i> Revenue Split
            </h2>
            <div style="height:400px">
                <canvas id="revenuePie"></canvas>
            </div>
        </div>

        {{-- 📈 12-MONTH TREND --}}
        <div class="bg-white/80 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-white/50">
            <h2 class="text-3xl font-black mb-8 flex items-center text-slate-900 dark:text-white">
                <i class="fas fa-chart-line mr-3 text-emerald-500"></i> Revenue Trend
            </h2>
            <div style="height:400px">
                <canvas id="revenueTrend"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- 🏆 TOP FRAMES --}}
        <div class="bg-gradient-to-br from-purple-500 to-pink-600 text-white rounded-3xl p-8 shadow-2xl">
            <h2 class="text-3xl font-black mb-8 flex items-center">
                <i class="fas fa-trophy mr-3 text-yellow-300"></i> Top 5 Frames
            </h2>
            <div class="space-y-4">
                @forelse($topFrames as $index => $frame)
                <div class="flex items-center justify-between p-6 bg-white/20 backdrop-blur-xl rounded-2xl">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white/30 rounded-2xl flex items-center justify-center text-2xl font-black mr-4">
                            {{ $index + 1 }}
                        </div>
                        <span class="text-xl font-bold">{{ $frame->brand }}</span>
                    </div>
                    <span class="text-3xl font-black text-yellow-300">{{ $frame->units_sold }}</span>
                </div>
                @empty
                <div class="text-center py-12 text-white/80">
                    <i class="fas fa-chart-bar text-6xl mb-4 opacity-50"></i>
                    <p class="text-xl">No frame sales yet</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- 📊 APPOINTMENT FUNNEL --}}
        <div class="bg-white/80 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-white/50">
            <h2 class="text-3xl font-black mb-8 flex items-center text-slate-900 dark:text-white">
                <i class="fas fa-calendar-check mr-3 text-blue-500"></i> Appointment Funnel
            </h2>
            <div style="height:350px">
                <canvas id="funnelChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
window.addEventListener('load', function() {
    const revenueFrames = {{ $revenueFrames ?? 0 }};
    const revenueLenses = {{ $revenueLenses ?? 0 }};
    const revenueServices = {{ $revenueServices ?? 0 }};
    const totalAppts = {{ $totalAppointments ?? 0 }};
    const completedAppts = {{ $completedAppts ?? 0 }};
    const monthlyTrends = @json($monthlyTrends);

    // REVENUE PIE
    new Chart(document.getElementById('revenuePie'), {
        type: 'doughnut',
        data: {
            labels: ['Frames', 'Lenses', 'Services'],
            datasets: [{
                data: [revenueFrames, revenueLenses, revenueServices],
                backgroundColor: ['#a855f7', '#0ea5e9', '#10b981'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 12-MONTH TREND
    new Chart(document.getElementById('revenueTrend'), {
        type: 'line',
        data: {
            labels: Object.keys(monthlyTrends),
            datasets: [{
                label: 'Revenue ₱',
                data: Object.values(monthlyTrends),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#fff',
                pointRadius: 6
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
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
                backgroundColor: ['#e5e7eb', '#10b981']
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
