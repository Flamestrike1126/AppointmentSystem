<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Clinic Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #2563EB;        /* Professional blue */
            --primary-dark: #1D4ED8;
            --secondary: #64748B;
            --success: #059669;
            --warning: #D97706;
            --danger: #DC2626;
            --bg-primary: #FFFFFF;
            --bg-secondary: #F8FAFC;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --border: #E2E8F0;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            font-size: 18px;
            line-height: 1.6;
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        /* Professional Large Buttons */
        .nav-btn {
            height: 72px;
            min-width: 280px;
            padding: 0 24px;
            font-size: 1.1rem;
            font-weight: 500;
            border-radius: 12px;
            border: 2px solid transparent;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--bg-primary);
        }

        .nav-btn:hover {
            background: var(--bg-primary);
            border-color: var(--border);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .nav-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        /* Professional Sidebar */
        .sidebar {
            width: 320px;
            background: var(--bg-primary);
            border-right: 1px solid var(--border);
            box-shadow: var(--shadow-lg);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 50;
        }

        .logo-section {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 32px 24px;
            text-align: center;
            box-shadow: var(--shadow-md);
        }

        .logo-text {
            font-size: 1.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 4px;
        }

        .logo-subtitle {
            font-size: 0.875rem;
            opacity: 0.9;
            font-weight: 400;
        }

        .section-header {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--secondary);
            padding: 24px 24px 12px;
            letter-spacing: 0.025em;
            text-transform: uppercase;
        }

        /* Professional Content Area */
        .main-content {
            margin-left: 320px;
            min-height: 100vh;
            padding: 24px;
        }

        .top-bar {
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border);
            padding: 28px 0;
            margin: -24px -24px 32px;
            box-shadow: var(--shadow-sm);
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .page-subtitle {
            font-size: 1.125rem;
            color: var(--text-secondary);
            font-weight: 400;
        }

        /* Professional Cards */
        .content-card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            box-shadow: var(--shadow-md);
            margin-bottom: 24px;
        }

        /* Logout Button */
        .logout-section {
            padding-top: 32px;
            border-top: 2px solid var(--border);
            margin-top: 48px;
        }

        .logout-btn {
            background: linear-gradient(135deg, var(--danger), #B91C1C) !important;
            color: white !important;
            font-size: 1.125rem !important;
            font-weight: 600;
            height: 64px !important;
            border: 2px solid #FECACA !important;
            box-shadow: var(--shadow-lg);
        }

        .logout-btn:hover {
            box-shadow: 0 20px 25px -5px rgb(220 38 38 / 0.3);
            transform: translateY(-2px);
        }

        /* User Avatar */
        .user-avatar {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 14px;
            font-size: 1.25rem;
            font-weight: 600;
        }

        /* Mobile Styles */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 16px;
            }
            .top-bar {
                margin: -16px -16px 24px;
            }
        }

        /* Professional Focus States */
        *:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
            border-radius: 8px;
        }

        /* Smooth Scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: var(--bg-secondary);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 3px;
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 lg:hidden hidden"></div>

    <div class="flex h-screen">
        <!-- Professional Sidebar -->
        <div id="sidebar" class="sidebar lg:translate-x-0 transition-transform duration-300 ease-in-out">
            <!-- Header -->
            <div class="logo-section">
                <div class="logo-text">
                    <i class="fas fa-eye text-xl"></i>
                    <span>ClinicPro Admin</span>
                </div>
                <div class="logo-subtitle">Professional Management</div>
            </div>

            <!-- Navigation -->
            <nav class="px-6 pb-8 space-y-2">
                <!-- Dashboard -->
                <a href="{{ url('/admin/dashboard') }}" 
                   class="nav-btn {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt text-xl"></i>
                    Dashboard
                </a>

                <!-- Appointments Section -->
                <div class="section-header">
                    <i class="fas fa-calendar-check mr-2"></i>Appointments
                </div>
                <a href="{{ url('/admin/appointments') }}" 
                   class="nav-btn {{ request()->is('admin/appointments') && !request()->is('admin/appointments/pending') && !request()->is('admin/appointments/history') ? 'active' : '' }}">
                    <i class="fas fa-calendar text-xl text-green-600"></i>
                    All Appointments
                </a>
                <a href="{{ url('/admin/appointments/pending') }}" 
                   class="nav-btn {{ request()->is('admin/appointments/pending') ? 'active' : '' }}">
                    <i class="fas fa-clock text-xl text-amber-500"></i>
                    Pending Patients
                </a>
                <a href="{{ url('/admin/appointments/history') }}" 
                   class="nav-btn {{ request()->is('admin/appointments/history') ? 'active' : '' }}">
                    <i class="fas fa-history text-xl text-blue-600"></i>
                    Visit History
                </a>

                <!-- Sales Section -->
                <div class="section-header">
                    <i class="fas fa-cash-register mr-2"></i>Sales & Inventory
                </div>
                <a href="{{ url('/admin/pos') }}" 
                   class="nav-btn {{ request()->is('admin/pos') ? 'active' : '' }}">
                    <i class="fas fa-cash-register text-xl text-emerald-600"></i>
                    POS Terminal
                </a>
                <a href="{{ url('/admin/frames') }}" 
                   class="nav-btn {{ request()->is('admin/frames') ? 'active' : '' }}">
                    <i class="fas fa-glasses text-xl text-purple-600"></i>
                    Eyeglass Frames
                </a>

                <!-- Management Section -->
                <div class="section-header">
                    <i class="fas fa-users mr-2"></i>Management
                </div>
                <a href="{{ url('/admin/users') }}" 
                   class="nav-btn {{ request()->is('admin/users') ? 'active' : '' }}">
                    <i class="fas fa-users text-xl text-indigo-600"></i>
                    Staff Management
                </a>
                <a href="{{ url('/admin/services') }}" 
                   class="nav-btn {{ request()->is('admin/services') ? 'active' : '' }}">
                    <i class="fas fa-cogs text-xl text-violet-600"></i>
                    Services
                </a>

                <!-- Logout -->
                <div class="logout-section">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn nav-btn w-full">
                            <i class="fas fa-sign-out-alt text-xl"></i>
                            Sign Out
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Mobile Menu Toggle -->
        <button id="mobile-toggle" class="fixed top-6 left-6 z-50 lg:hidden w-14 h-14 bg-white/90 backdrop-blur-sm rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition-all flex items-center justify-center">
            <i class="fas fa-bars text-gray-700 text-lg"></i>
        </button>

        <!-- Main Content -->
        <div class="main-content flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="top-bar">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                            <p class="page-subtitle">Welcome back. Here's what's happening today.</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <button class="w-12 h-12 bg-gray-50 hover:bg-gray-100 rounded-xl flex items-center justify-center text-gray-500 hover:text-gray-700 transition-all shadow-sm hover:shadow-md" title="Notifications">
                                <i class="fas fa-bell text-lg"></i>
                            </button>
                            <div class="user-avatar flex items-center justify-center">
                                {{ substr(auth()->user()->name ?? 'Admin', 0, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="content-card">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Professional smooth mobile menu
        const mobileToggle = document.getElementById('mobile-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-overlay');

        mobileToggle.addEventListener('click', () => {
            sidebar.classList.add('open');
            overlay.classList.remove('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.add('hidden');
        });

        // Active state management
        document.querySelectorAll('.nav-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                sidebar.classList.remove('open');
                overlay.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
