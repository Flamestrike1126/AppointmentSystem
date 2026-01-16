<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @stack('styles')

    <title>{{ $title ?? config('app.name', 'Clinic System') }}</title>

    <!-- Vite (Tailwind + JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap for Dashboard -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FullCalendar (needed on dashboard) -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans antialiased">

    <!-- NAVIGATION -->
    @include('layouts.navigation')

    <!-- PAGE WRAPPER -->
    <div class="min-h-screen">

        <!-- Component Slot (Dashboard uses this) -->
        @isset($slot)
            {{ $slot }}
        @endisset

        <!-- Blade Section (appointment.blade uses this) -->
        @yield('content')

    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
     @stack('scripts')
</body>
</html>
