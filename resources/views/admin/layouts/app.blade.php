<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'OptiAdmin | Clinic Manager')</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    html { font-size: 14px; }
    body { font-family: 'Manrope', sans-serif; }

    /* ========== THEME TOKENS ========== */
    :root{
      --bg: #f3f7fb;
      --text: #0b1a2b;
      --card: #ffffff;
      --muted: #5f7288;
      --border: #dbe6f2;
      --soft: #eef4fb;
      --hover: #f4f9ff;
      --scroll: #c7d6e8;
      --accent-1: #0f6bff;
      --accent-2: #0ea5e9;
    }
    [data-theme="dark"]{
      --bg: #0b1220;
      --text: #e5e7eb;
      --card: #0f172a;
      --muted: #94a3b8;
      --border: #1f2937;
      --soft: #111827;
      --hover: #111827;
      --scroll: #334155;
    }

    body {
      background:
        radial-gradient(circle at 10% 10%, rgba(15, 107, 255, 0.10), transparent 35%),
        radial-gradient(circle at 90% 0%, rgba(14, 165, 233, 0.10), transparent 30%),
        var(--bg);
      color: var(--text);
    }
    .card-bg { background: var(--card); border-color: var(--border); }
    .soft-bg { background: var(--soft); border-color: var(--border); }
    .muted { color: var(--muted); }
    .hover-bg:hover { background: var(--hover); }

    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: var(--scroll); border-radius: 999px; }

    .nav-card {
      transition: all .18s ease;
      border: 1px solid transparent;
    }
    .nav-card:hover {
      transform: translateY(-1px);
      border-color: var(--border);
    }

    .active-nav{
      background: linear-gradient(135deg, var(--accent-1) 0%, var(--accent-2) 100%);
      color:#fff !important;
      box-shadow: 0 12px 20px -10px rgba(15, 107, 255, 0.55);
      border-color: transparent !important;
    }

    /* ===== Mobile-friendly helpers ===== */
    /* Avoid iOS Safari "100vh" issues */
    .min-dvh { min-height: 100dvh; }

    /* Compact mode for denser admin pages */
    .compact-ui .nav-card { padding-top: .62rem; padding-bottom: .62rem; }
    .compact-ui .section-label { font-size: 10px; letter-spacing: 1.8px; }
  </style>
</head>

