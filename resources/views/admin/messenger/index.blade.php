@extends('admin.layouts.app')

@section('title', 'Admin Messenger')

@section('content')
<div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    @if (session('success'))
        <div class="mx-4 sm:mx-6 mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mx-4 sm:mx-6 mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex items-center justify-between px-4 sm:px-6 py-3 border-b border-slate-200 bg-slate-50/70">
        <div>
            <h2 class="text-base font-bold text-slate-900">Messenger</h2>
            <p class="text-xs text-slate-500">Manage user conversations in one place</p>
        </div>
        <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-600">
            {{ $users->count() }} users
        </span>
    </div>

    <div id="messengerRoot"
         data-has-selected="{{ $selectedUserId ? '1' : '0' }}"
         class="flex h-[calc(100dvh-11.5rem)] min-h-[420px] sm:h-[78vh] sm:min-h-[560px] max-h-[840px] flex-col lg:flex-row">

        <aside id="conversationPane" class="w-full lg:w-[340px] shrink-0 border-b lg:border-b-0 lg:border-r border-slate-200 bg-slate-50/70 flex flex-col">
            <div class="px-4 py-3 border-b border-slate-200 bg-white/90">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Conversations</h3>
                    <span class="text-xs text-slate-500">{{ $users->count() }}</span>
                </div>

                <div class="mt-3 relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.6-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input
                        id="userSearch"
                        type="text"
                        placeholder="Search users..."
                        class="w-full rounded-xl border border-slate-200 bg-white py-2 pl-9 pr-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-300"
                    />
                </div>
            </div>

            <div id="userList" class="flex-1 overflow-y-auto">
                @forelse ($users as $user)
                    @php
                        $isActive = ((int)$selectedUserId === (int)$user->id);
                        $count = (int) ($unreadCounts[$user->id] ?? 0);
                    @endphp

                    <a href="{{ route('admin.messenger.index', ['user' => $user->id]) }}"
                       data-name="{{ strtolower($user->name) }}"
                       data-user-id="{{ (int) $user->id }}"
                       class="group flex items-center gap-3 px-4 py-3 border-b border-slate-100 transition {{ $isActive ? 'bg-indigo-50/60' : 'hover:bg-white' }}">

                        <div class="h-10 w-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <p class="truncate text-sm {{ $isActive ? 'font-semibold text-slate-900' : 'font-medium text-slate-800' }}">
                                        {{ $user->name }}
                                    </p>
                                    @if($user->isChatBlocked())
                                        <span class="shrink-0 inline-flex items-center rounded-full bg-rose-100 text-rose-700 px-2 py-0.5 text-[10px] font-semibold">
                                            blocked
                                        </span>
                                    @endif
                                </div>

                                @if($count > 0)
                                    <span class="inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 text-[11px] font-semibold rounded-full bg-rose-600 text-white">
                                        {{ $count > 99 ? '99+' : $count }}
                                    </span>
                                @endif
                            </div>
                            <p class="truncate text-xs text-slate-500">
                                {{ $user->isChatBlocked() ? 'Chat blocked' : 'Tap to open chat' }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">No users yet.</div>
                @endforelse
            </div>
        </aside>

        <section id="chatPane" class="{{ $selectedUserId ? 'flex' : 'hidden lg:flex' }} min-w-0 min-h-0 flex-1 flex-col bg-white">
            <div class="px-4 sm:px-5 py-3 border-b border-slate-200 bg-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <button id="mobileBackToList"
                            type="button"
                            class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50"
                            aria-label="Back to conversation list">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        @if ($selectedUserId)
                            <p class="font-semibold text-slate-900 truncate">
                                {{ $selectedUser?->name ?? 'User' }}
                            </p>
                            <p class="text-xs -mt-0.5 {{ $selectedUser?->isChatBlocked() ? 'text-rose-600' : 'text-slate-500' }}">
                                {{ $selectedUser?->isChatBlocked() ? 'User is blocked from sending messages' : 'Admin support conversation' }}
                            </p>
                        @else
                            <p class="font-semibold text-slate-700">Select a conversation</p>
                            <p class="text-xs text-slate-500 -mt-0.5">Choose a user from the list</p>
                        @endif
                    </div>
                </div>

                @if ($selectedUserId)
                    <div class="flex items-center gap-2">
                        <button id="toggleBotBtn"
                                type="button"
                                class="text-xs sm:text-sm px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 transition">
                            Show Bot Messages
                        </button>

                        @if ($selectedUser)
                            @if ($selectedUser->isChatBlocked())
                                <form method="POST"
                                      action="{{ route('admin.messenger.unblock', $selectedUser->id) }}"
                                      onsubmit="return confirm('Unblock this user for messaging?');">
                                    @csrf
                                    <button type="submit"
                                            class="text-xs sm:text-sm px-3 py-2 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">
                                        Unblock Chat
                                    </button>
                                </form>
                            @else
                                <form method="POST"
                                      action="{{ route('admin.messenger.block', $selectedUser->id) }}"
                                      onsubmit="return confirm('Block this user from sending messages?');">
                                    @csrf
                                    <button type="submit"
                                            class="text-xs sm:text-sm px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 transition">
                                        Block Chat
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                @endif
            </div>

            <div id="messagesContainer" class="min-h-0 flex-1 overflow-y-auto px-4 sm:px-5 py-4 bg-gradient-to-b from-slate-50 to-white">
                @if (!$selectedUserId)
                    <div class="h-full flex items-center justify-center">
                        <div class="text-center max-w-sm">
                            <div class="mx-auto h-12 w-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.8L3 20l1.2-3.6A7.6 7.6 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <p class="mt-3 text-sm font-semibold text-slate-800">No conversation selected</p>
                            <p class="text-xs text-slate-500 mt-1">Pick a user to view messages.</p>
                        </div>
                    </div>
                @else
                    <div id="messageList" class="space-y-3" data-last-id="{{ (int) ($messages->last()->id ?? 0) }}">
                        @forelse ($messages as $msg)
                            @php $isBot = ($msg->sender_role === 'bot'); @endphp

                            <div class="{{ $isBot ? 'bot-message' : '' }}" data-message-id="{{ $msg->id }}">
                                @if ($msg->sender_role === 'admin')
                                    <div class="flex justify-end">
                                        <div class="max-w-[88%] sm:max-w-[78%] rounded-2xl rounded-br-md bg-indigo-600 text-white px-4 py-2.5 shadow-sm">
                                            @if(!empty($msg->image_path))
                                                <img src="{{ asset(ltrim($msg->image_path, '/')) }}" alt="Chat attachment" data-chat-image class="mb-2 max-h-56 w-auto rounded-xl border border-indigo-300/40 object-contain bg-white/10 cursor-zoom-in">
                                            @endif
                                            @if(!empty($msg->message))
                                                <div class="text-sm leading-relaxed whitespace-pre-wrap break-words">{{ $msg->message }}</div>
                                            @endif
                                            <div class="text-[11px] text-indigo-200 mt-1 text-right">
                                                {{ $msg->created_at->format('h:i A') }}
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($msg->sender_role === 'bot')
                                    <div class="flex justify-start gap-2">
                                        <div class="h-8 w-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-semibold mt-1">B</div>

                                        <div class="max-w-[88%] sm:max-w-[78%] rounded-2xl rounded-tl-md bg-amber-50 border border-amber-200 px-4 py-2.5 shadow-sm">
                                            <div class="text-xs font-semibold text-amber-800">Dra. Charina Bot</div>
                                            @if(!empty($msg->image_path))
                                                <img src="{{ asset(ltrim($msg->image_path, '/')) }}" alt="Bot attachment" data-chat-image class="mt-1 mb-2 max-h-56 w-auto rounded-xl border border-amber-200 object-contain bg-white cursor-zoom-in">
                                            @endif
                                            @if(!empty($msg->message))
                                                <div class="text-sm mt-1 leading-relaxed whitespace-pre-wrap break-words text-slate-800">{{ $msg->message }}</div>
                                            @endif
                                            <div class="text-[11px] text-slate-400 mt-1">{{ $msg->created_at->format('h:i A') }}</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex justify-start gap-2">
                                        <div class="h-8 w-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-semibold mt-1">
                                            {{ strtoupper(mb_substr(optional($msg->sender)->name ?? 'U', 0, 1)) }}
                                        </div>

                                        <div class="max-w-[88%] sm:max-w-[78%] rounded-2xl rounded-tl-md bg-white border border-slate-200 px-4 py-2.5 shadow-sm">
                                            <div class="text-xs font-semibold text-slate-700">{{ optional($msg->sender)->name ?? 'User' }}</div>
                                            @if(!empty($msg->image_path))
                                                <img src="{{ asset(ltrim($msg->image_path, '/')) }}" alt="User attachment" data-chat-image class="mt-1 mb-2 max-h-56 w-auto rounded-xl border border-slate-200 object-contain bg-slate-50 cursor-zoom-in">
                                            @endif
                                            @if(!empty($msg->message))
                                                <div class="text-sm mt-1 leading-relaxed whitespace-pre-wrap break-words text-slate-800">{{ $msg->message }}</div>
                                            @endif
                                            <div class="text-[11px] text-slate-400 mt-1">{{ $msg->created_at->format('h:i A') }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div id="noMessagesHint" class="text-center text-slate-400 py-16">No messages yet</div>
                        @endforelse
                    </div>
                @endif
            </div>

            @if ($selectedUserId)
            <form id="sendMessageForm"
                  class="sticky bottom-0 z-10 px-4 sm:px-5 py-3 border-t border-slate-200 bg-white"
                  data-user="{{ $selectedUserId }}">
                @csrf

                <div class="flex items-end gap-2">
                    <input
                        id="messageInput"
                        type="text"
                        name="message"
                        class="flex-1 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300"
                        placeholder="Type your message..."
                        required
                        autocomplete="off"
                    />

                    <button
                        id="sendButton"
                        type="submit"
                        class="rounded-2xl bg-indigo-600 text-white px-5 py-3 text-sm font-semibold hover:bg-indigo-700 active:scale-[0.99] transition">
                        Send
                    </button>
                </div>
            </form>
            @endif
        </section>
    </div>
</div>

<div id="chatImageModal" class="fixed inset-0 z-[120] hidden items-center justify-center bg-slate-900/75 p-4">
    <div class="relative max-w-5xl w-full flex items-center justify-center">
        <button id="chatImageModalClose"
                type="button"
                class="absolute right-0 top-0 -mt-10 rounded-lg bg-white/90 px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-white">
            Close
        </button>
        <img id="chatImageModalImg" src="" alt="Attachment preview" class="max-h-[85vh] w-auto max-w-full rounded-xl border border-slate-200 bg-white shadow-2xl">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectedUserId = Number(@json((int) ($selectedUserId ?? 0)));
    const selectedUserName = @json($selectedUser?->name ?? 'User');
    const selectedMessagesUrl = @json($selectedUserId ? route('admin.messenger.messages', ['user' => $selectedUserId]) : null);

    const userSearch = document.getElementById('userSearch');
    const userList = document.getElementById('userList');
    const userLinks = document.querySelectorAll('#userList a[data-name]');
    const messagesContainer = document.getElementById('messagesContainer');
    const messageList = document.getElementById('messageList');
    const toggleBotBtn = document.getElementById('toggleBotBtn');
    const form = document.getElementById('sendMessageForm');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');

    const messengerRoot = document.getElementById('messengerRoot');
    const conversationPane = document.getElementById('conversationPane');
    const chatPane = document.getElementById('chatPane');
    const mobileBackToList = document.getElementById('mobileBackToList');
    const chatImageModal = document.getElementById('chatImageModal');
    const chatImageModalImg = document.getElementById('chatImageModalImg');
    const chatImageModalClose = document.getElementById('chatImageModalClose');

    let botVisible = false;
    let pollTimer = null;
    let lastMessageId = Number(messageList?.dataset.lastId || 0);

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatTime(isoValue, fallback = '') {
        if (fallback) return fallback;
        if (!isoValue) return '';
        const dt = new Date(isoValue);
        if (Number.isNaN(dt.getTime())) return '';
        return dt.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function scrollToBottom() {
        if (!messagesContainer) return;
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function applyBotVisibility() {
        document.querySelectorAll('#messageList .bot-message').forEach((el) => {
            el.style.display = botVisible ? '' : 'none';
        });
        if (toggleBotBtn) {
            toggleBotBtn.textContent = botVisible ? 'Hide Bot Messages' : 'Show Bot Messages';
        }
    }

    function buildMessageHtml(msg) {
        const role = msg?.sender_role || 'user';
        const text = escapeHtml(msg?.message || '');
        const imageSrc = escapeHtml(msg?.image_path || '');
        const imageHtml = imageSrc
            ? `<img src="${imageSrc}" alt="Chat attachment" data-chat-image class="mt-1 mb-2 max-h-56 w-auto rounded-xl object-contain border border-slate-200 bg-white cursor-zoom-in">`
            : '';
        const timeText = escapeHtml(formatTime(msg?.created_at, msg?.time || ''));
        const senderName = escapeHtml(msg?.sender_name || selectedUserName || 'User');
        const initial = escapeHtml((senderName[0] || 'U').toUpperCase());
        const idAttr = `data-message-id="${Number(msg?.id || 0)}"`;

        if (role === 'admin') {
            return `
                <div ${idAttr}>
                    <div class="flex justify-end">
                        <div class="max-w-[88%] sm:max-w-[78%] rounded-2xl rounded-br-md bg-indigo-600 text-white px-4 py-2.5 shadow-sm">
                            ${imageHtml}
                            ${text ? `<div class="text-sm leading-relaxed whitespace-pre-wrap break-words">${text}</div>` : ''}
                            <div class="text-[11px] text-indigo-200 mt-1 text-right">${timeText}</div>
                        </div>
                    </div>
                </div>
            `;
        }

        if (role === 'bot') {
            return `
                <div class="bot-message" ${idAttr}>
                    <div class="flex justify-start gap-2">
                        <div class="h-8 w-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-semibold mt-1">B</div>
                        <div class="max-w-[88%] sm:max-w-[78%] rounded-2xl rounded-tl-md bg-amber-50 border border-amber-200 px-4 py-2.5 shadow-sm">
                            <div class="text-xs font-semibold text-amber-800">Dra. Charina Bot</div>
                            ${imageHtml}
                            ${text ? `<div class="text-sm mt-1 leading-relaxed whitespace-pre-wrap break-words text-slate-800">${text}</div>` : ''}
                            <div class="text-[11px] text-slate-400 mt-1">${timeText}</div>
                        </div>
                    </div>
                </div>
            `;
        }

        return `
            <div ${idAttr}>
                <div class="flex justify-start gap-2">
                    <div class="h-8 w-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-semibold mt-1">${initial}</div>
                    <div class="max-w-[88%] sm:max-w-[78%] rounded-2xl rounded-tl-md bg-white border border-slate-200 px-4 py-2.5 shadow-sm">
                        <div class="text-xs font-semibold text-slate-700">${senderName}</div>
                        ${imageHtml}
                        ${text ? `<div class="text-sm mt-1 leading-relaxed whitespace-pre-wrap break-words text-slate-800">${text}</div>` : ''}
                        <div class="text-[11px] text-slate-400 mt-1">${timeText}</div>
                    </div>
                </div>
            </div>
        `;
    }

    function appendMessage(msg) {
        if (!messageList || !msg) return;

        const messageId = Number(msg.id || 0);
        if (messageId > 0 && messageList.querySelector(`[data-message-id="${messageId}"]`)) {
            return;
        }

        const emptyHint = document.getElementById('noMessagesHint');
        if (emptyHint) emptyHint.remove();

        const holder = document.createElement('div');
        holder.innerHTML = buildMessageHtml(msg).trim();
        const node = holder.firstElementChild;
        if (!node) return;

        messageList.appendChild(node);
        if (messageId > lastMessageId) {
            lastMessageId = messageId;
            messageList.dataset.lastId = String(lastMessageId);
        }

        applyBotVisibility();
        scrollToBottom();
        bumpUserToTop(selectedUserId);
    }

    function bumpUserToTop(userId) {
        if (!userList || !userId) return;
        const row = userList.querySelector(`a[data-user-id="${userId}"]`);
        if (!row || !row.parentElement) return;
        if (row.parentElement.firstElementChild === row) return;
        row.parentElement.insertBefore(row, row.parentElement.firstElementChild);
    }

    async function fetchLatestMessages() {
        if (!selectedMessagesUrl || !messageList) return;

        try {
            const url = `${selectedMessagesUrl}?last_id=${encodeURIComponent(lastMessageId)}&t=${Date.now()}`;
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache',
                },
                cache: 'no-store',
            });

            if (!response.ok) return;
            const data = await response.json();
            const messages = Array.isArray(data.messages) ? data.messages : [];
            messages.forEach((msg) => appendMessage(msg));
        } catch (error) {
            // Keep UI stable during temporary network issues.
        }
    }

    if (userSearch) {
        userSearch.addEventListener('input', function() {
            const q = this.value.toLowerCase().trim();
            userLinks.forEach((el) => {
                el.style.display = (el.dataset.name || '').includes(q) ? '' : 'none';
            });
        });
    }

    applyBotVisibility();
    scrollToBottom();

    toggleBotBtn?.addEventListener('click', function() {
        botVisible = !botVisible;
        applyBotVisibility();
    });

    if (form && messageInput && sendButton) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            const userId = form.dataset.user;
            if (!message) return;

            sendButton.disabled = true;
            sendButton.textContent = 'Sending...';
            messageInput.disabled = true;

            try {
                const response = await fetch(`/admin/messenger/${userId}/send`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();

                if (data.success) {
                    messageInput.value = '';
                    if (data.adminMessage) {
                        appendMessage(data.adminMessage);
                    }
                    fetchLatestMessages();
                } else {
                    alert(data.error || 'Failed to send message');
                }
            } catch (error) {
                console.error(error);
                alert('Network error. Please try again.');
            } finally {
                sendButton.disabled = false;
                sendButton.textContent = 'Send';
                messageInput.disabled = false;
                messageInput.focus();
            }
        });
    }

    function isMobile() {
        return window.matchMedia('(max-width: 1023.98px)').matches;
    }

    function showListPane() {
        if (!conversationPane || !chatPane) return;
        conversationPane.classList.remove('hidden');
        chatPane.classList.add('hidden');
    }

    function showChatPane() {
        if (!conversationPane || !chatPane) return;
        conversationPane.classList.add('hidden');
        chatPane.classList.remove('hidden');
        chatPane.classList.add('flex');
    }

    function syncPanes() {
        if (!messengerRoot || !conversationPane || !chatPane) return;

        if (!isMobile()) {
            conversationPane.classList.remove('hidden');
            chatPane.classList.remove('hidden');
            chatPane.classList.add('flex');
            return;
        }

        const hasSelected = messengerRoot.dataset.hasSelected === '1';
        if (hasSelected) showChatPane();
        else showListPane();
    }

    mobileBackToList?.addEventListener('click', function() {
        if (!isMobile()) return;
        showListPane();
    });

    window.addEventListener('resize', syncPanes);
    syncPanes();

    if (selectedMessagesUrl && messageList) {
        pollTimer = setInterval(fetchLatestMessages, 3000);
        window.addEventListener('focus', fetchLatestMessages);
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                fetchLatestMessages();
            }
        });
    }

    function openImageModal(src) {
        if (!chatImageModal || !chatImageModalImg || !src) return;
        chatImageModalImg.src = src;
        chatImageModal.classList.remove('hidden');
        chatImageModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeImageModal() {
        if (!chatImageModal || !chatImageModalImg) return;
        chatImageModal.classList.add('hidden');
        chatImageModal.classList.remove('flex');
        chatImageModalImg.src = '';
        document.body.classList.remove('overflow-hidden');
    }

    messageList?.addEventListener('click', function(e) {
        const target = e.target;
        if (!(target instanceof HTMLImageElement)) return;
        if (!target.hasAttribute('data-chat-image')) return;
        openImageModal(target.src);
    });

    chatImageModalClose?.addEventListener('click', closeImageModal);
    chatImageModal?.addEventListener('click', function(e) {
        if (e.target === chatImageModal) {
            closeImageModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
});
</script>
@endsection
