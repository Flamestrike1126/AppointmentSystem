<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'OptiAdmin | Clinic Manager')</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background:#f8fafc; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 999px; }

    .nav-card { transition: all .15s ease; }
    .nav-card:hover { transform: translateY(-1px); }

    .active-nav{
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
      color:#fff !important;
      box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.25);
    }
  </style>
</head>

<body class="min-h-screen text-slate-800">
  <div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside id="main-sidebar"
      class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out
             bg-white border-r border-slate-200">
      <div class="flex h-full flex-col">

        <!-- Brand -->
        <div class="p-6 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="p-2 bg-indigo-600 rounded-xl shadow-md">
              <i class="fas fa-eye text-white text-lg"></i>
            </div>
            <div>
              <div class="font-bold text-lg leading-tight">OptiAdmin</div>
              <div class="text-xs text-slate-500">Clinic Manager</div>
            </div>
          </div>

          <button id="mobile-close" class="lg:hidden p-2 text-slate-500 hover:bg-slate-100 rounded-xl">
            <i class="fas fa-xmark"></i>
          </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 pb-6">

          <!-- Simple “Welcome” hint for non-tech users -->
          <div class="mx-2 mb-4 p-3 rounded-2xl bg-indigo-50 border border-indigo-100">
            <div class="text-sm font-semibold text-indigo-900">Quick tip</div>
            <div class="text-xs text-indigo-800/80 mt-1">Pick a menu item to get started.</div>
          </div>

          <div class="mt-4">
            <p class="px-4 text-[11px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Main</p>
            <a href="{{ url('/admin/dashboard') }}"
               class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
               {{ request()->is('admin/dashboard') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
              <i class="fas fa-house-user w-5"></i>
              <span class="text-sm font-semibold">Dashboard</span>
            </a>
          </div>

          <div class="mt-6">
            <p class="px-4 text-[11px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Appointments</p>

            <a href="{{ route('admin.blocked-dates') }}"
               class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
               {{ request()->is('admin/blocked-dates') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
              <i class="fas fa-ban w-5 text-rose-500"></i>
              <span class="text-sm font-semibold">Blocked Dates</span>
            </a>

            <div class="space-y-1">
              <a href="{{ url('/admin/appointments') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/appointments') && !request()->is('admin/appointments/pending*') && !request()->is('admin/appointments/history*') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-calendar-check w-5"></i>
                <span class="text-sm font-semibold">All Appointments</span>
              </a>

              <a href="{{ url('/admin/appointments/pending') }}"
                 class="nav-card flex items-center justify-between px-4 py-3 rounded-xl
                 {{ request()->is('admin/appointments/pending') ? 'bg-amber-50 text-amber-700 border border-amber-100' : 'text-slate-700 hover:bg-slate-50' }}">
                <div class="flex items-center gap-3">
                  <i class="fas fa-clock w-5 text-amber-500"></i>
                  <span class="text-sm font-semibold">Pending</span>
                </div>
                <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full">New</span>
              </a>

              <a href="{{ url('/admin/appointments/history') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/appointments/history') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-history w-5"></i>
                <span class="text-sm font-semibold">History</span>
              </a>
            </div>
          </div>

          <div class="mt-6">
            <p class="px-4 text-[11px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Sales & Stock</p>
            <div class="space-y-1">
              <a href="{{ url('/admin/pos') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/pos') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-cash-register w-5"></i>
                <span class="text-sm font-semibold">Make a Sale (POS)</span>
              </a>

              <a href="{{ url('/admin/frames') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/frames') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-glasses w-5"></i>
                <span class="text-sm font-semibold">Frames</span>
              </a>

              <a href="{{ url('/admin/lenses') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/lenses') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-bullseye w-5"></i>
                <span class="text-sm font-semibold">Lenses</span>
              </a>
            </div>
          </div>

          <div class="mt-6">
            <p class="px-4 text-[11px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Management</p>
            <div class="space-y-1">
              <a href="{{ url('/admin/users') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/users') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-users-cog w-5"></i>
                <span class="text-sm font-semibold">Users & Staff</span>
              </a>

              <a href="{{ url('/admin/items') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/items') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-box-open w-5"></i>
                <span class="text-sm font-semibold">Stock Items</span>
              </a>

              <a href="{{ url('/admin/services') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/services') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-hand-holding-medical w-5"></i>
                <span class="text-sm font-semibold">Services</span>
              </a>
            </div>
          </div>

          <div class="mt-6">
            <p class="px-4 text-[11px] font-bold text-slate-400 uppercase tracking-[2px] mb-2">Messages & Updates</p>
            <div class="space-y-1">
              <a href="{{ url('/admin/messenger') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/messenger') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fab fa-facebook-messenger w-5"></i>
                <span class="text-sm font-semibold">Messenger</span>
              </a>

              <a href="{{ url('/admin/clinic-updates') }}"
                 class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl
                 {{ request()->is('admin/clinic-updates*') ? 'active-nav' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-bullhorn w-5"></i>
                <span class="text-sm font-semibold">Clinic News</span>
              </a>
            </div>
          </div>
        </nav>

        <div class="p-4 border-t border-slate-100">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="w-full flex items-center justify-center gap-2 py-3 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-bold transition-all">
              <i class="fas fa-sign-out-alt"></i> Logout
            </button>
          </form>
        </div>

      </div>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-72">

      <!-- TOP BAR -->
      <header class="h-16 flex items-center justify-between px-6 lg:px-8 bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-slate-100">
        <div class="flex items-center gap-4">
          <button id="mobile-toggle" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl">
            <i class="fas fa-bars"></i>
          </button>
          <div class="leading-tight">
            <h1 class="text-base lg:text-lg font-bold text-slate-900">
              @yield('page-title', 'Dashboard Overview')
            </h1>
            <p class="text-xs text-slate-500">Manage your clinic smoothly</p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <!-- LIVE TIME -->
          <div class="hidden sm:flex items-center gap-3 px-3 py-2 rounded-2xl bg-slate-50 border border-slate-200">
            <i class="fas fa-clock text-slate-500"></i>
            <div class="leading-tight">
              <div id="liveTime" class="text-sm font-bold text-slate-900">--:--</div>
              <div id="liveDate" class="text-[11px] text-slate-500">---</div>
            </div>
          </div>

          <div class="flex items-center gap-3 pl-3 border-l border-slate-200">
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
    // Sidebar (mobile)
    const mobileBtn = document.getElementById('mobile-toggle');
    const mobileClose = document.getElementById('mobile-close');
    const sidebar = document.getElementById('main-sidebar');

    function openSidebar() { sidebar.classList.remove('-translate-x-full'); }
    function closeSidebar() { sidebar.classList.add('-translate-x-full'); }

    mobileBtn?.addEventListener('click', openSidebar);
    mobileClose?.addEventListener('click', closeSidebar);

    // Live time + date (friendly)
    const timeEl = document.getElementById('liveTime');
    const dateEl = document.getElementById('liveDate');

    function pad(n) { return String(n).padStart(2, '0'); }

    function updateClock() {
      const now = new Date();

      // 12-hour format with AM/PM (more friendly for most users)
      let h = now.getHours();
      const m = now.getMinutes();
      const ampm = h >= 12 ? 'PM' : 'AM';
      h = h % 12; if (h === 0) h = 12;

      const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
      const prettyDate = now.toLocaleDateString(undefined, options);

      if (timeEl) timeEl.textContent = `${h}:${pad(m)} ${ampm}`;
      if (dateEl) dateEl.textContent = prettyDate;
    }

    updateClock();
    setInterval(updateClock, 1000);
  </script>

  {{-- GLOBAL MODAL SYSTEM - FOR ALL ADMIN PAGES --}}
  <script>
    window.openStatusModal = function(id, appData = null) {
      const existing = document.getElementById('statusModal');
      if (existing) existing.remove();

      const modalHtml = `
        <div id="statusModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
          <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto border border-slate-200">
            <form action="/admin/appointments/${id}/status" method="POST" class="p-6">
              <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
              <input type="hidden" name="_method" value="PUT">

              <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-200">
                <h3 class="text-xl font-bold text-slate-900">Update Appointment Status</h3>
                <button type="button" onclick="window.closeStatusModal()" class="p-2 hover:bg-slate-100 rounded-xl transition-all">
                  <i class="fas fa-times text-slate-500 text-lg"></i>
                </button>
              </div>

              <div class="space-y-4 mb-6">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                  <select name="status" class="status-select w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm" required>
                    <option value="">Select Status...</option>
                    <option value="done">Done</option>
                    <option value="did not attend">Did Not Attend</option>
                    <option value="cancelled">Cancelled</option>
                  </select>
                </div>

                <div id="statusCommentField" style="display:none;">
                  <label class="block text-sm font-semibold text-slate-700 mb-2">Reason (Optional)</label>
                  <textarea name="admin_comment" class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-vertical" rows="3" maxlength="255" placeholder="e.g., Clinic is fully booked..."></textarea>
                  <p class="text-xs text-slate-500 mt-1">This will be shown to the client.</p>
                </div>
              </div>

              <div class="flex gap-3 pt-4 border-t border-slate-200">
                <button type="button" onclick="window.closeStatusModal()" class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-medium transition-all text-sm">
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

      setTimeout(() => {
        const modal = document.getElementById('statusModal');

        modal?.addEventListener('click', function(e) {
          if (e.target === this) window.closeStatusModal();
        });

        // NOTE: your select options don't include "declined" anymore,
        // so we show the comment box only for "cancelled" or "did not attend"
        document.querySelector('.status-select')?.addEventListener('change', function() {
          const commentField = document.getElementById('statusCommentField');
          const show = (this.value === 'cancelled' || this.value === 'did not attend');
          commentField.style.display = show ? 'block' : 'none';
          if (!show) commentField.querySelector('textarea').value = '';
        });

        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') window.closeStatusModal();
        });
      }, 10);
    };

    window.closeStatusModal = function() {
      const modal = document.getElementById('statusModal');
      if (modal) modal.remove();
    };

    window.sendReminder = function(id) {
      if (confirm('Send reminder SMS to this client?')) {
        fetch(`/admin/appointments/${id}/reminder`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
          }
        })
        .then(r => r.json())
        .then(d => alert(d.success ? '✅ Reminder sent!' : '❌ ' + (d.error || 'Error')))
        .catch(() => alert('❌ Network error'));
      }
    };
  </script>

  <style>
    @keyframes modalFadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes modalSlideUp { from { transform: translateY(20px) scale(0.95); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
    #statusModal { animation: modalFadeIn 0.2s ease-out; }
    #statusModal > div { animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
  </style>

  @livewireStyles
  @livewireScripts
</body>
</html>