<body class="min-dvh compact-ui">
  <!-- IMPORTANT: don't trap everything in h-screen; let page scroll naturally -->
  <div class="flex min-h-dvh overflow-x-hidden">

    <!-- SIDEBAR OVERLAY (mobile) -->
    <div id="sidebar-overlay"
         class="fixed inset-0 z-40 bg-black/40 backdrop-blur-[1px] opacity-0 pointer-events-none transition-opacity lg:hidden"></div>

    <!-- SIDEBAR -->
    <aside id="main-sidebar"
      class="fixed inset-y-0 left-0 z-50 w-[85vw] max-w-xs sm:max-w-sm lg:w-72
             -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out
             border-r card-bg">
      <div class="flex h-full flex-col">

        <!-- Brand -->
        <div class="p-6 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="p-2 rounded-xl shadow-md"
                 style="background: linear-gradient(135deg, var(--accent-1) 0%, var(--accent-2) 100%);">
              <i class="fas fa-eye text-white text-lg"></i>
            </div>
            <div>
              <div class="font-bold text-lg leading-tight">OptiAdmin</div>
              <div class="text-xs muted">Clinic Manager</div>
            </div>
          </div>

          <button id="mobile-close" class="lg:hidden p-2 muted hover-bg rounded-xl" aria-label="Close sidebar">
            <i class="fas fa-xmark"></i>
          </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 pb-6">
          <!-- Simple tip -->
          <div class="mx-2 mb-4 p-3 rounded-2xl soft-bg border">
            <div class="text-sm font-semibold">Quick tip</div>
            <div class="text-xs muted mt-1">Pick a menu item to get started.</div>
          </div>

          <!-- Main -->
          <p class="section-label px-4 font-bold muted uppercase mb-2 mt-4">Main</p>
          <a href="{{ url('/admin/dashboard') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/dashboard') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-house-user w-5"></i>
            <span class="text-sm font-semibold">Dashboard</span>
          </a>

          <!-- Appointments -->
          <p class="section-label px-4 font-bold muted uppercase mb-2 mt-6">Appointments</p>

          <a href="{{ route('admin.blocked-dates') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/blocked-dates') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-ban w-5 text-rose-500"></i>
            <span class="text-sm font-semibold">Blocked Dates</span>
          </a>

          <a href="{{ url('/admin/appointments') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/appointments') && !request()->is('admin/appointments/pending*') && !request()->is('admin/appointments/history*') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-calendar-check w-5"></i>
            <span class="text-sm font-semibold">All Appointments</span>
          </a>

          <a href="{{ url('/admin/appointments/pending') }}"
             class="nav-card flex items-center justify-between px-4 py-3 rounded-xl mb-1 hover-bg
             {{ request()->is('admin/appointments/pending') ? 'active-nav' : '' }}">
            <div class="flex items-center gap-3">
              <i class="fas fa-clock w-5 text-amber-500"></i>
              <span class="text-sm font-semibold">Pending</span>
            </div>
            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                  style="background:#fff1cf; color:#8a5a00;">New</span>
          </a>

          <a href="{{ url('/admin/appointments/history') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/appointments/history') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-history w-5"></i>
            <span class="text-sm font-semibold">History</span>
          </a>

          <!-- Sales & Stock -->
          <p class="section-label px-4 font-bold muted uppercase mb-2 mt-6">Sales & Stock</p>

          <a href="{{ url('/admin/pos') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/pos') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-cash-register w-5"></i>
            <span class="text-sm font-semibold">Make a Sale (POS)</span>
          </a>

          <a href="{{ route('admin.transactions.index') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/transactions*') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-receipt w-5"></i>
            <span class="text-sm font-semibold">Transactions</span>
          </a>

          <a href="{{ route('admin.stock.history') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/stock-history*') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-boxes-stacked w-5"></i>
            <span class="text-sm font-semibold">Stock History</span>
          </a>

          <a href="{{ url('/admin/frames') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/frames') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-glasses w-5"></i>
            <span class="text-sm font-semibold">Frames</span>
          </a>

          <a href="{{ url('/admin/lenses') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/lenses') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-bullseye w-5"></i>
            <span class="text-sm font-semibold">Lenses</span>
          </a>

          <!-- Management -->
          <p class="section-label px-4 font-bold muted uppercase mb-2 mt-6">Management</p>

          <a href="{{ url('/admin/users') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/users') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-users-cog w-5"></i>
            <span class="text-sm font-semibold">Users & Staff</span>
          </a>

          <a href="{{ url('/admin/services') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/services') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-hand-holding-medical w-5"></i>
            <span class="text-sm font-semibold">Services</span>
          </a>

          <!-- Messages -->
          <p class="section-label px-4 font-bold muted uppercase mb-2 mt-6">Messages & Updates</p>

          <a href="{{ url('/admin/messenger') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/messenger') ? 'active-nav' : 'hover-bg' }}">
            <i class="fab fa-facebook-messenger w-5"></i>
            <span class="text-sm font-semibold">Messenger</span>
          </a>

          <a href="{{ url('/admin/clinic-updates') }}"
             class="nav-card flex items-center gap-3 px-4 py-3 rounded-xl mb-1
             {{ request()->is('admin/clinic-updates*') ? 'active-nav' : 'hover-bg' }}">
            <i class="fas fa-bullhorn w-5"></i>
            <span class="text-sm font-semibold">Clinic News</span>
          </a>
        </nav>

        <div class="p-4 border-t card-bg">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="w-full flex items-center justify-center gap-2 py-3 rounded-xl font-bold transition-all"
                    style="background:#ffecef; color:#be123c;">
              <i class="fas fa-sign-out-alt"></i> Logout
            </button>
          </form>
        </div>

      </div>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-72">
      <!-- TOP BAR -->
      <header class="sticky top-0 z-30 border-b card-bg"
              style="background: color-mix(in srgb, var(--card) 85%, transparent); backdrop-filter: blur(12px);">
        <div class="min-h-14 px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between gap-3 flex-wrap">
          <div class="flex items-center gap-3 min-w-0">
            <button id="mobile-toggle" class="lg:hidden p-2 hover-bg rounded-xl" aria-label="Open sidebar">
              <i class="fas fa-bars"></i>
            </button>
            <div class="leading-tight min-w-0">
              <h1 class="text-base lg:text-lg font-extrabold truncate">
                @yield('page-title', 'Dashboard Overview')
              </h1>
              <p class="text-xs muted truncate">Manage your clinic smoothly</p>
            </div>
          </div>

          <div class="flex items-center gap-2 sm:gap-3 flex-wrap sm:flex-nowrap justify-end">
            <!-- Live time -->
            <div class="hidden sm:flex items-center gap-3 px-3 py-2 rounded-2xl soft-bg border">
              <i class="fas fa-clock muted"></i>
              <div class="leading-tight">
                <div id="liveTime" class="text-sm font-bold">--:--</div>
                <div id="liveDate" class="text-[11px] muted">---</div>
              </div>
            </div>

            <!-- Notifications -->
            <div class="relative">
              <button id="adminNotifBtn"
                      class="relative flex items-center justify-center w-11 h-11 rounded-2xl soft-bg border hover-bg"
                      aria-label="Open notifications">
                <i class="fas fa-bell"></i>
                <span id="adminNotifBadge"
                      class="hidden absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full text-[10px] font-bold text-white bg-rose-500 flex items-center justify-center">0</span>
              </button>

              <div id="adminNotifDropdown"
                   class="hidden absolute right-0 mt-2 w-[92vw] max-w-sm rounded-2xl border shadow-xl card-bg z-50 overflow-hidden"
                   style="border-color: var(--border);">
                <div class="px-4 py-3 border-b flex items-center justify-between" style="border-color: var(--border);">
                  <h3 class="text-sm font-bold">Admin Alerts</h3>
                  <div class="flex items-center gap-3">
                    <span id="adminNotifStats" class="text-xs" style="color: var(--muted);"></span>
                    <button id="adminNotifMarkAllRead"
                            type="button"
                            class="text-xs font-semibold"
                            style="color: var(--muted);">
                      Mark all read
                    </button>
                    <a href="{{ route('admin.appointments.pending') }}"
                       class="text-xs font-semibold"
                       style="color: var(--accent-1);">View all</a>
                  </div>
                </div>
                <div id="adminNotifList" class="max-h-96 overflow-y-auto"></div>
              </div>
            </div>

            <!-- Dark mode toggle -->
            <button id="themeToggle"
                    class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-2xl soft-bg border hover-bg text-sm font-semibold">
              <i id="themeIcon" class="fas fa-moon"></i>
              <span class="hidden sm:inline" id="themeLabel">Dark</span>
            </button>

            <div class="flex items-center gap-3 pl-3 border-l" style="border-color: var(--border);">
              <div class="w-9 h-9 flex items-center justify-center rounded-xl font-bold"
                   style="background: color-mix(in srgb, var(--accent-1) 16%, transparent); color:var(--accent-1);">
                AD
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- CONTENT -->
<main class="flex-1 {{
    request()->is('admin/messenger*')
      ? 'pt-5 px-4 sm:px-6 lg:px-8 pb-6'
      : (request()->is('admin/pos*') ? 'p-2 sm:p-3 lg:p-4' : 'p-4 sm:p-6 lg:p-10')
  }}">
  <div class="{{
    (request()->is('admin/messenger*') || request()->is('admin/pos*'))
      ? 'max-w-none mx-0'
      : 'max-w-7xl mx-auto'
  }}">
    @yield('content')
  </div>
