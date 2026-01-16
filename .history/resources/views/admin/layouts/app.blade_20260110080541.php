<!DOCTYPE html>
<html lang="en" class="{{ isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark' : '' }}" data-theme="{{ isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OptiAdmin | Clinic Manager')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- ✅ Bootstrap CSS for Modals -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
        .dark body {
            background-color: #0f172a;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

        .nav-card { transition: all 0.2s ease-in-out; }
        .active-nav {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 dark:text-slate-200 transition-colors duration-300">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside id="main-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800">
            <div class="flex h-full flex-col">
                
                <div class="p-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-indigo-600 rounded-xl shadow-lg">
                            <i class="fas fa-eye text-white text-lg"></i>
                        </div>
                        <span class="font-bold text-xl tracking-tight dark:text-white">OptiAdmin</span>
                    </div>
                    <button id="theme-toggle-sidebar" class="lg:hidden p-2 text-slate-400"><i class="fas fa-moon"></i></button>
                </div>

                <nav class="flex-1 overflow-y-auto px-4 pb-6 custom-scrollbar">
                    <!-- Navigation links -->
                    @include('admin.layouts.partials.sidebar-links')
                </nav>

                <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="w-full flex items-center justify-center gap-2 py-3 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl font-bold transition-all">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 lg:pl-72">
            
            <!-- Header -->
            <header class="h-16 flex items-center justify-between px-8 bg-white/70 dark:bg-slate-900/70 backdrop-blur-md sticky top-0 z-40 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-4">
                    <button id="mobile-toggle" class="lg:hidden p-2 text-slate-500"><i class="fas fa-bars"></i></button>
                    <h1 class="text-lg font-bold text-slate-800 dark:text-white">@yield('page-title', 'Dashboard Overview')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <button id="theme-toggle-top" class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-500 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-sun dark:hidden"></i>
                        <i class="fas fa-moon hidden dark:block"></i>
                    </button>
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-200 dark:border-slate-700">
                        <div class="w-9 h-9 bg-indigo-100 text-indigo-700 flex items-center justify-center rounded-xl font-bold">AD</div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-6 lg:p-10">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- ✅ Bootstrap JS Bundle for Modal -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Theme toggles
        const themeToggles = [document.getElementById('theme-toggle-sidebar'), document.getElementById('theme-toggle-top')];
        const mobileBtn = document.getElementById('mobile-toggle');
        const sidebar = document.getElementById('main-sidebar');

        themeToggles.forEach(btn => {
            btn?.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
                document.cookie = `theme=${isDark ? 'dark' : 'light'}; path=/; max-age=31536000`;
            });
        });

        mobileBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    </script>
</body>
</html>
