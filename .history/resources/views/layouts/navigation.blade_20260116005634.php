<!-- Notification Bell -->
<div
    x-data="{
        openNotif: false,
        items: [],
        unread: 0,

        loadNotifications() {
            fetch('/notifications')
                .then(res => res.json())
                .then(data => {
                    this.items = data.notifications || [];
                    this.unread = data.unread || 0;
                })
                .catch(() => {
                    this.items = [];
                    this.unread = 0;
                });
        },

        async markAllRead() {
            await fetch('/notifications/clear-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            });

            // Reload from backend (single source of truth)
            this.loadNotifications();
        },

        async clearOne(id, type) {
            await fetch('/notifications/clear', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id, type })
            });

            this.loadNotifications();
        }
    }"
    x-init="loadNotifications(); setInterval(loadNotifications, 15000);"
    class="relative"
>
    <!-- Bell Button -->
    <button @click="openNotif = !openNotif"
        class="relative p-2 text-gray-600 hover:text-gray-800 focus:outline-none rounded-full">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C8.67 6.165 8 7.388 8 9v5.159c0 .538-.214 1.055-.595 1.436L6 17h5"/>
        </svg>

        <span x-show="unread > 0"
            class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center"
            x-text="unread"></span>
    </button>

    <!-- Dropdown -->
    <div x-show="openNotif" @click.away="openNotif = false"
        class="absolute right-0 mt-2 w-96 bg-white shadow-xl border rounded-lg p-4 z-50 max-h-96 overflow-y-auto">

        <!-- Header -->
        <div class="flex justify-between items-center mb-3 border-b pb-2">
            <h3 class="font-semibold">
                Notifications
                <span x-show="unread > 0" class="text-red-600" x-text="'(' + unread + ')'"></span>
            </h3>

            <button x-show="unread > 0" @click="markAllRead"
                class="text-sm text-red-600 hover:underline">
                Mark All Read
            </button>
        </div>

        <!-- List -->
        <template x-for="item in items" :key="item.type + '_' + item.id">
            <div class="border rounded p-3 mb-2 bg-gray-50 relative">

                <!-- Title -->
                <p class="font-semibold text-sm" x-text="item.title"></p>

                <!-- Content -->
                <p class="text-sm text-gray-600" x-text="item.content"></p>

                <!-- Date -->
                <p class="text-xs text-gray-400 mt-1"
                    x-text="new Date(item.created_at).toLocaleString()"></p>

                <!-- Close -->
                <button @click="clearOne(item.id, item.type)"
                    class="absolute top-2 right-2 text-gray-400 hover:text-red-500">
                    ×
                </button>
            </div>
        </template>

        <!-- Empty -->
        <div x-show="items.length === 0"
            class="text-center text-gray-500 py-6">
            No new notifications
        </div>
    </div>
</div>
