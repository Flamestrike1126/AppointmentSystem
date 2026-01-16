<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-10 w-auto fill-current text-gray-600" />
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
            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-4">
                <!-- Notification Bell - PROFESSIONAL IMPLEMENTATION -->
                <div x-data="{
                    openNotif: false,
                    items: [],
                    unread: 0,
                    loading: false,
                    
                    init() {
                        this.loadNotifications();
                        setInterval(() => this.loadNotifications(), 20000);
                    },
                    
                    loadNotifications() {
                        this.loading = true;
                        fetch('/notifications')
                            .then(res => {
                                if (!res.ok) throw new Error('Failed to load');
                                return res.json();
                            })
                            .then(data => {
                                this.items = data.notifications || [];
                                this.unread = data.unread || 0;
                            })
                            .catch(() => {
                                this.items = [];
                                this.unread = 0;
                            })
                            .finally(() => {
                                this.loading = false;
                            });
                    },
                    
                    markAllRead() {
                        this.loading = true;
                        fetch('/notifications/clear-all', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(() => {
                            // Optimistic update + server sync
                            this.items = [];
                            this.unread = 0;
                            this.loadNotifications();
                        })
                        .catch(() => {
                            this.loadNotifications(); // Recover on error
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                    },
                    
                    clearOne(id) {
                        fetch(`/notifications/${id}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(() => {
                            this.items = this.items.filter(item => item.id !== id);
                            this.unread = Math.max(0, this.unread - 1);
                        });
                    }
                }" 
                x-init="" 
                class="relative">

                    <button 
                        @click="openNotif = !openNotif"
                        :disabled="loading"
                        class="relative p-2 text-gray-600 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        x-ref="bell">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C8.67 6.165 8 7.388 8 9v5.159c0 .538-.214 1.055-.595 1.436L6 17h5"/>
                        </svg>
                        <span 
                            x-show="unread > 0"
                            class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-lg transform scale-95"
                            x-text="unread"
                            @click.away="$refs.bell.focus()"></span>
                    </button>

                    <!-- Notification Dropdown -->
                    <div 
                        x-show="openNotif" 
                        @click.away="openNotif = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-96 bg-white shadow-2xl border border-gray-200 rounded-2xl p-4 z-50 max-h-96 overflow-y-auto ring-1 ring-black ring-opacity-5 backdrop-blur-sm">

                        <!-- Header -->
                        <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-100">
                            <div>
                                <h3 class="font-bold text-xl text-gray-900 leading-tight">Notifications</h3>
                                <span 
                                    x-show="unread > 0" 
                                    class="ml-2 bg-red-100 text-red-800 text-sm px-3 py-1 rounded-full font-semibold"
                                    x-text="'(' + unread + ' unread)'"></span>
                            </div>
                            <button 
                                x-show="unread > 0" 
                                @click="markAllRead()"
                                :disabled="loading"
                                class="px-4 py-2 bg-red-50 text-red-700 text-sm font-semibold rounded-xl hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Mark All Read
                            </button>
                        </div>

                        <!-- Loading State -->
                        <div x-show="loading && items.length === 0" class="text-center py-12 text-gray-500">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto mb-4"></div>
                            <p class="text-sm">Loading notifications...</p>
                        </div>

                        <!-- Notifications List -->
                        <template x-for="item in items" :key="item.id">
                            <div 
                                class="group border border-gray-200 rounded-xl p-5 mb-4 hover:shadow-lg hover:border-blue-300 hover:bg-gradient-to-r from-blue-50 to-indigo-50 transition-all duration-300 cursor-pointer"
                                @click="clearOne(item.id)">
                                <div class="flex items-start space-x-4">
                                    <!-- Icon & Type -->
                                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br rounded-xl flex items-center justify-center shadow-sm border">
                                        <template x-if="item.type === 'clinic_update'">
                                            <span class="text-2xl">📢</span>
                                        </template>
                                        <template x-if="item.type === 'schedule'">
                                            <span class="text-2xl">📅</span>
                                        </template>
                                        <template x-if="item.type === 'failed_schedule'">
                                            <span class="text-2xl">⚠️</span>
                                        </template>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center space-x-2">
                                                <template x-if="item.type === 'clinic_update'">
                                                    <span class="px-3 py-1 bg-orange-100 text-orange-800 text-xs font-bold rounded-full">Clinic Update</span>
                                                </template>
                                                <template x-if="item.type === 'schedule'">
                                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full" x-text="item.status ? item.status.charAt(0).toUpperCase() + item.status.slice(1) : 'Schedule'"></span>
                                                </template>
                                            </div>
                                        </div>
                                        
                                        <p class="font-semibold text-gray-900 text-base mb-1 leading-tight" x-text="item.title"></p>
                                        
                                        <template x-if="item.content">
                                            <p class="text-gray-600 text-sm mb-3 line-clamp-2" x-text="item.content"></p>
                                        </template>

                                        <!-- Date/Time -->
                                        <div class="flex items-center justify-between text-xs text-gray-500">
                                            <template x-if="item.type === 'schedule' && item.schedule_datetime">
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full font-medium text-xs">
                                                    <span x-text="'Appt: ' + new Date(item.schedule_datetime).toLocaleString('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit', hour12: true })"></span>
                                                </span>
                                            </template>
                                            <template x-else>
                                                <span x-text="'Posted ' + new Date(item.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })"></span>
                                            </template>
                                            <span class="text-gray-400 group-hover:text-red-500 font-bold text-lg opacity-0 group-hover:opacity-100 transition-all duration-200">×</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Empty State -->
                        <div x-show="items.length === 0 && !loading" class="text-center py-16 text-gray-500 border-2 border-dashed border-gray-200 rounded-2xl">
                            <div class="mx-auto w-20 h-20 bg-gradient-to-br from-emerald-100 to-blue-100 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                                <span class="text-3xl">🔔</span>
                            </div>
                            <h4 class="font-bold text-xl text-gray-900 mb-2">No new notifications</h4>
                            <p class="text-sm opacity-75">You're all caught up! Check back later for updates.</p>
                        </div>

                        <!-- Footer Actions -->
                        <div x-show="items.length > 0" class="mt-6 pt-5 border-t border-gray-100">
                            <button 
                                @click="markAllRead()"
                                :disabled="loading || unread === 0"
                                class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold py-3 px-6 rounded-xl hover:from-red-600 hover:to-red-700 focus:outline-none focus:ring-4 focus:ring-red-500 shadow-lg hover:shadow-xl transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m7-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 4h16"/>
                                </svg>
                                Clear All Notifications
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('user.eyewear')" :active="request()->routeIs('user.eyewear')">
                {{ __('Eyewear') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('my_appointments')" :active="request()->routeIs('appointments')">
                {{ __('Appointments') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                                          onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
