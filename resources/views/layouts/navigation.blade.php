<nav x-data="{ open: false }" class="topbar-wrap sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="topbar-shell mx-auto px-2 sm:px-3 lg:px-4">
        <div class="topbar-strip h-[64px] px-4 sm:px-5">
            <!-- Logo -->
            <div class="topbar-left topbar-logo shrink-0 flex items-center min-w-0">
                <a href="{{ route('dashboard') }}" wire:navigate class="topbar-logo-link" aria-label="Go to dashboard">
                    <img src="{{ asset('charina-logo.jpg') }}" alt="Charina Logo" class="topbar-logo-img" />
                    <span class="topbar-brand hidden md:flex">
                        <span class="topbar-brand-name">Charina</span>
                        <span class="topbar-brand-sub">Optical Clinic</span>
                    </span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="topbar-center topbar-links hidden sm:flex sm:items-center sm:gap-1">
                <x-nav-link wire:navigate :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <svg class="topbar-link-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10.5L12 3l9 7.5M5 9.5V20h14V9.5M9 20v-5h6v5"/>
                    </svg>
                    <span>{{ __('Dashboard') }}</span>
                </x-nav-link>
                <x-nav-link wire:navigate :href="route('user.eyewear')" :active="request()->routeIs('user.eyewear')">
                    <svg class="topbar-link-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.5 12c1.5-4 5.1-6.5 9.5-6.5S20 8 21.5 12c-1.5 4-5.1 6.5-9.5 6.5S4 16 2.5 12z"/>
                        <circle cx="12" cy="12" r="2.2" stroke-width="2"/>
                    </svg>
                    <span>{{ __('Eyewear') }}</span>
                </x-nav-link>
                <x-nav-link wire:navigate :href="route('my_appointments')" :active="request()->routeIs('my_appointments*')">
                    <svg class="topbar-link-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 6h14a1 1 0 011 1v12a2 2 0 01-2 2H6a2 2 0 01-2-2V7a1 1 0 011-1z"/>
                    </svg>
                    <span>{{ __('Appointments') }}</span>
                </x-nav-link>
                <x-nav-link wire:navigate :href="route('user.gallery')" :active="request()->routeIs('user.gallery')">
                    <svg class="topbar-link-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16v12H4V6zm0 9l4-4 3 3 3-3 6 6"/>
                    </svg>
                    <span>{{ __('Gallery') }}</span>
                </x-nav-link>
                <x-nav-link wire:navigate :href="route('user.about')" :active="request()->routeIs('user.about')">
                    <svg class="topbar-link-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8h.01M11 12h1v4h1m-8 4h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ __('About Us') }}</span>
                </x-nav-link>
            </div>

            <!-- Right Side: Notification + Profile -->
            <div class="topbar-actions flex items-center space-x-4 sm:space-x-5 shrink-0">
                
                {{-- NOTIFICATIONS --}}
                <div
                    class="relative"
                    x-data="{
                        openNotif: false,
                        items: [],
                        unread: 0,
                        loading: false,
                        pollTimer: null,
                        visibilityHandler: null,

                        init() {
                            this.loadNotifications();
                            this.pollTimer = setInterval(() => this.loadNotifications(), 5000);
                            this.visibilityHandler = () => {
                                if (document.visibilityState === 'visible') {
                                    this.loadNotifications();
                                }
                            };
                            document.addEventListener('visibilitychange', this.visibilityHandler);
                        },

                        loadNotifications() {
                            this.loading = true;
                            fetch('/notifications')
                                .then(res => res.json())
                                .then(data => {
                                    this.items = data.notifications ?? [];
                                    const serverUnread = Number(data.unread);
                                    this.unread = Number.isFinite(serverUnread)
                                        ? serverUnread
                                        : this.items.filter(n => (n.is_read ?? 0) == 0).length;
                                })
                                .catch(() => {})
                                .finally(() => this.loading = false);
                        },

                        clearOne(item) {
                            const id = item?.id;
                            const type = item?.type;
                            if (!id || !type) return;

                            fetch('/notifications/read', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ id, type })
                            })
                            .then(() => {
                                const targetKey = item.key ?? (item.type + '-' + item.id);
                                this.items = this.items.map(n =>
                                    ((n.key ?? (n.type + '-' + n.id)) === targetKey)
                                        ? { ...n, is_read: 1 }
                                        : n
                                );
                                this.unread = this.items.filter(n => (n.is_read ?? 0) == 0).length;
                            })
                            .catch(() => {});
                        },

                        dismissOne(item) {
                            fetch('/notifications/dismiss', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ id: item.id, type: item.type })
                            })
                            .then(() => {
                                this.items = this.items.filter(n =>
                                    (n.key ?? (n.type + '-' + n.id)) !== (item.key ?? (item.type + '-' + item.id))
                                );
                                this.unread = this.items.filter(n => (n.is_read ?? 0) == 0).length;
                            })
                            .catch(() => {});
                        },

                        markAllRead() {
                            if(this.unread === 0) return;
                            this.loading = true;
                            fetch('/notifications/clear-all', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                            })
                            .then(() => this.loadNotifications())
                            .catch(() => {})
                            .finally(() => this.loading = false);
                        },

                        destroy() {
                            if (this.pollTimer) {
                                clearInterval(this.pollTimer);
                            }
                            if (this.visibilityHandler) {
                                document.removeEventListener('visibilitychange', this.visibilityHandler);
                            }
                        }
                    }"
                    x-init="init()"
                >
                    {{-- Bell Button --}}
                    <button
                        type="button"
                        @click="openNotif = !openNotif; if (openNotif) { loadNotifications(); }"
                        class="topbar-icon-btn relative p-2 rounded-full transition-all duration-200 focus:outline-none"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9"/>
                        </svg>

                        {{-- Badge --}}
                        <span
                            x-show="unread > 0"
                            class="absolute top-2 right-2 flex h-2.5 w-2.5"
                        >
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-600"></span>
                        </span>
                    </button>

                    {{-- Dropdown --}}
                    <div
                        x-show="openNotif"
                        @click.outside="openNotif = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        class="absolute right-0 mt-3 w-[26rem] sm:w-[34rem] max-w-[calc(100vw-1rem)] bg-white shadow-2xl border border-gray-100 rounded-2xl z-50 overflow-hidden ring-1 ring-black ring-opacity-5"
                        style="display:none"
                    >
                        <!-- Header -->
                        <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Notifications</h3>
                                <p
                                    x-show="items.length > 0"
                                    class="text-[11px] text-gray-500 font-medium"
                                    x-text="unread + ' unread of ' + items.length + ' total'"
                                ></p>
                            </div>
                            <button 
                                @click="markAllRead()" 
                                x-show="unread > 0"
                                class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition-colors"
                            >
                                Mark all as read
                            </button>
                        </div>

                        <!-- Content Area -->
                        <div class="max-h-[420px] overflow-y-auto custom-scrollbar">
                            <!-- Loading State -->
                            <div x-show="loading && items.length === 0" class="p-10 text-center">
                                <div class="inline-block animate-spin rounded-full h-6 w-6 border-2 border-indigo-600 border-t-transparent"></div>
                            </div>

                            <!-- List -->
                            <div class="divide-y divide-gray-50">
                                <template x-for="item in items" :key="item.key ?? (item.type + '-' + item.id)">
                                    <div
                                        @click="clearOne(item)"
                                        class="group relative flex items-start p-4 transition-all duration-200 cursor-pointer hover:bg-indigo-50/30"
                                        :class="(item.is_read ?? 0) == 1 ? 'opacity-60' : 'bg-white'"
                                    >
                                        <!-- Icon Container -->
                                        <div class="flex-shrink-0 mr-4 ml-1">
                                            <div 
                                                class="w-10 h-10 rounded-xl flex items-center justify-center border shadow-sm"
                                                :class="{
                                                    'bg-orange-50 border-orange-100 text-orange-600': item.type === 'clinic_update',
                                                    'bg-blue-50 border-blue-100 text-blue-600': item.type === 'schedule',
                                                    'bg-rose-50 border-rose-100 text-rose-600': item.type === 'failed_schedule'
                                                }"
                                            >
                                                <template x-if="item.type === 'clinic_update'">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.167H3.38a1.345 1.345 0 01-1.35-1.35V9.168a1.345 1.345 0 011.35-1.35h.454l2.147-6.167A1.76 1.76 0 0111 5.882z"></path></svg>
                                                </template>
                                                <template x-if="item.type === 'schedule'">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </template>
                                                <template x-if="item.type === 'failed_schedule'">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                </template>
                                            </div>
                                        </div>

                                        <!-- Text Content -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <p 
                                                    class="text-sm text-gray-900 truncate pr-4" 
                                                    :class="(item.is_read ?? 0) == 0 ? 'font-bold' : 'font-medium'"
                                                    x-text="item.title"
                                                ></p>
                                                <button @click.stop="dismissOne(item)" class="text-gray-400 hover:text-red-500 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1 leading-relaxed whitespace-normal break-words" x-text="item.content"></p>
                                            
                                            <div class="mt-2 flex items-center">
                                                <div class="flex items-center text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    <template x-if="item.type === 'schedule' && item.schedule_datetime">
                                                        <span x-text="new Date(item.schedule_datetime).toLocaleString('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' })"></span>
                                                    </template>
                                                    <template x-else>
                                                        <span x-text="new Date(item.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })"></span>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Empty State -->
                            <div x-show="items.length === 0 && !loading" class="py-16 px-6 text-center">
                                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 4-8-4"></path></svg>
                                </div>
                                <h4 class="text-sm font-bold text-gray-900">All caught up!</h4>
                                <p class="text-xs text-gray-500 mt-1">No new notifications to show right now.</p>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div x-show="items.length > 0" class="p-3 border-t border-gray-50 bg-gray-50/30 text-center">
                             <button @click="openNotif = false" class="text-xs font-bold text-gray-500 hover:text-gray-700">Close Panel</button>
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="block shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="topbar-profile-btn flex items-center focus:outline-none transition duration-150 ease-in-out">
                            <div class="topbar-avatar h-10 w-10 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <div class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                </div>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white/80 hover:text-white hover:bg-white/10 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden topbar-mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link wire:navigate :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Dashboard') }}</x-responsive-nav-link>
            <x-responsive-nav-link wire:navigate :href="route('user.eyewear')" :active="request()->routeIs('user.eyewear')">{{ __('Eyewear') }}</x-responsive-nav-link>
            <x-responsive-nav-link wire:navigate :href="route('my_appointments')" :active="request()->routeIs('my_appointments*')">{{ __('Appointments') }}</x-responsive-nav-link>
            <x-responsive-nav-link wire:navigate :href="route('user.gallery')" :active="request()->routeIs('user.gallery')">{{ __('Gallery') }}</x-responsive-nav-link>
            <x-responsive-nav-link wire:navigate :href="route('user.about')" :active="request()->routeIs('user.about')">{{ __('About Us') }}</x-responsive-nav-link>
        </div>
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    .topbar-wrap {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        padding: 10px 0 8px;
        background: linear-gradient(180deg, #f3f7fb 0%, #eaf2f9 100%) !important;
        border-bottom: 0 !important;
        box-shadow: none !important;
        font-family: "Manrope", system-ui, -apple-system, "Segoe UI", Arial, sans-serif !important;
    }

    .topbar-shell {
        background: transparent;
        border: 0;
        border-radius: 0;
        box-shadow: none;
        max-width: 1680px;
    }

    .topbar-strip {
        margin: 0;
        border-radius: 0;
        height: 64px !important;
        background: transparent;
        border: 0;
        box-shadow: none;
        backdrop-filter: none;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        column-gap: 12px;
        min-height: 4rem;
    }

    .topbar-left {
        justify-self: start;
    }

    .topbar-center {
        justify-self: center;
    }

    .topbar-actions {
        justify-self: end;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid #d8e3ef;
        border-radius: 999px;
        padding: 0.24rem 0.42rem;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        backdrop-filter: blur(6px);
    }

    .topbar-logo-link {
        display: inline-flex;
        align-items: center;
        gap: 0.78rem;
        padding: 0.22rem 0.28rem;
        text-decoration: none;
    }

    .topbar-logo-img {
        display: block;
        height: 2.7rem;
        width: auto;
        object-fit: contain;
        filter: saturate(1.05) contrast(1.02);
    }

    .topbar-brand {
        flex-direction: column;
        line-height: 1.05;
        white-space: nowrap;
    }

    .topbar-brand-name {
        font-size: 1.06rem;
        font-weight: 800;
        color: #1f2a37;
        letter-spacing: 0.015em;
    }

    .topbar-brand-sub {
        margin-top: 0.14rem;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.11em;
        color: #385776;
    }

    .topbar-links {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid #d8e3ef;
        border-radius: 999px;
        padding: 0.24rem 0.42rem;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        backdrop-filter: blur(6px);
    }

    .topbar-links a {
        border: 0 !important;
        padding: 0.46rem 0.9rem !important;
        border-radius: 999px !important;
        color: #1f2a37 !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        letter-spacing: 0 !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
        min-width: 7.9rem;
        justify-content: center;
    }

    .topbar-link-icon {
        width: 0.92rem;
        height: 0.92rem;
        margin-right: 0.42rem;
        opacity: 0.95;
        flex: 0 0 auto;
    }

    .topbar-links a:hover {
        color: #0f172a !important;
        background: #edf4fb !important;
    }

    .topbar-links a.border-indigo-400,
    .topbar-links a.text-gray-900 {
        color: #fff !important;
        background: linear-gradient(180deg, #0ea5a4 0%, #0284c7 100%) !important;
        box-shadow: 0 6px 13px rgba(2, 132, 199, 0.3);
    }

    .topbar-profile-btn {
        border-radius: 999px;
        padding: 0;
        background: transparent;
        border: 0;
        box-shadow: none;
    }

    .topbar-avatar {
        background: #f2a146;
        box-shadow: 0 2px 7px rgba(154, 92, 29, 0.34);
        font-size: 0.94rem;
        color: #ffffff !important;
    }

    .topbar-icon-btn {
        background: transparent;
        border: 0;
        color: #1f2a37;
        width: 2.35rem;
        height: 2.35rem;
    }

    .topbar-icon-btn:hover {
        background: #edf4fb;
        color: #0f172a;
    }

    .topbar-icon-btn .relative.inline-flex.rounded-full.h-2\.5.w-2\.5.bg-red-600 {
        box-shadow: 0 0 0 2px #ffffff;
    }

    .topbar-icon-btn svg {
        color: currentColor !important;
        stroke: currentColor;
    }

    .topbar-mobile-menu {
        margin: 6px 0 0;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.86);
    }

    /* Custom thin scrollbar for a cleaner dropdown look */
    .custom-scrollbar::-webkit-scrollbar {
        width: 5px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }

    @media (max-width: 640px) {
        .topbar-wrap {
            padding-top: 8px;
            padding-bottom: 6px;
        }

        .topbar-strip {
            margin: 0;
            height: 58px !important;
            border-radius: 0;
            grid-template-columns: 1fr auto;
        }

        .topbar-center {
            display: none !important;
        }

        .topbar-logo-link {
            padding-right: 0.08rem;
        }

        .topbar-logo-img {
            height: 2.2rem;
        }

        .topbar-actions {
            padding: 0.18rem 0.3rem;
        }
    }
</style>
