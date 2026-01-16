<!DOCTYPE html>
<html lang="en" class="light-theme">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Clinic Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Noto+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: 30 100% 55%;     /* Bright orange-red */
            --primary-light: 30 100% 65%;
            --secondary: 0 0% 20%;      /* Dark gray */
            --accent: 120 70% 55%;      /* Bright green */
            --bg-primary: 0 0% 100%;    /* Pure white */
            --bg-secondary: 50 5% 95%;  /* Very light gray */
            --text-primary: 0 0% 15%;   /* Dark gray */
            --text-large: 0 0% 10%;     /* Very dark for headings */
            --border: 0 0% 85%;         /* Light gray border */
            --success: 120 70% 45%;
            --warning: 45 90% 55%;
            --danger: 0 80% 55%;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            font-size: 18px;  /* Larger base font */
            line-height: 1.6;
            background: linear-gradient(135deg, #f8f9ff 0%, #fffdf7 100%);
            color: hsl(var(--text-primary));
            min-height: 100vh;
        }

        /* LARGE, BOLD HEADINGS */
        h1 { font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem; }
        h2 { font-size: 2rem; font-weight: 700; margin-bottom: 1.2rem; }
        h3 { font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; }

        /* VERY LARGE TOUCH BUTTONS */
        .nav-btn, .big-button {
            min-height: 70px;
            padding: 1.25rem 1.5rem;
            font-size: 1.25rem;
            font-weight: 600;
            border-radius: 20px;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            touch-action: manipulation;
        }

        .nav-btn {
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(255,107,107,0.4);
        }

        .nav-active {
            background: linear-gradient(135deg, hsl(var(--primary)), hsl(var(--primary-light)));
            color: white !important;
            box-shadow: 0 8px 25px rgba(255,107,107,0.4);
            border-color: hsl(var(--primary-light));
        }

        /* Sidebar - Full height, wide buttons */
        .sidebar {
            width: 320px;
            background: rgba(255,255,255,0.98);
            border-right: 4px solid hsl(var(--primary-light));
            box-shadow: 8px 0 30px rgba(0,0,0,0.08);
        }

        .logo-section {
            background: linear-gradient(135deg, hsl(var(--primary)), hsl(var(--primary-light)));
            color: white;
            padding: 2rem;
            border-bottom: 4px solid rgba(255,255,255,0.3);
        }

        .logo {
            font-size: 2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Group Headers */
        .group-header {
            font-size: 0.875rem;
            font-weight: 700;
            color: hsl(var(--primary));
            padding: 1rem 1.5rem 0.75rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Content Area */
        .main-content {
            margin-left: 0;
            padding-left: 24px;
            padding-right: 24px;
        }

        .top-bar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-bottom: 3px solid hsl(var(--primary-light));
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 2rem 0;
        }

        .page-title {
            font-size: 2.75rem;
            font-weight: 700;
            background: linear-gradient(135deg, hsl(var(--primary)), hsl(var(--accent)));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Logout Button - Very Prominent */
        .logout-btn {
            background: linear-gradient(135deg, #ff4444, #cc0000) !important;
            box-shadow: 0 8px 25px rgba(255,68,68,0.4);
            border: 3px solid #ff6666;
            font-size: 1.2rem;
            font-weight: 700;
            min-height: 75px;
        }

        .logout-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 40px rgba(255,68,68,0.5);
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .sidebar { 
                transform: translateX(-100%);
                position: fixed;
                height: 100vh;
                z-index: 1000;
            }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0 !important; padding: 1rem; }
            body.menu-open { overflow: hidden; }
        }

        /* High Contrast Focus */
        *:focus {
            outline: 4px solid hsl(var(--primary));
            outline-offset: 3px;
        }

        /* Loading Animation */
        @keyframes bounce-gentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .animate-bounce-gentle {
            animation: bounce-gentle 2s infinite;
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Mobile Menu Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-999 lg:hidden hidden"></div>

    <div class="flex h-screen">
        <!-- Sidebar - Fixed for Desktop, Slide for Mobile -->
        <div id="sidebar" class="sidebar fixed inset-y-0 left-0 z-50 transform transition-transform duration-500 ease-in-out lg:static lg:translate-x-0">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo">
                    <i class="fas fa-eye text-3xl"></i>
                    <span>Clinic Admin</span>
                </div>
                <p class="mt-2 opacity-90 text-lg">Easy Management</p>
            </div>

            <!-- Navigation -->
            <div class="p-6 space-y-4 overflow-y-auto h-full">
                <!-- Dashboard -->
                <a href="{{ url('/admin/dashboard') }}" 
                   class="nav-btn text-gray-800 hover:text-gray-900 {{ request()->is('admin/dashboard') ? 'nav-active' : '' }}">
                    <i class="fas fa-tachometer-alt text-2xl"></i>
                    Dashboard Home
                </a>

                <!-- Appointments Group -->
                <div>
                    <div class="group-header">📅 Appointments</div>
                    <a href="{{ url('/admin/appointments') }}" class="nav-btn {{ request()->is('admin/appointments') && !request()->is('admin/appointments/pending') && !request()->is('admin/appointments/history') ? 'nav-active' : '' }}">
                        <i class="fas fa-calendar-check text-2xl text-green-600"></i>
                        All Appointments
                    </a>
                    <a href="{{ url('/admin/appointments/pending') }}" class="nav-btn {{ request()->is('admin/appointments/pending') ? 'nav-active' : '' }}">
                        <i class="fas fa-clock text-2xl text-orange-600"></i>
                        Waiting Patients
                    </a>
                    <a href="{{ url('/admin/appointments/history') }}" class="nav-btn {{ request()->is('admin/appointments/history') ? 'nav-active' : '' }}">
                        <i class="fas fa-history text-2xl text-blue-600"></i>
                        Past Visits
                    </a>
                </div>

                <!-- POS & Inventory Group -->
                <div>
                    <div class="group-header">💰 Sales & Stock</div>
                    <a href="{{ url('/admin/pos') }}" class="nav-btn {{ request()->is('admin/pos') ? 'nav-active' : '' }}">
                        <i class="fas fa-cash-register text-2xl text-emerald-600"></i>
                        Cash Register
                    </a>
                    <a href="{{ url('/admin/frames') }}" class="nav-btn {{ request()->is('admin/frames') ? 'nav-active' : '' }}">
                        <i class="fas fa-glasses text-2xl text-purple-600"></i>
                        Eyeglass Frames
                    </a>
                    <a href="{{ url('/admin/lenses') }}" class="nav-btn {{ request()->is('admin/lenses') ? 'nav-active' : '' }}">
                        <i class="fas fa-search-plus text-2xl text-cyan-600"></i>
                        Contact Lenses
                    </a>
                </div>

                <!-- Management Group -->
                <div>
                    <div class="group-header">👥 Staff & Items</div>
                    <a href="{{ url('/admin/users') }}" class="nav-btn {{ request()->is('admin/users') ? 'nav-active' : '' }}">
                        <i class="fas fa-users text-2xl text-indigo-600"></i>
                        Staff Members
                    </a>
                    <a href="{{ url('/admin/items') }}" class="nav-btn {{ request()->is('admin/items') ? 'nav-active' : '' }}">
                        <i class="fas fa-box text-2xl text-yellow-600"></i>
                        All Products
                    </a>
                    <a href="{{ url('/admin/services') }}" class="nav-btn {{ request()->is('admin/services') ? 'nav-active' : '' }}">
                        <i class="fas fa-cogs text-2xl text-violet-600"></i>
                        Services Menu
                    </a>
                </div>

                <!-- Communication -->
                <div>
                    <div class="group-header">📱 Messages</div>
                    <a href="{{ url('/admin/messenger') }}" class="nav-btn {{ request()->is('admin/messenger') ? 'nav-active' : '' }}">
                        <i class="fab fa-facebook-messenger text-2xl text-pink-600"></i>
                        Facebook Chat
                    </a>
                    <a href="{{ url('/admin/clinic-updates') }}" class="nav-btn {{ request()->is('admin/clinic-updates*') ? 'nav-active' : '' }}">
                        <i class="fas fa-bullhorn text-2xl text-sky-600"></i>
                        Clinic News
                    </a>
                </div>

                <!-- Logout - Bottom -->
                <div class="mt-auto pt-8 border-t-4 border-orange-200">
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="logout-btn w-full big-button text-white shadow-2xl">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Button -->
        <button id="mobile-menu-btn" class="fixed top-6 left-6 z-60 lg:hidden w-16 h-16 bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border-4 border-orange-300 hover:shadow-3xl hover:-translate-y-1 transition-all text-2xl text-orange-600 animate-bounce-gentle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Main Content -->
        <div class="main-content flex flex-1 flex-col lg:ml-80 w-full min-h-screen transition-all duration-300">
            <!-- Top Bar -->
            <header class="top-bar sticky top-0 z-40">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                            <p class="text-xl text-gray-600 mt-2 font-medium">Welcome back! Everything is ready for you.</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <button class="w-16 h-16 bg-orange-100 hover:bg-orange-200 rounded-3xl flex items-center justify-center text-orange-700 text-xl shadow-lg hover:shadow-xl transition-all" title="Notifications">
                                <i class="fas fa-bell"></i>
                            </button>
                            <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-500 rounded-3xl flex items-center justify-center text-white text-2xl font-bold shadow-2xl">
                                {{ substr(auth()->user()->name ?? 'Admin', 0, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto pb-12">
                <div class="max-w-7xl mx-auto px-6 py-12 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Mobile Menu Toggle - Very Smooth
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-overlay');

        mobileBtn.addEventListener('click', () => {
            sidebar.classList.add('open');
            overlay.classList.remove('hidden');
            document.body.classList.add('menu-open');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.add('hidden');
            document.body.classList.remove('menu-open');
        });

        // Close on escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                sidebar.classList.remove('open');
                overlay.classList.add('hidden');
                document.body.classList.remove('menu-open');
            }
        });

        // Perfect sidebar highlighting
        document.querySelectorAll('.nav-btn').forEach(link => {
            link.addEventListener('click', function(e) {
                document.querySelectorAll('.nav-btn').forEach(l => l.classList.remove('nav-active'));
                this.classList.add('nav-active');
            });
        });
    </script>
</body>
</html>
