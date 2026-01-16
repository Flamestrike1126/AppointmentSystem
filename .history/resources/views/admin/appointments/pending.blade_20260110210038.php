    @extends('admin.layouts.app')

    @section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-6">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="bg-white shadow-2xl rounded-3xl p-8 mb-8 border border-slate-200">
                <h1 class="text-3xl font-bold text-slate-800 mb-2">
                    Pending Appointments
                </h1>
                <p class="text-slate-600 text-base">
                    Review new appointment requests
                </p>
            </div>

            <!-- Livewire Component -->
            <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">
                <livewire:admin.pending-appointments />
            </div>

        </div>
    </div>
    @endsection
