<!DOCTYPE html>
<html lang="en" class="{{ isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark' : '' }}" data-theme="{{ isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OptiAdmin - Clinic Manager')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* Soft, approachable color palette */
        :root {
            --primary: 220 100% 50%;
            --bg-soft: 210 40% 98%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: hsl(var(--bg-soft));
        }

        /* Modern Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }

        .dark .glass-card {
            background: rgba(17, 24, 39, 0.7);
            border-color: rgba(255, 255, 255, 0.05);
        }

        /* Smooth sidebar hover */
        .nav-link {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover {
            transform: translateX(4px);
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 dark:text-slate-200 transition-colors duration-300">
    <div class="flex h-screen overflow-hidden">
        
        <aside id="main-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800">
            <div class="flex h-full flex-col">
                
                <div class="p-8">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-indigo-600 rounded-xl shadow-lg shadow-indigo-200 dark:shadow-none">
                            <i class="fas fa-eye text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-xl tracking-tight">OptiAdmin</h2>
                            <p class="text-[10px] uppercase tracking-widest text-indigo-500 font-bold">Clinic Assistant</p>
                        </div>
                    </div>
                </div>

                <nav class="flex-1 overflow-y-auto px-6 space-y-8">
                    
                    <div>
                        <p class="px-2 mb-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Main Menu</p>
                        <div class="space-y-1">
                            <a href="{{ url('/admin/dashboard') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl {{ request()->is('admin/dashboard') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400 font-bold' : 'hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-th-large"></i> Overview
                            </a>
                            <a href="{{ url('/admin/appointments') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-800">
                                <i class="fas fa-calendar-alt"></i> Appointments
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-2 mb-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Shop & Stock</p>
                        <div class="space-y-1">
                            <a href="{{ url('/admin/pos') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-500 text-white shadow-md shadow-emerald-200 dark:shadow-none hover:opacity-90">
                                <i class="fas fa-shopping-cart"></i> New Sale (POS)
                            </a>
                            <a href="{{ url('/admin/frames') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-800">
                                <i class="fas fa-glasses"></i> Eyewear Frames
                            </a>
                            <a href="{{ url('/admin/lenses') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-800">
                                <i class="fas fa-adjust"></i> Lens Catalog
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-2 mb-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">Communication</p>
                        <div class="space-y-1">
                            <a href="{{ url('/admin/messenger') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-800">
                                <i class="fab fa-facebook-messenger"></i> Patient Messages
                            </a>
                            <a href="{{ url('/admin/users') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-800">
                                <i class="fas fa-user-friends"></i> Customers & Staff
                            </a>
                        </div>
                    </div>
                </nav>

                <div class="p-6 mt-auto border-t border-slate-100 dark:border-slate-800">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="flex items-center gap-3 w-full px-4 py-3 text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-2xl transition-all">
                            <i class="fas fa-power-off"></i> <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 lg:pl-72">
            
            <header class="h-20 flex items-center justify-between px-8 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button id="mobile-toggle" class="lg:hidden p-2 text-slate-600"><i class="fas fa-bars"></i></button>
                    <h1 class="text-xl font-bold">@yield('page-title', 'Welcome back!')</h1>
                </div>

                <div class="flex items-center gap-6">
                    <div class="hidden md:flex items-center bg-slate-100 dark:bg-slate-800 px-4 py-2 rounded-full border border-transparent focus-within:border-indigo-300 transition-all">
                        <i class="fas fa-search text-slate-400 text-sm"></i>
                        <input type="text" placeholder="Search patients..." class="bg-transparent border-none focus:ring-0 text-sm w-48 ml-2">
                    </div>

                    <button id="theme-btn" class="w-10 h-10 rounded-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                        <i class="fas fa-sun dark:hidden"></i>
                        <i class="fas fa-moon hidden dark:block"></i>
                    </button>

                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200 dark:border-slate-800">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold leading-none">Admin User</p>
                            <p class="text-[10px] text-slate-500 mt-1">Receptionist</p>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=Admin+User&background=6366f1&color=fff" class="w-10 h-10 rounded-xl shadow-md" alt="Avatar">
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8 bg-slate-50 dark:bg-slate-950">
                <div class="max-w-6xl mx-auto">
                    <div class="mb-8 p-6 rounded-3xl bg-gradient-to-r from-indigo-600 to-violet-700 text-white shadow-xl shadow-indigo-200 dark:shadow-none relative overflow-hidden">
                        <div class="relative z-10">
                            <h2 class="text-2xl font-bold mb-1">How can we help today?</h2>
                            <p class="text-indigo-100 opacity-90">Manage your appointments and sales with just a few clicks.</p>
                        </div>
                        <i class="fas fa-briefcase-medical absolute -bottom-4 -right-4 text-9xl text-white opacity-10"></i>
                    </div>

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Soft Toggle Logic
        const themeBtn = document.getElementById('theme-btn');
        const mobileBtn = document.getElementById('mobile-toggle');
        const sidebar = document.getElementById('main-sidebar');

        themeBtn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            document.cookie = `theme=${isDark ? 'dark' : 'light'}; path=/; max-age=31536000`;
        });

        mobileBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    </script>
</body>
</html>