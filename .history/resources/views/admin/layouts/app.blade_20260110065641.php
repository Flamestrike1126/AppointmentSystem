<!DOCTYPE html>
<html lang="en" class="{{ isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark' : '' }}" data-theme="{{ isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: 225 100% 50%;
            --primary-dark: 225 80% 40%;
            --secondary: 200 20% 25%;
            --accent: 280 80% 60%;
            --bg-primary: 0 0% 98%;
            --bg-secondary: 0 0% 95%;
            --text-primary: 220 20% 15%;
            --text-secondary: 220 20% 30%;
            --border: 220 20% 85%;
        }

        [data-theme="dark"] {
            --primary: 225 80% 70%;
            --primary-dark: 225 80% 60%;
            --secondary: 0 0% 70%;
            --accent: 280 80% 80%;
            --bg-primary: 220 20% 8%;
            --bg-secondary: 220 20% 12%;
            --text-primary: 0 0% 95%;
            --text-secondary: 0 0% 75%;
            --border: 220 20% 25%;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, hsl(var(--bg-primary)) 0%, hsl(240 10% 97%) 100%);
            min-height: 100vh;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .dark .glass-effect {
            background: rgba(31, 41, 55, 0.85);
            border-color: rgba(75, 85, 99, 0.3);
        }

        @keyframes tilt {
            0%, 100% { transform: perspective(600px) rotateX(0deg) rotateY(0deg); }
            50% { transform: perspective(600px) rotateX(2deg) rotateY(2deg); }
        }

        .animate-tilt {
            animation: tilt 6s infinite ease-in-out;
        }
    </style>
</head>

<body class="min-h-screen transition-colors duration-300">
    <div class="flex h-screen">
        <!-- Fixed Sidebar -->
        <div class="fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl glass-effect">
            <div class="flex h-full flex-col overflow-hidden">
                <!-- Logo & Theme Toggle -->
                <div class="flex h-16 shrink-0 items-center px-6 border-b border-slate-200/50">
                    <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-3 text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        <i class="fas fa-eye text-lg"></i>
                        <span>OptiAdmin</span>
                    </a>
                    
                    <button id="theme-toggle" class="ml-auto p-2 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                        <i class="fas fa-sun block dark:hidden"></i>
                        <i class="fas fa-moon hidden dark:block"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex flex-1 flex-col overflow-y-auto px-4 py-6 space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ url('/admin/dashboard') }}" 
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->is('admin/dashboard') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        Dashboard
                    </a>

                    <!-- Appointments Group -->
                    <div class="space-y-1">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 px-3 py-1">Appointments</div>
                        <a href="{{ url('/admin/appointments') }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/appointments') && !request()->is('admin/appointments/pending') && !request()->is('admin/appointments/history') ? 'bg-indigo-500/10 text-indigo-700 font-medium' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-calendar-check w-5"></i>
                            All
                        </a>
                        <a href="{{ url('/admin/appointments/pending') }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/appointments/pending') ? 'bg-gradient-to-r from-orange-500 to-red-500 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-clock w-5"></i>
                            Pending
                        </a>
                        <a href="{{ url('/admin/appointments/history') }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/appointments/history') ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-history w-5"></i>
                            History
                        </a>
                    </div>

                    <!-- POS & Inventory -->
                    <div class="space-y-1">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 px-3 py-1">POS & Inventory</div>
                        <a href="{{ url('/admin/pos') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/pos') ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-cash-register w-5"></i>
                            POS
                        </a>
                        <a href="{{ url('/admin/frames') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/frames') ? 'bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-glasses w-5"></i>
                            Frames
                        </a>
                        <a href="{{ url('/admin/lenses') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/lenses') ? 'bg-gradient-to-r from-blue-500 to-cyan-500 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-search-plus w-5"></i>
                            Lenses
                        </a>
                    </div>

                    <!-- Management -->
                    <div class="space-y-1">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 px-3 py-1">Management</div>
                        <a href="{{ url('/admin/users') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/users') ? 'bg-gradient-to-r from-slate-500 to-gray-600 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-users w-5"></i>
                            Users
                        </a>
                        <a href="{{ url('/admin/items') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/items') ? 'bg-gradient-to-r from-yellow-500 to-orange-500 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-box w-5"></i>
                            Items
                        </a>
                        <a href="{{ url('/admin/services') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/services') ? 'bg-gradient-to-r from-violet-500 to-indigo-500 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-cogs w-5"></i>
                            Services
                        </a>
                    </div>

                    <!-- Communication -->
                    <div class="mt-auto space-y-2">
                        <a href="{{ url('/admin/messenger') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/messenger') ? 'bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fab fa-facebook-messenger w-5"></i>
                            Messenger
                        </a>
                        <a href="{{ url('/admin/clinic-updates') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ request()->is('admin/clinic-updates*') ? 'bg-gradient-to-r from-sky-500 to-blue-500 text-white shadow-lg' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/50' }} transition-all">
                            <i class="fas fa-bullhorn w-5"></i>
                            Clinic Updates
                        </a>
                    </div>

                    <!-- Logout -->
                    <div class="p-4 border-t border-slate-200/50">
                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-rose-500 to-red-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Mobile Menu Toggle -->
        <button id="mobile-menu-toggle" class="fixed top-6 left-6 z-40 lg:hidden p-3 rounded-2xl bg-white/90 backdrop-blur-sm shadow-xl border hover:shadow-2xl hover:-translate-y-0.5 transition-all">
            <i class="fas fa-bars text-slate-700 text-xl"></i>
        </button>

        <!-- Main Content - FIXED SPACING -->
        <div class="flex flex-1 flex-col ml-0 lg:ml-64 w-full bg-gradient-to-br from-slate-50/90 to-white/90 dark:from-slate-900/90 dark:to-slate-800/90 min-h-screen transition-all duration-300">
            <!-- Top Bar -->
            <header class="sticky top-0 z-40 glass-effect shadow-sm border-b border-slate-200/50 dark:border-slate-700/50">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 dark:from-white dark:to-slate-200 bg-clip-text text-transparent">@yield('page-title', 'Dashboard')</h1>
                        </div>
                        <div class="flex items-center gap-3">
                            <button class="p-2.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                                <i class="fas fa-bell text-lg"></i>
                            </button>
                            <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white font-semibold shadow-lg">
                                AD
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto">
                <div class="max-w-7xl mx-auto px-6 py-8 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-toggle').addEventListener('click', () => {
            const sidebar = document.querySelector('[data-sidebar]');
            sidebar.classList.toggle('-translate-x-full');
            sidebar.classList.toggle('translate-x-0');
        });

        // Theme Toggle
        document.getElementById('theme-toggle').addEventListener('click', () => {
            const html = document.documentElement;
            const isDark = html.dataset.theme === 'dark';
            html.dataset.theme = isDark ? 'light' : 'dark';
            document.cookie = `theme=${html.dataset.theme}; path=/; max-age=31536000`;
            html.classList.toggle('dark');
        });

        // Load saved theme
        const savedTheme = document.cookie.split('; ').find(row => row.startsWith('theme='));
        if (savedTheme === 'dark=true' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.dataset.theme = 'dark';
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>
