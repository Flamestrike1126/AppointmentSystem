@extends('admin.layouts.app')

@section('title', 'Admin Messenger')

@section('content')
<div class="flex h-[80vh] bg-white rounded-xl shadow overflow-hidden">

    {{-- LEFT: USER LIST --}}
    <div class="w-1/4 border-r overflow-y-auto">
        <div class="p-4 font-semibold text-lg border-b">
            Conversations
        </div>

        @foreach ($users as $user)
            <a href="{{ route('admin.messenger.index', ['user' => $user->id]) }}"
               class="flex justify-between items-center px-4 py-3 border-b hover:bg-gray-100
               {{ $selectedUserId == $user->id ? 'bg-gray-200 font-semibold' : '' }}">
               
                <span>{{ $user->name }}</span>

                {{-- RED DOT: shows if user has unread messages (no admin reply yet) --}}
                @if($unreadUserIds->contains($user->id))
                    <span class="bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">1</span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- RIGHT: CHAT PANEL --}}
    <div class="flex flex-col w-3/4">

        {{-- HEADER --}}
        <div class="p-4 border-b font-semibold">
            @if ($selectedUserId)
                Chat with {{ optional($users->firstWhere('id', $selectedUserId))->name ?? 'User' }}
            @else
                Select a conversation
            @endif
        </div>

        {{-- MESSAGES --}}
        <div id="messagesContainer" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">

            @forelse ($messages as $msg)

                {{-- ADMIN MESSAGE (RIGHT) --}}
                @if ($msg->sender_role === 'admin')
                    <div class="flex justify-end">
                        <div class="max-w-[70%] bg-blue-600 text-white rounded-lg px-4 py-2">
                            <div class="text-sm">{{ $msg->message }}</div>
                            <div class="text-xs text-blue-200 mt-1 text-right">
                                {{ $msg->created_at->format('h:i A') }}
                            </div>
                        </div>
                    </div>

                {{-- USER MESSAGE (LEFT) --}}
                @else
                    <div class="flex justify-start">
                        <div class="max-w-[70%] bg-white border rounded-lg px-4 py-2">
                            <div class="text-sm font-semibold text-gray-700">
                                {{ optional($msg->sender)->name ?? 'User' }}
                            </div>
                            <div class="text-sm mt-1">{{ $msg->message }}</div>
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $msg->created_at->format('h:i A') }}
                            </div>
                        </div>
                    </div>
                @endif

            @empty
                <div class="text-center text-gray-400 mt-10">
                    No messages yet
                </div>
            @endforelse

        </div>

        {{-- SEND FORM --}}
        @if ($selectedUserId)
        <form id="sendMessageForm"
              class="p-4 border-t flex gap-2"
              data-user="{{ $selectedUserId }}">

            @csrf

            <input
                type="text"
                name="message"
                class="flex-1 border rounded-lg px-4 py-2 focus:outline-none"
                placeholder="Type a message..."
                required
            >

            <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded-lg">
                Send
            </button>
        </form>
        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('sendMessageForm');
    const messageInput = form ? form.querySelector('input[name="message"]') : null;
    const sendButton = form ? form.querySelector('button[type="submit"]') : null;
    const messagesContainer = document.getElementById('messagesContainer');

    // Scroll to bottom function
    function scrollToBottom() {
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    }

    // Scroll to bottom on page load
    scrollToBottom();

    if (!form || !messageInput) return;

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
                location.reload(); // Reload to refresh messages and clear unread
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
        }
    });
});
</script>

@endsection
