@section('content')

{{-- PAGE HEADER --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
            Upcoming Appointments
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Manage and track scheduled client visits
        </p>
    </div>
</div>

{{-- FILTERS --}}
<div class="flex flex-wrap gap-2 mb-6">
    @php
        $filters = [
            'today' => 'Today',
            'this_week' => 'This Week',
            'next_week' => 'Next Week',
            'this_month' => 'This Month',
            'next_month' => 'Next Month',
            'all' => 'All Upcoming'
        ];
    @endphp

    @foreach($filters as $key => $label)
        <a href="?range={{ $key }}"
           class="px-4 py-2 rounded-full text-xs font-semibold transition
           {{ request('range', 'all') === $key
                ? 'bg-indigo-600 text-white shadow'
                : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700'
           }}">
            {{ $label }}
        </a>
    @endforeach
</div>

{{-- TABLE CARD --}}
<div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-slate-800">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Client</th>
                    <th class="px-4 py-3 text-left text-xs font-bold uppercase">Contact</th>
                    <th class="px-4 py-3 text-left text-xs font-bold uppercase">Services</th>
                    <th class="px-4 py-3 text-left text-xs font-bold uppercase">Schedule</th>
                    <th class="px-4 py-3 text-left text-xs font-bold uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-bold uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($appointments as $app)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                    {{-- CLIENT --}}
                    <td class="px-4 py-4">
                        <div class="font-semibold text-slate-800 dark:text-white">
                            {{ $app->client_name ?? $app->user_name }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $app->email ?? $app->user_email }}
                        </div>
                    </td>

                    {{-- CONTACT --}}
                    <td class="px-4 py-4 text-sm">
                        {{ $app->phone_number ?? $app->user_phone }}
                    </td>

                    {{-- SERVICES --}}
                    <td class="px-4 py-4">
                        @php $services = json_decode($app->services, true) ?? []; @endphp
                        <div class="flex flex-wrap gap-1">
                            @forelse($services as $service)
                                <span class="px-2 py-1 text-[11px] rounded-full bg-indigo-100 text-indigo-700 font-medium">
                                    {{ $service }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">No services</span>
                            @endforelse
                        </div>
                    </td>

                    {{-- DATE --}}
                    <td class="px-4 py-4 text-sm">
                        <div class="font-medium">
                            {{ \Carbon\Carbon::parse($app->date)->format('M d, Y') }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ \Carbon\Carbon::parse($app->Time)->format('h:i A') }}
                        </div>
                    </td>

                    {{-- STATUS --}}
                    <td class="px-4 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                            @class([
                                'bg-green-100 text-green-700' => in_array($app->status, ['completed','done']),
                                'bg-yellow-100 text-yellow-700' => in_array($app->status, ['pending','did not attend']),
                                'bg-red-100 text-red-700' => in_array($app->status, ['cancelled','declined']),
                                'bg-blue-100 text-blue-700' => in_array($app->status, ['approved','confirmed']),
                            ])">
                            {{ ucfirst($app->status) }}
                        </span>

                        @if($app->admin_comment)
                            <div class="text-xs text-slate-500 mt-1">
                                {{ $app->admin_comment }}
                            </div>
                        @endif
                    </td>

                    {{-- ACTIONS --}}
                    <td class="px-4 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="sendReminder({{ $app->id }})"
                                class="w-9 h-9 flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white"
                                title="Send Reminder">
                                <i class="fas fa-bell text-sm"></i>
                            </button>

                            <button data-bs-toggle="modal" data-bs-target="#statusModal{{ $app->id }}"
                                class="w-9 h-9 flex items-center justify-center rounded-xl border border-indigo-500 text-indigo-600 hover:bg-indigo-600 hover:text-white"
                                title="Update Status">
                                <i class="fas fa-pen text-sm"></i>
                            </button>
                        </div>

                        {{-- KEEP YOUR MODAL AS IS --}}
                        @include('admin.appointments._status_modal', ['app' => $app])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-slate-500">
                        No upcoming appointments found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
