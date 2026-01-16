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

                <!-- Notification Bell -->
<div x-data="{
        openNotif: false,
        items: [],
        unread: 0,
        cleared: [],  // ✅ FIXED: Always array

        loadNotifications() {
            console.log('🔄 Loading...');
            fetch('/notifications')
                .then(res => {
                    console.log('📡 Status:', res.status);
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    console.log('🔥 RAW notifications:', data.notifications);
                    
                    // ✅ SAFE FILTER - Check cleared is array
                    this.items = (data.notifications || [])
                        .filter(n => {
                            if (!Array.isArray(this.cleared)) return true;
                            return !this.cleared.includes(`${n.type}_${n.id}`);
                        })
                        .map(item => ({
                            ...item,
                            created_at: item.created_at || new Date().toISOString()
                        }));

                    this.unread = this.items.filter(n => n.is_read == 0).length;
                    console.log('✅ PROCESSED items:', this.items);
                })
                .catch(err => {
                    console.error('💥 ERROR:', err);
                    this.items = [];
                    this.unread = 0;
                });
        },

        markAllRead() {
            fetch('/notifications/clear-all', { 
                method: 'POST', 
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            });
            this.cleared = this.items.map(n => `${n.type}_${n.id}`);
            localStorage.setItem('cleared_notifications', JSON.stringify(this.cleared));
            this.items = [];
            this.unread = 0;
        },

        clearOne(id, type) {
            fetch('/notifications/clear', { 
                method: 'POST', 
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id, type: type })
            });
            if (!Array.isArray(this.cleared)) this.cleared = [];
            this.cleared.push(`${type}_${id}`);
            localStorage.setItem('cleared_notifications', JSON.stringify(this.cleared));
            this.items = this.items.filter(i => i.id !== id);
            this.unread = this.items.filter(n => n.is_read == 0).length;
        }
    }"
    x-init="loadNotifications(); setInterval(loadNotifications, 15000);"
    class="relative">

    
   


                    <button @click="openNotif = !openNotif"
                            class="relative p-2 text-gray-600 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C8.67 6.165 8 7.388 8 9v5.159c0 .538-.214 1.055-.595 1.436L6 17h5"/>
                        </svg>
                        <span x-show="unread > 0"
                              class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-lg"
                              x-text="unread"></span>
                    </button>

                    <!-- Notification Dropdown -->
                    <div x-show="openNotif" @click.away="openNotif"
                         class="absolute right-0 mt-2 w-96 bg-white shadow-2xl border border-gray-200 rounded-xl p-4 z-50 max-h-96 overflow-y-auto ring-1 ring-black ring-opacity-5">
                        
                        <!-- Header -->
                        <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100">
                            <h3 class="font-semibold text-lg text-gray-900">Notifications 
                                <span x-show="unread > 0" class="ml-1 bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold" x-text="'(' + unread + ')'"></span>
                            </h3>
                            <button x-show="unread > 0" @click="markAllRead()" 
                                    class="px-3 py-1 text-sm text-red-600 font-medium hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors">
                                Mark All Read
                            </button>
                        </div>

                        <!-- Notifications List -->
                        <template x-for="item in items" :key="item.id">
                            <div class="group border border-gray-200 rounded-lg p-4 mb-3 bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 hover:shadow-md transition-all duration-200 hover:border-blue-200">
                                <div class="flex justify-between items-start space-x-3">
                                    <div class="flex-1 min-w-0">
                                        <!-- Type Icon & Badge -->
                                        <div class="flex items-center space-x-2 mb-2">
                                            <!-- Clinic Update -->
                                            <template x-if="item.type === 'clinic_update'">
                                                <div class="flex items-center space-x-1">
                                                    <span class="text-orange-500 text-xl">📢</span>
                                                    <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs font-semibold rounded-full">Clinic Update</span>
                                                </div>
                                            </template>
                                            
                                            <!-- Schedule -->
                                            <template x-if="item.type === 'schedule'">
                                                <div class="flex items-center space-x-1">
                                                    <span class="text-blue-500 text-xl">📅</span>
                                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full" x-text="item.status ? item.status.charAt(0).toUpperCase() + item.status.slice(1) : 'Schedule'"></span>
                                                </div>
                                            </template>
                                            
                                            <!-- Failed Schedule -->
                                            <template x-if="item.type === 'failed_schedule'">
                                                <div class="flex items-center space-x-1">
                                                    <span class="text-red-500 text-xl">⚠️</span>
                                                    <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Failed Schedule</span>
                                                </div>
                                            </template>
                                        </div>

                                        <!-- Title -->
                                        <p class="font-semibold text-sm text-gray-900 mb-1 truncate" x-text="item.title"></p>
                                        
                                        <!-- Content -->
                                        <template x-if="item.content">
                                            <p class="text-sm text-gray-700 mb-2 line-clamp-2" x-text="item.content"></p>
                                        </template>

                                        <!-- ✅ FIXED DATE/TIME DISPLAY -->
                                        <div class="flex flex-wrap gap-2 text-xs text-gray-500">
                                            <!-- SCHEDULE APPOINTMENT DATE/TIME -->
                                            <template x-if="item.type === 'schedule' && item.schedule_datetime">
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full font-medium">
                                                    <span x-text="'Appt: ' + new Date(item.schedule_datetime).toLocaleString('en-US', { 
                                                        month: 'short', day: 'numeric', year: 'numeric',
                                                        hour: 'numeric', minute: '2-digit', hour12: true 
                                                    })"></span>
                                                </span>
                                            </template>
                                            
                                            <!-- NON-SCHEDULE "Posted" DATE -->
                                            <template x-else>
                                                <span x-text="'Posted: ' + new Date(item.created_at).toLocaleDateString('en-US', { 
                                                    month: 'short', day: 'numeric', year: 'numeric' 
                                                })"></span>
                                            </template>
                                        </div>

                                        <!-- Close Button -->
                                        <button @click="clearOne(item.id, item.type)" 
                                                class="text-gray-400 hover:text-red-500 text-xl font-bold p-1 rounded-full hover:bg-red-100 transition-all duration-200 opacity-0 group-hover:opacity-100 ml-2 -mt-1">
                                            ×
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Empty State -->
                        <div x-show="items.length === 0" class="text-center py-12 text-gray-500 border-2 border-dashed border-gray-200 rounded-lg">
                            <div class="text-4xl mb-3 mx-auto w-16 h-16 bg-gradient-to-br from-green-100 to-blue-100 rounded-2xl flex items-center justify-center">
                                🔔
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-1">No new notifications</h4>
                            <p class="text-sm">You're all caught up!</p>
                        </div>

                        <!-- Clear All Button -->
                        <div x-show="items.length > 0" class="mt-4 pt-3 border-t border-gray-100">
                            <button @click="markAllRead()"
                                    class="w-full flex items-center justify-center text-red-600 hover:text-red-700 text-sm font-medium py-2 px-4 hover:bg-red-50 rounded-lg transition-all duration-200 border border-red-200 hover:border-red-300">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd"/>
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