</main>

    </div>
  </div>

  <script>
    // Sidebar (mobile) + overlay + outside click + ESC
    const mobileBtn = document.getElementById('mobile-toggle');
    const mobileClose = document.getElementById('mobile-close');
    const sidebar = document.getElementById('main-sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    function openSidebar() {
      sidebar.classList.remove('-translate-x-full');
      overlay.classList.remove('opacity-0', 'pointer-events-none');
      overlay.classList.add('opacity-100');
      document.body.style.overflow = 'hidden'; // prevent background scroll on mobile
    }

    function closeSidebar() {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('opacity-0', 'pointer-events-none');
      overlay.classList.remove('opacity-100');
      document.body.style.overflow = '';
    }

    mobileBtn?.addEventListener('click', openSidebar);
    mobileClose?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSidebar();
    });

    // If resizing to desktop, ensure sidebar is visible and overlay removed
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 1024) {
        overlay.classList.add('opacity-0', 'pointer-events-none');
        overlay.classList.remove('opacity-100');
        sidebar.classList.remove('-translate-x-full');
        document.body.style.overflow = '';
      } else {
        // On mobile, default closed on load
        if (!sidebar.classList.contains('-translate-x-full')) {
          // keep it as-is if user opened it
        }
      }
    });

    // Live time + date
    const timeEl = document.getElementById('liveTime');
    const dateEl = document.getElementById('liveDate');

    function pad(n) { return String(n).padStart(2, '0'); }
    function updateClock() {
      const now = new Date();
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

    // Dark mode
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const themeLabel = document.getElementById('themeLabel');

    function setTheme(theme){
      html.setAttribute('data-theme', theme);
      localStorage.setItem('theme', theme);

      const isDark = theme === 'dark';
      if (themeIcon) themeIcon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
      if (themeLabel) themeLabel.textContent = isDark ? 'Light' : 'Dark';
    }

    // Load saved theme or system preference
    const saved = localStorage.getItem('theme');
    if (saved) {
      setTheme(saved);
    } else {
      const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      setTheme(prefersDark ? 'dark' : 'light');
    }

    themeToggle?.addEventListener('click', () => {
      const current = html.getAttribute('data-theme') || 'light';
      setTheme(current === 'dark' ? 'light' : 'dark');
    });

    // Admin notifications (pending appointment requests)
    const notifBtn = document.getElementById('adminNotifBtn');
    const notifBadge = document.getElementById('adminNotifBadge');
    const notifDropdown = document.getElementById('adminNotifDropdown');
    const notifList = document.getElementById('adminNotifList');
    const notifStats = document.getElementById('adminNotifStats');
    const notifMarkAllReadBtn = document.getElementById('adminNotifMarkAllRead');
    const pendingPageUrl = @json(route('admin.appointments.pending'));
    const adminNotifReadKey = 'admin_notif_last_read_at_v1';
    let latestAdminNotifications = [];

    function escapeHtml(text) {
      return String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function setNotifBadge(count) {
      if (!notifBadge) return;
      if (!count || count < 1) {
        notifBadge.classList.add('hidden');
        notifBadge.textContent = '0';
        return;
      }

      notifBadge.classList.remove('hidden');
      notifBadge.textContent = count > 99 ? '99+' : String(count);
    }

    function setNotifStats(unread, total) {
      if (!notifStats) return;
      const safeUnread = Math.max(0, Number(unread) || 0);
      const safeTotal = Math.max(0, Number(total) || 0);
      notifStats.textContent = `${safeUnread} unread / ${safeTotal} total`;
    }

    function getLocalReadAt() {
      return localStorage.getItem(adminNotifReadKey);
    }

    function setLocalReadAt(isoValue) {
      if (!isoValue) return;
      localStorage.setItem(adminNotifReadKey, isoValue);
    }

    function computeUnreadFromLocal(items) {
      const lastReadAt = getLocalReadAt();
      if (!lastReadAt) return items.length;
      const lastReadMs = Date.parse(lastReadAt);
      if (Number.isNaN(lastReadMs)) return items.length;

      return items.filter((item) => {
        const createdMs = Date.parse(item.created_at || '');
        if (Number.isNaN(createdMs)) return false;
        return createdMs > lastReadMs;
      }).length;
    }

    function renderNotifications(items) {
      if (!notifList) return;

      if (!items || items.length === 0) {
        notifList.innerHTML = `
          <div class="px-4 py-6 text-center">
            <div class="text-sm font-semibold">No new alerts</div>
            <p class="text-xs muted mt-1">Appointment and low-stock alerts will show here.</p>
          </div>
        `;
        return;
      }

      notifList.innerHTML = items.map((item) => {
        const title = escapeHtml(item.title || item.client_name || 'Alert');
        const content = escapeHtml(item.content || '');
        const date = escapeHtml(item.date_display || item.date || '');
        const time = escapeHtml(item.time_display || item.time || '');
        const link = item.link || pendingPageUrl;
        const created = item.created_at
          ? new Date(item.created_at).toLocaleString()
          : '';
        const type = item.notification_type || 'pending';
        const badgeLabel = escapeHtml(item.badge_label || 'Pending');
        const badgeStyle = type === 'refund_requested'
          ? 'background:#fff7ed; color:#b45309;'
          : (type === 'cancelled'
            ? 'background:#fef2f2; color:#b91c1c;'
            : (type === 'overdue_finalization'
              ? 'background:#eff6ff; color:#1d4ed8;'
            : (type === 'out_of_stock'
              ? 'background:#fef2f2; color:#b91c1c;'
              : (type === 'low_stock'
                ? 'background:#fffbeb; color:#b45309;'
                : 'background:#fff1cf; color:#8a5a00;'))));

        return `
          <a href="${link}" class="block px-4 py-3 border-b hover-bg"
             style="border-color: var(--border);">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <p class="text-sm font-semibold truncate">${title}</p>
                ${content ? `<p class="text-xs mt-1">${content}</p>` : ''}
                ${(date || time) ? `<p class="text-xs muted mt-0.5">${date}${date && time ? ' • ' : ''}${time}</p>` : ''}
              </div>
              <span class="text-[10px] px-2 py-0.5 rounded-full font-bold"
                    style="${badgeStyle}">${badgeLabel}</span>
            </div>
            ${created ? `<p class="text-[11px] muted mt-2">${escapeHtml(created)}</p>` : ''}
          </a>
        `;
      }).join('');
    }

    async function fetchAdminNotifications() {
      try {
        const url = '{{ route('admin.notifications.index') }}?t=' + Date.now();
        const response = await fetch(url, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Cache-Control': 'no-cache',
          },
          cache: 'no-store',
        });
        if (!response.ok) return;

        const data = await response.json();
        const notifications = Array.isArray(data.notifications) ? data.notifications : [];
        latestAdminNotifications = notifications;
        const unread = Number.isFinite(Number(data.unread))
          ? Number(data.unread)
          : computeUnreadFromLocal(notifications);
        setNotifBadge(unread);
        setNotifStats(unread, notifications.length);
        renderNotifications(notifications);
      } catch (error) {
        // Keep UI stable even when network temporarily fails.
      }
    }

    notifBtn?.addEventListener('click', (event) => {
      event.stopPropagation();
      notifDropdown?.classList.toggle('hidden');
      fetchAdminNotifications();
    });

    notifMarkAllReadBtn?.addEventListener('click', async (event) => {
      event.preventDefault();
      setNotifBadge(0);
      setNotifStats(0, latestAdminNotifications.length);
      if (latestAdminNotifications.length > 0) {
        const latestTs = latestAdminNotifications
          .map((n) => n.created_at)
          .filter(Boolean)
          .sort((a, b) => Date.parse(b) - Date.parse(a))[0];
        if (latestTs) setLocalReadAt(latestTs);
      } else {
        setLocalReadAt(new Date().toISOString());
      }
      try {
        let response = await fetch('{{ route('admin.notifications.markAllRead') }}', {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Content-Type': 'application/json',
          },
          credentials: 'same-origin',
          body: JSON.stringify({}),
        });

        if (!response.ok) {
          response = await fetch('{{ route('admin.notifications.markAllRead.get') }}?t=' + Date.now(), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
          });
        }

        if (!response.ok) return;
        fetchAdminNotifications();
      } catch (error) {
        // keep UI stable
      }
    });

    document.addEventListener('click', (event) => {
      if (!notifDropdown || notifDropdown.classList.contains('hidden')) return;
      if (!notifDropdown.contains(event.target) && !notifBtn?.contains(event.target)) {
        notifDropdown.classList.add('hidden');
      }
    });

    fetchAdminNotifications();
    setInterval(fetchAdminNotifications, 5000);
    window.addEventListener('focus', fetchAdminNotifications);
    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') {
        fetchAdminNotifications();
      }
    });
  </script>

  {{-- GLOBAL MODAL SYSTEM - FOR ALL ADMIN PAGES --}}
  <script>
    window.openStatusModal = function(id, appData = null) {
      const existing = document.getElementById('statusModal');
      if (existing) existing.remove();

      const modalHtml = `
        <div id="statusModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
          <div class="rounded-2xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto border"
               style="background: var(--card); border-color: var(--border); color: var(--text);">
            <form action="/admin/appointments/${id}/status" method="POST" class="p-6">
              <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
              <input type="hidden" name="_method" value="PUT">

              <div class="flex items-center justify-between mb-6 pb-4 border-b" style="border-color: var(--border);">
                <h3 class="text-xl font-bold">Update Appointment Status</h3>
                <button type="button" onclick="window.closeStatusModal()" class="p-2 rounded-xl"
                        style="color: var(--muted);"
                        onmouseover="this.style.background='var(--hover)'"
                        onmouseout="this.style.background='transparent'">
                  <i class="fas fa-times text-lg"></i>
                </button>
              </div>

              <div class="space-y-4 mb-6">
                <div>
                  <label class="block text-sm font-semibold mb-2" style="color: var(--text);">Status</label>
                  <select name="status"
                          class="status-select w-full p-3 rounded-xl border text-sm"
                          style="background: var(--soft); border-color: var(--border); color: var(--text);"
                          required>
                    <option value="">Select Status...</option>
                    <option value="done">Done</option>
                    <option value="did not attend">Did Not Attend</option>
                    <option value="cancelled">Cancelled</option>
                  </select>
                </div>

                <div id="statusCommentField" style="display:none;">
                  <label class="block text-sm font-semibold mb-2" style="color: var(--text);">Reason (Optional)</label>
                  <textarea name="admin_comment"
                            class="w-full p-3 rounded-xl border resize-vertical"
                            style="background: var(--soft); border-color: var(--border); color: var(--text);"
                            rows="3" maxlength="255" placeholder="e.g., Clinic is fully booked..."></textarea>
                  <p class="text-xs mt-1" style="color: var(--muted);">This will be shown to the client.</p>
                </div>
              </div>

              <div class="flex gap-3 pt-4 border-t" style="border-color: var(--border);">
                <button type="button" onclick="window.closeStatusModal()"
                        class="flex-1 py-2.5 px-4 rounded-xl font-medium text-sm"
                        style="background: var(--soft); color: var(--text); border: 1px solid var(--border);">
                  Cancel
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 px-4 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-medium transition-all shadow-sm hover:shadow-md text-sm">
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
