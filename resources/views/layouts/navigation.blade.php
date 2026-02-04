<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-indigo-600" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('user.eyewear')" :active="request()->routeIs('user.eyewear')">
                        {{ __('Eyewear') }}
                    </x-nav-link>
                    <x-nav-link :href="route('my_appointments')" :active="request()->routeIs('appointments')">
                        {{ __('Appointments') }}
                    </x-nav-link>
                    <x-nav-link :href="route('user.gallery')" :active="request()->routeIs('user.gallery')">
                        {{ __('My Gallery') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Right Side: Notification + Profile -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-3">
                
                {{-- NOTIFICATIONS --}}
                <div
                    class="relative"
                    x-data="{
                        openNotif: false,
                        items: [],
                        unread: 0,
                        loading: false,

                        init() {
                            this.loadNotifications();
                        },

                        loadNotifications() {
                            this.loading = true;
                            fetch('/notifications')
                                .then(res => res.json())
                                .then(data => {
                                    this.items = data.notifications ?? [];
                                    this.unread = data.unread ?? 0;
                                })
                                .catch(() => {})
                                .finally(() => this.loading = false);
                        },

                        clearOne(id) {
                            fetch('/notifications/read', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ id })
                            })
                            .then(() => {
                                this.items = this.items.map(n => (n.id === id ? { ...n, is_read: 1 } : n));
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
                        }
                    }"
                    x-init="init()"
                >
                    {{-- Bell Button --}}
                    <button
                        type="button"
                        @click="openNotif = !openNotif"
                        class="relative p-2 rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all duration-200 focus:outline-none"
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
                        class="absolute right-0 mt-3 w-80 sm:w-96 bg-white shadow-2xl border border-gray-100 rounded-2xl z-50 overflow-hidden ring-1 ring-black ring-opacity-5"
                        style="display:none"
                    >
                        <!-- Header -->
                        <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Notifications</h3>
                                <p x-show="unread > 0" class="text-[11px] text-gray-500 font-medium" x-text="'You have ' + unread + ' unread updates'"></p>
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
                                        @click="clearOne(item.id)"
                                        class="group relative flex items-start p-4 transition-all duration-200 cursor-pointer hover:bg-indigo-50/30"
                                        :class="(item.is_read ?? 0) == 1 ? 'opacity-60' : 'bg-white'"
                                    >
                                        <!-- Unread Dot Indicator -->
                                        <div x-show="(item.is_read ?? 0) == 0" class="absolute left-2 top-1/2 -translate-y-1/2 w-1.5 h-1.5 bg-indigo-600 rounded-full"></div>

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
                                            <p class="text-xs text-gray-500 line-clamp-2 mt-1 leading-relaxed" x-text="item.content"></p>
                                            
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
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition duration-150 ease-in-out">
                            <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold mr-2 border border-indigo-200">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden lg:block">{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-50">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Dashboard') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('user.eyewear')" :active="request()->routeIs('user.eyewear')">{{ __('Eyewear') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('my_appointments')" :active="request()->routeIs('appointments')">{{ __('Appointments') }}</x-responsive-nav-link>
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
</style>