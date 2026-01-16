<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Clinic Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #FF6B35;     /* Bright orange */
            --primary-light: #FF8C60;
            --bg-primary: #FFFFFF;
            --bg-secondary: #F8F9FA;
            --text-primary: #1A1A1A;
            --text-secondary: #666666;
            --border: #E5E7EB;
        }

        * {
            font-family: 'Open Sans', sans-serif;
        }

        body {
            font-size: 20px;        /* Very large text */
            line-height: 1.6;
            background: var(--bg-primary);
            color: var(--text-primary);
        }

        /* SIMPLIFIED - Huge buttons only */
        .big-btn {
            height: 80px !important;
            min-width: 280px;
            padding: 0 2rem;
            font-size: 1.4rem !important;
            font-weight: 600;
            border-radius: 16px;
            border: 3px solid transparent;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .big-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255,107,53,0.3);
        }

        .active-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-light)) !important;
            color: white !important;
            box-shadow: 0 10px 30px rgba(255,107,53,0.4);
            border-color: var(--primary-light);
        }

        /* FIXED SIDEBAR - Always visible, narrow */
        .sidebar {
            width: 300px;           /* FIXED width - no huge whitespace */
            background: var(--bg-primary);
            border-right: 3px solid var(--primary-light);
            box-shadow: 4px 0 20px rgba(0,0,0,0.05);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            padding: 2rem 0;
        }

        .logo-section {
            background: var(--primary);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            border-bottom: 4px solid rgba(255,255,255,0.2);
            margin-bottom: 2rem;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .group-header {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
            padding: 1.5rem 2rem 1rem;
            border-bottom: 2px solid #F3F4F6;
            margin-bottom: 0.5rem;
        }

        /* SIMPLIFIED CONTENT - Full width after fixed sidebar */
        .main-content {
            margin-left: 300px;     /* Exactly matches sidebar width */
            min-height: 100vh;
            padding: 2rem;
        }

        .top-bar {
            background: var(--bg-primary);
            border-bottom: 3px solid var(--primary-light);
            padding: 2rem 0;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .welcome-text {
            font-size: 1.3rem;
            color: var(--text-secondary);
        }

        /* Logout - Very obvious */
        .logout-section {
            padding-top: 3rem;
            border-top: 4px solid #FEE2E2;
            margin-top: auto;
        }

        .logout-btn {
            background: linear-gradient(135deg, #EF4444, #DC2626) !important;
            color: white !important;
            font-size: 1.5rem !important;
            font-weight: 700;
            height: 85px !important;
            border: 3px solid #F87171 !important;
        }

        /* Mobile - Stack vertically */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            #mobile-overlay {
                display: none;
            }
            #mobile-overlay.active {
                display: block;
            }
        }

        /* Focus for accessibility */
        *:focus-visible {
            outline: 4px solid var(--primary);
            outline-offset: 2px;
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Mobile overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/60 z-999 lg:hidden"></div>

    <div class="flex">
        <!-- FIXED SIDEBAR - Always 300px -->
        <div id="sidebar" class="sidebar lg:translate-x-0">
            <!-- Logo -->
            <div class="logo-section">
                <div class="logo">
                    <i class="fas fa-eye text-3xl"></i>
                    <span>Clinic Admin</span>
                </div>
                <div class="text-lg opacity-90">Easy to use</div>
            </div>

            <!-- Navigation - SIMPLE buttons only -->
            <div class="px-4 space-y-2">
                <!-- Dashboard -->
                <a href="{{ url('/admin/dashboard') }}" class="big-btn text-gray-800 hover:text-gray-900 {{ request()->is('admin/dashboard') ? 'active-btn' : '' }}">
                    <i class="fas fa-tachometer-alt text-2xl"></i>
                    Dashboard
                </a>

                <!-- Appointments -->
                <div class="group-header">
                    <i class="fas fa-calendar-check mr-2"></i>Appointments
                </div>
                <a href="{{ url('/admin/appointments') }}" class="big-btn {{ request()->is('admin/appointments') && !request()->is('admin/appointments/pending') && !request()->is('admin/appointments/history') ? 'active-btn' : '' }}">
                    <i class="fas fa-list text-2xl text-green-600"></i>
                    All Appointments
                </a>
                <a href="{{ url('/admin/appointments/pending') }}" class="big-btn {{ request()->is('admin/appointments/pending') ? 'active-btn' : '' }}">
                    <i class="fas fa-clock text-2xl text-orange-600"></i>
                    Waiting Patients
                </a>
                <a href="{{ url('/admin/appointments/history') }}" class="big-btn {{ request()->is('admin/appointments/history') ? 'active-btn' : '' }}">
                    <i class="fas fa-history text-2xl text-blue-600"></i>
                    Past Visits
                </a>

                <!-- Sales -->
                <div class="group-header">
                    <i class="fas fa-cash-register mr-2"></i>Sales
                </div>
                <a href="{{ url('/admin/pos') }}" class="big-btn {{ request()->is('admin/pos') ? 'active-btn' : '' }}">
                    <i class="fas fa-cash-register text-2xl text-emerald-600"></i>
                    Cash Register
                </a>
                <a href="{{ url('/admin/frames') }}" class="big-btn {{ request()->is('admin/frames') ? 'active-btn' : '' }}">
                    <i class="fas fa-glasses text-2xl text-purple-600"></i>
                    Eyeglass Frames
                </a>

                <!-- Staff -->
                <div class="group-header">
                    <i class="fas fa-users mr-2"></i>Staff & Stock
                </div>
                <a href="{{ url('/admin/users') }}" class="big-btn {{ request()->is('admin/users') ? 'active-btn' : '' }}">
                    <i class="fas fa-users text-2xl text-indigo-600"></i>
                    Staff Members
                </a>
                <a href="{{ url('/admin/services') }}" class="big-btn {{ request()->is('admin/services') ? 'active-btn' : '' }}">
                    <i class="fas fa-cogs text-2xl text-violet-600"></i>
                    Services
                </a>

                <!-- Messages -->
                <div class="logout-section">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn big-btn w-full shadow-2xl">
                            <i class="fas fa-sign-out-alt text-2xl"></i>
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile menu button -->
        <button id="mobile-menu" class="fixed top-8 left-8 z-100 lg:hidden w-20 h-20 bg-white rounded-2xl shadow-2xl border-4 border-orange-300 text-3xl text-orange-600 hover:shadow-3xl hover:-translate-y-1 transition-all">
            <i class="fas fa-bars"></i>
        </button>

        <!-- MAIN CONTENT - Perfect spacing -->
        <div class="main-content flex-1">
            <!-- Top Bar - SIMPLE -->
            <header class="top-bar">
                <div class="max-w-7xl mx-auto">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                            <p class="welcome-text">Welcome! Everything is ready for today.</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <button class="w-20 h-20 bg-orange-50 hover:bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600 text-2xl shadow-lg hover:shadow-xl transition-all" title="Notifications">
                                <i class="fas fa-bell"></i>
                            </button>
                            <div class="w-24 h-24 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-2xl">
                                {{ substr(auth()->user()->name ?? 'Admin', 0, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="max-w-7xl mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Simple mobile menu
        const mobileBtn = document.getElementById('mobile-menu');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-overlay');

        mobileBtn.addEventListener('click', () => {
            sidebar.classList.add('open');
            overlay.classList.add('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    </script>
</body>
</html>
