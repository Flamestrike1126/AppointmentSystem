@extends('admin.layouts.app')

@section('title', 'Messenger')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0" style="height: 600px;">
        <div class="row g-0 h-100">

            {{-- LEFT PANEL: Users --}}
            <div class="col-4 border-end bg-light h-100" style="overflow-y: auto;">
                <div class="p-3 fw-bold border-bottom bg-white">Conversations</div>
                @forelse($users as $user)
                    <a href="{{ route('admin.messenger', ['user' => $user->id]) }}"
                       class="d-block text-decoration-none p-3 border-bottom {{ $selectedUserId == $user->id ? 'bg-primary text-white' : 'text-dark hover-bg' }}">
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <small class="text-muted">Click to chat</small>
                    </a>
                @empty
                    <p class="p-3 text-muted text-center mt-5">No conversations yet</p>
                @endforelse
            </div>

            {{-- RIGHT PANEL --}}
            <div class="col-8 h-100 d-flex flex-column">
                @if($selectedUserId)
                    {{-- Header --}}
                    <div class="border-bottom p-3 bg-white d-flex align-items-center">
                        <div class="fw-bold flex-grow-1">
                            {{ optional($users->firstWhere('id', $selectedUserId))->name }}
                        </div>
                        <small class="text-muted">Last seen recently</small>
                    </div>

                    {{-- Messages --}}
                    <div id="chatMessages" class="flex-grow-1 p-4 overflow-auto bg-white">
                        @forelse($messages as $msg)
                            <div class="message-row mb-3 {{ $msg->sender_role === 'admin' ? 'justify-content-end' : 'justify-content-start' }}">
                                @if($msg->sender_role !== 'admin')
                                    <div class="sender-name small text-muted mb-1">
                                        {{ $msg->sender_role === 'user' ? optional($users->firstWhere('id', $msg->sender_id))->name ?? 'User' : 'Dra. Charina Bot' }}
                                    </div>
                                @endif
                                
                                <div class="message-bubble {{ $msg->sender_role === 'admin' ? 'admin' : 'other' }} p-3 rounded-lg max-w-75">
                                    {{ $msg->message }}
                                    <div class="time small text-muted mt-1">{{ $msg->created_at->format('H:i') }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-chat-square-text fs-1 d-block mb-3 opacity-50"></i>
                                No messages yet
                            </div>
                        @endforelse
                    </div>

                    {{-- Input --}}
                    <div class="border-top p-3 bg-white">
                        <form id="chatForm" class="d-flex gap-2" method="POST"
                              action="{{ route('admin.messenger.send', ['user' => $selectedUserId]) }}">
                            @csrf
                            <input type="text" name="message" class="form-control border-0 ps-4" 
                                   placeholder="Type a message..." required>
                            <button type="submit" class="btn btn-primary px-4">Send</button>
                        </form>
                    </div>
                @else
                    <div class="h-100 d-flex align-items-center justify-content-center text-muted">
                        <div>
                            <i class="bi bi-chat-dots fs-1 d-block mb-3"></i>
                            <div>Select a conversation</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.max-w-75 { max-width: 75%; }
.hover-bg:hover { background-color: #f8f9fa !important; }
.message-row { display: flex; flex-direction: column; }
.sender-name { font-size: 0.8rem; font-weight: 500; }
.message-bubble { 
    display: inline-block; 
    word-wrap: break-word;
    position: relative;
}
.message-bubble.admin {
    background: #007bff !important;
    color: white !important;
    border-radius: 18px 18px 4px 18px;
    margin-left: auto;
}
.message-bubble.other {
    background: #f1f3f4 !important;
    color: #333 !important;
    border-radius: 18px 18px 18px 4px;
}
.time {
    font-size: 0.7rem !important;
    opacity: 0.7;
}
#chatMessages {
    scrollbar-width: thin;
}
#chatMessages::-webkit-scrollbar { width: 5px; }
#chatMessages::-webkit-scrollbar-thumb { 
    background: #dee2e6; 
    border-radius: 10px; 
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chat = document.getElementById('chatMessages');
    const form = document.getElementById('chatForm');
    
    if (!chat || !form) return;

    // Scroll to bottom
    chat.scrollTop = chat.scrollHeight;

    // Auto-scroll
    const observer = new MutationObserver(() => {
        chat.scrollTop = chat.scrollHeight;
    });
    observer.observe(chat, { childList: true, subtree: true });

    // Send message
    form.onsubmit = (e) => {
        e.preventDefault();
        const input = form.querySelector('input[name="message"]');
        const message = input.value.trim();
        if (!message) return;

        // Add admin message immediately
        const div = document.createElement('div');
        div.className = 'message-row mb-3 justify-content-end';
        div.innerHTML = `
            <div class="message-bubble admin p-3 rounded-lg max-w-75">
                ${message}
                <div class="time small text-muted mt-1">${new Date().toLocaleTimeString('en-US', {hour12: false, hour: '2-digit', minute: '2-digit'})}</div>
            </div>
        `;
        chat.appendChild(div);
        input.value = '';

        // Send via AJAX
        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ message })
        }).then(res => res.json()).catch(console.error);
    };
});
</script>
@endsection
