@extends('admin.layouts.app')

@section('title', 'Upcoming Appointments')

@section('content')
<style>
/* YOUR ORIGINAL STYLES HERE - SAME AS BEFORE */
.filters-wrapper { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
/* ... rest of your styles ... */

.icon-btn {
    width: 32px !important; height: 32px !important; padding: 0 !important;
    border-radius: 6px !important; display: flex !important; align-items: center !important;
    justify-content: center !important; font-size: 16px !important; border: none !important;
}
.icon-btn-primary { background: #0d6efd !important; color: white !important; }
.icon-btn-outline { background: transparent !important; border: 1px solid #0d6efd !important; color: #0d6efd !important; }
.icon-btn-outline:hover { background: #0d6efd !important; color: white !important; }
</style>

<div class="max-w-7xl mx-auto p-6">
    <!-- YOUR TABLE -->
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold mb-6">Upcoming Appointments</h1>
            <!-- YOUR FILTERS -->
            <div class="filters-wrapper">
                <a href="?range=today" class="filter-btn {{ request('range') == 'today' ? 'filter-active' : '' }}">Today</a>
                <!-- ... other filters ... -->
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border overflow-hidden">
            <table class="w-full">
                <!-- YOUR TABLE HEADERS -->
                <tbody>
                    @forelse($appointments as $app)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50">
                        <!-- YOUR TABLE CELLS -->
                        <td class="p-4">
                            <!-- JUST 2 BUTTONS -->
                            <div class="flex gap-1">
                                <button class="icon-btn icon-btn-primary" onclick="sendReminder({{ $app->id }})" title="Remind">
                                    🔔
                                </button>
                                <button class="icon-btn icon-btn-outline" onclick="openStatusModal({{ $app->id }})" title="Update Status">
                                    ✏️
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <!-- EMPTY STATE -->
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
