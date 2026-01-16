<!DOCTYPE html>
<html lang="en" class="{{ isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark' : '' }}" data-theme="{{ isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OptiAdmin | Clinic Manager')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        .dark body {
            background-color: #0f172a;
        }

        /* Custom scrollbar for a cleaner look */
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .nav-card {
            transition: all 0.2s ease-in-out;
        }

        .active-nav {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>

<body class="min-h-screen text-slate-800 dark:text-slate-200 transition-colors duration-300">
    <div class="flex h-screen overflow-hidden">
        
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
                    
                    <div class="mt-4">
                        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">General</p>
                        <a href="{{ url('/admin/dashboard') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1 {{ request()->is('admin/dashboard') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-house-user w-5"></i> <span class="text-sm font-semibold">Dashboard</span>
                        </a>
                    </div>

                    <div class="mt-6">
                        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Appointments</p>
                        <a href="{{ route('admin.blocked-dates') }}"
   class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
   {{ request()->is('admin/blocked-dates') 
        ? 'active-nav' 
        : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">

    <i class="fas fa-ban w-5 text-red-500"></i>
    <span class="text-sm font-semibold">Blocked Dates</span>
</a>

                        <div class="space-y-1">
                            <a href="{{ url('/admin/appointments') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/appointments') && !request()->is('admin/appointments/pending*') && !request()->is('admin/appointments/history*') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-calendar-check w-5"></i> <span class="text-sm font-semibold">View All</span>
                            </a>
                            <a href="{{ url('/admin/appointments/pending') }}" class="nav-card flex items-center justify-between px-4 py-3 rounded-xl {{ request()->is('admin/appointments/pending') ? 'bg-orange-50 text-orange-600 dark:bg-orange-500/10' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-clock w-5 text-orange-500"></i> <span class="text-sm font-semibold">Pending</span>
                                </div>
                                <span class="bg-orange-100 text-orange-700 text-[10px] font-bold px-2 py-0.5 rounded-full">New</span>
                            </a>
                            <a href="{{ url('/admin/appointments/history') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/appointments/history') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-history w-5"></i> <span class="text-sm font-semibold">History</span>
                            </a>
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Sales & Stock</p>
                        <div class="space-y-1">
                            <a href="{{ url('/admin/pos') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/pos') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-cash-register w-5"></i> <span class="text-sm font-semibold">POS (Make Sale)</span>
                            </a>
                            <a href="{{ url('/admin/frames') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/frames') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-glasses w-5"></i> <span class="text-sm font-semibold">Frames Inventory</span>
                            </a>
                            <a href="{{ url('/admin/lenses') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/lenses') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-bullseye w-5"></i> <span class="text-sm font-semibold">Lens Catalog</span>
                            </a>
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Management</p>
                        <div class="space-y-1">
                            <a href="{{ url('/admin/users') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/users') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-users-cog w-5"></i> <span class="text-sm font-semibold">Users & Staff</span>
                            </a>
                            <a href="{{ url('/admin/items') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/items') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-box-open w-5"></i> <span class="text-sm font-semibold">Stock Items</span>
                            </a>
                            <a href="{{ url('/admin/services') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/services') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-hand-holding-medical w-5"></i> <span class="text-sm font-semibold">Services List</span>
                            </a>
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Marketing</p>
                        <div class="space-y-1">
                            <a href="{{ url('/admin/messenger') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/messenger') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fab fa-facebook-messenger w-5"></i> <span class="text-sm font-semibold">Messenger</span>
                            </a>
                            <a href="{{ url('/admin/clinic-updates') }}" class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('admin/clinic-updates*') ? 'active-nav' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                <i class="fas fa-bullhorn w-5"></i> <span class="text-sm font-semibold">Clinic News</span>
                            </a>
                        </div>
                    </div>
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

            <main class="flex-1 overflow-y-auto p-6 lg:p-10">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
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
    {{-- GLOBAL MODAL SYSTEM - FOR ALL ADMIN PAGES --}}
<script>
window.openStatusModal = function(id, appData = null) {
    // Remove existing modal
    const existing = document.getElementById('statusModal');
    if(existing) existing.remove();
    
    const modalHtml = `
        <div id="statusModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto border border-slate-200 dark:border-slate-700">
                <form action="/admin/appointments/\${id}/status" method="POST" class="p-6">
                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white">Update Appointment Status</h3>
                        <button type="button" onclick="window.closeStatusModal()" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-all">
                            <i class="fas fa-times text-slate-500 text-lg"></i>
                        </button>
                    </div>

                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Status</label>
                            <select name="status" class="status-select w-full p-3 border border-slate-300 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm" required>
                                <option value="">Select Status...</option>
                            
                                
                                <option value="done">Done</option>
                                <option value="did not attend">Did Not Attend</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        
                        <div id="statusCommentField" style="display: none;">
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Reason (Optional)</label>
                            <textarea name="admin_comment" class="w-full p-3 border border-slate-300 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-vertical" rows="3" maxlength="255" placeholder="e.g., Clinic is fully booked..."></textarea>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">This will be shown to the client.</p>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                        <button type="button" onclick="window.closeStatusModal()" class="flex-1 py-2.5 px-4 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-xl font-medium transition-all text-sm">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 py-2.5 px-4 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-medium transition-all shadow-sm hover:shadow-md text-sm">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    // Auto-close on outside click
    setTimeout(() => {
        document.getElementById('statusModal').addEventListener('click', function(e) {
            if(e.target === this) window.closeStatusModal();
        });
        
        // Status change handler
        document.querySelector('.status-select').addEventListener('change', function() {
            const commentField = document.getElementById('statusCommentField');
            if(this.value === 'declined') {
                commentField.style.display = 'block';
            } else {
                commentField.style.display = 'none';
                commentField.querySelector('textarea').value = '';
            }
        });
        
        // ESC key
        document.addEventListener('keydown', function(e) {
            if(e.key === 'Escape') window.closeStatusModal();
        });
    }, 10);
};

window.closeStatusModal = function() {
    const modal = document.getElementById('statusModal');
    if(modal) modal.remove();
};

// Global reminder function
window.sendReminder = function(id) {
    if(confirm('Send reminder SMS to this client?')) {
        fetch(`/admin/appointments/\${id}/reminder`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(r=>r.json())
        .then(d=>alert(d.success ? '✅ Reminder sent!' : '❌ ' + (d.error || 'Error')))
        .catch(()=>alert('❌ Network error'));
    }
};
</script>

<style>
/* GLOBAL MODAL ANIMATIONS */
@keyframes modalFadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes modalSlideUp { from { transform: translateY(20px) scale(0.95); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
#statusModal { animation: modalFadeIn 0.2s ease-out; }
#statusModal > div { animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
</style>
@livewireStyles
@livewireScripts

</body>
</html>