@php
$brand = [
    "name" => "Dra. Charina Chatbot",
    "subtitle" => "Service Hours",
    "serviceHours" => "08:00–18:00 (Mon–Sat)",
];
// Quick replies arranged in 2 buttons per row
$quickReplies = [
    ["How to Book Appointment", "Services Offered"],
    ["Service Hours", "Clinic Location"],
    ["Contact Number", "Walk-ins & Emergency"]
];

$chatBlocked = auth()->check() ? auth()->user()->isChatBlocked() : false;
$chatBlockedReason = auth()->check() ? (auth()->user()->chat_block_reason ?: 'Messaging is disabled. Please contact clinic admin.') : null;
@endphp

<link href="{{ asset('design/Chatbot/chatbot.css') }}" rel="stylesheet">

<!-- Typing Animation CSS -->
<style>
/* Typing bubble style */
.message.bot.typing {
  background: #fff;
  padding: 10px 14px;
  border-radius: 16px;
  border-bottom-left-radius: 4px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.1);
  display: inline-flex;
  align-items: center;
  gap: 8px;
  width: fit-content;
  animation: msgIn 200ms ease-out;
}

.typing-dots {
  display: inline-flex;
  gap: 4px;
  align-items: center;
}

.typing-dots span {
  width: 6px;
  height: 6px;
  border-radius: 999px;
  background: #64748b;
  opacity: 0.4;
  animation: dotPulse 1.4s infinite ease-in-out;
}

.typing-dots span:nth-child(2) { animation-delay: 0.2s; }
.typing-dots span:nth-child(3) { animation-delay: 0.4s; }

@keyframes dotPulse {
  0%, 60%, 100% { 
    transform: translateY(0); 
    opacity: 0.4; 
  }
  30% { 
    transform: translateY(-4px); 
    opacity: 0.9; 
  }
}

@keyframes msgIn {
  from { transform: translateY(8px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

/* Quick reply design override */
.quick-replies {
  padding: 10px 12px;
  border-top: 1px solid rgba(148,163,184,0.25);
  background: #fff;
}
.sender-label {
  opacity: 1 !important;
  color: #475569;
  font-size: 11px;
}
.message-content {
  white-space: pre-wrap;
}
.message.admin {
  align-self: flex-start;
  background: #fff7ed;
  color: #1f2937;
  border: 1px solid #fed7aa;
  border-bottom-left-radius: 4px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.06);
}
.message.admin .sender-label {
  color: #9a3412;
  font-weight: 700;
}
.message-time {
  margin-top: 6px;
  font-size: 11px;
  opacity: 0.8;
}
.message.user .message-time {
  color: #3f6212;
}
.message.bot .message-time {
  color: #64748b;
}
.message.admin .message-time {
  color: #9a3412;
}
.quick-replies .qr-row {
  display: flex;
  gap: 10px;
  margin-bottom: 10px;
}
.quick-replies button {
  flex: 1;
  min-width: 0;
  padding: 10px 12px;
  border-radius: 14px;
  border: 1px solid #e2e8f0;
  background: #f8fafc;
  color: #0f172a;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: .18s ease;
  box-shadow: 0 1px 0 rgba(2,6,23,0.03);
  white-space: normal;
  line-height: 1.2;
}
.quick-replies button:hover {
  background: #eef2ff;
  border-color: #c7d2fe;
  transform: translateY(-1px);
}
.quick-replies button:active {
  transform: translateY(0);
}
</style>

<!-- Chat Toggle Button -->
<button class="chat-toggle" onclick="toggleChat()">👓 Chat with {{ $brand['name'] }}</button>

<!-- Chat Window -->
<div class="chat-window" id="chatWindow">
  <div class="chat-header">
    <div>
      <strong>{{ $brand['name'] }}</strong><br>
      <small>{{ $brand['subtitle'] }}：{{ $brand['serviceHours'] }}</small>
    </div>
    <button onclick="toggleChat()" style="background:none;border:none;color:white;font-size:16px">✖</button>
  </div>

  <div class="chat-messages" id="chatMessages"></div>

  <div class="quick-replies" id="quickReplies"></div>

  <form class="chat-input" onsubmit="sendMessage(event)" enctype="multipart/form-data">
    <input type="text" id="chatInput" placeholder="Type a message..." @if($chatBlocked) disabled @endif>
    <div class="chat-actions">
      <label for="chatAttachment" id="chatAttachmentLabel" class="chat-action-btn" title="Attach image" aria-label="Attach image">📎</label>
      <input type="file" id="chatAttachment" style="display:none" onchange="sendAttachment(event)" @if($chatBlocked) disabled @endif>

      @auth
        <button type="button" id="chatGalleryBtn" class="chat-action-btn" onclick="openGallery()" title="Open gallery" aria-label="Open gallery" @if($chatBlocked) disabled @endif>🖼️</button>
      @else
        <button type="button" class="chat-action-btn" onclick="addMessage('bot','Please log in to use Gallery.',null,false)" title="Open gallery" aria-label="Open gallery">🖼️</button>
      @endauth

      <button type="submit" id="chatSendBtn" class="chat-send-btn" @if($chatBlocked) disabled @endif>➤</button>
    </div>
  </form>

  <div id="chatGalleryModal" class="chat-gallery-modal" style="display:none;">
    <div class="chat-gallery-card">
      <div class="chat-gallery-head">
        <strong>Gallery</strong>
        <button type="button" class="chat-gallery-close" onclick="closeGallery()" aria-label="Close gallery">×</button>
      </div>
      <div id="chatGalleryGrid" class="chat-gallery-grid"></div>
    </div>
  </div>
</div>

<script>
/** =========================
* STATE
* ========================= */
const isGuest = @json(auth()->guest());
const isChatBlocked = @json($chatBlocked);
const chatBlockedReason = @json($chatBlockedReason);
const chatWindow = document.getElementById('chatWindow');
const chatMessages = document.getElementById('chatMessages');
const quickRepliesContainer = document.getElementById('quickReplies');
const input = document.getElementById('chatInput');
const chatSendBtn = document.getElementById('chatSendBtn');
const chatGalleryBtn = document.getElementById('chatGalleryBtn');
const chatAttachment = document.getElementById('chatAttachment');
const chatAttachmentLabel = document.getElementById('chatAttachmentLabel');
const chatGalleryModal = document.getElementById('chatGalleryModal');
const chatGalleryGrid = document.getElementById('chatGalleryGrid');
const QUICK_REPLIES = @json($quickReplies);

let isScrolledToBottom = true;
let lastMessageId = 0;
let typingEl = null; // Typing indicator reference
let blockedHintShown = false;
let adminTakeover = false;
let lastAdminReplyAtMs = 0;
const ADMIN_TAKEOVER_MS = 24 * 60 * 60 * 1000;

function notifyChatBlocked() {
  if (blockedHintShown) return;
  blockedHintShown = true;
  addMessage('bot', chatBlockedReason || 'Messaging is disabled. Please contact clinic admin.', null, false);
}

function refreshAdminTakeoverState() {
  const now = Date.now();
  adminTakeover = lastAdminReplyAtMs > 0 && (now - lastAdminReplyAtMs) < ADMIN_TAKEOVER_MS;

  if (adminTakeover) {
    hideTyping();
    if (quickRepliesContainer) {
      quickRepliesContainer.style.display = 'none';
    }
    return;
  }

  // Re-enable quick replies when takeover window expires.
  if (!isChatBlocked && quickRepliesContainer) {
    quickRepliesContainer.style.display = '';
  }
}

function markAdminReplyTime(createdAtValue) {
  const parsed = Date.parse(createdAtValue || '');
  if (!Number.isNaN(parsed) && parsed > lastAdminReplyAtMs) {
    lastAdminReplyAtMs = parsed;
  }
  refreshAdminTakeoverState();
}

if (isChatBlocked) {
  if (input) {
    input.disabled = true;
    input.placeholder = 'Messaging disabled by admin';
  }
  if (chatSendBtn) chatSendBtn.disabled = true;
  if (chatGalleryBtn) chatGalleryBtn.disabled = true;
  if (chatAttachment) chatAttachment.disabled = true;
  if (chatAttachmentLabel) {
    chatAttachmentLabel.style.opacity = '0.5';
    chatAttachmentLabel.style.pointerEvents = 'none';
  }
  if (quickRepliesContainer) {
    quickRepliesContainer.style.display = 'none';
  }
}

/** =========================
* SCROLL
* ========================= */
function scrollToBottom(force = false) {
  if (force || isScrolledToBottom) {
    requestAnimationFrame(() => {
      chatMessages.scrollTop = chatMessages.scrollHeight;
    });
  }
}

chatMessages.addEventListener('scroll', () => {
  const distanceFromBottom = chatMessages.scrollHeight - chatMessages.scrollTop - chatMessages.clientHeight;
  isScrolledToBottom = distanceFromBottom < 10;
});

/** =========================
* TYPING INDICATOR
* ========================= */
function showTyping() {
  if (typingEl) return;
  
  const wrapper = document.createElement('div');
  wrapper.className = 'message bot typing';
  
  const sender = document.createElement('div');
  sender.className = 'sender-label';
  sender.textContent = getSenderName('bot');
  
  const dots = document.createElement('div');
  dots.className = 'typing-dots';
  dots.innerHTML = '<span></span><span></span><span></span>';
  
  const label = document.createElement('small');
  label.textContent = 'Typing...';
  label.style.cssText = 'color: #64748b; font-weight: 600; font-size: 12px; margin-left: 4px;';
  
  wrapper.appendChild(sender);
  wrapper.appendChild(dots);
  wrapper.appendChild(label);
  
  chatMessages.appendChild(wrapper);
  typingEl = wrapper;
  scrollToBottom(true);
}

function hideTyping() {
  if (typingEl) {
    typingEl.remove();
    typingEl = null;
  }
}

/** =========================
* TOGGLE CHAT
* ========================= */
function toggleChat() {
  chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
  chatWindow.style.flexDirection = 'column';
  scrollToBottom(true);

  if (isChatBlocked) {
    notifyChatBlocked();
  }

  if (isGuest && !localStorage.getItem('guest_chat_hint_shown')) {
    localStorage.setItem('guest_chat_hint_shown', '1');
    addMessage('bot', 'Hi! 😊 I can answer common FAQs here. For personalized help or booking details, please log in.', null, false);
  }
}

/** =========================
* MESSAGE RENDER
* ========================= */
function getSenderName(role) {
  switch (role) {
    case 'admin': return 'Admin';
    case 'bot': return 'Dra. Charina Bot';
    case 'user': return isGuest ? 'Guest' : 'Me';
    default: return 'Unknown';
  }
}

function resolveImageSrc(imagePath) {
  if (!imagePath) return '';
  const raw = String(imagePath).trim();
  if (!raw) return '';

  if (raw.startsWith('http://') || raw.startsWith('https://') || raw.startsWith('/')) {
    return raw;
  }

  if (raw.startsWith('storage/')) {
    return '/' + raw;
  }

  if (raw.startsWith('tryon/')) {
    return '/storage/' + raw;
  }

  return '/chat_attachments/' + raw.split('/').pop();
}

function formatChatTime(value) {
  const parsed = Date.parse(value || '');
  const date = Number.isNaN(parsed) ? new Date() : new Date(parsed);
  const now = new Date();
  const sameDay = date.toDateString() === now.toDateString();
  if (sameDay) {
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  }
  return date.toLocaleDateString([], { month: 'short', day: 'numeric' }) + ' ' +
    date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

function addMessage(role, content, imagePath = null, save = true, senderName = '', createdAt = null) {
  const wrapper = document.createElement('div');
  wrapper.className = 'message ' + role;

  const senderLabel = document.createElement('div');
  senderLabel.className = 'sender-label';

  if (role === 'user') {
    senderLabel.textContent = getSenderName('user');
  } else {
    senderLabel.textContent = senderName || getSenderName(role);
  }

  wrapper.appendChild(senderLabel);

  if (imagePath) {
    const img = document.createElement('img');
    img.src = resolveImageSrc(imagePath);
    img.style.cssText = 'max-width: 160px; border-radius: 12px;';
    img.onerror = () => console.log('Image 404:', img.src);
    wrapper.appendChild(img);
  } else {
    const textDiv = document.createElement('div');
    textDiv.className = 'message-content';
    textDiv.textContent = content || '';
    wrapper.appendChild(textDiv);
  }

  const timeEl = document.createElement('div');
  timeEl.className = 'message-time';
  timeEl.textContent = formatChatTime(createdAt);
  wrapper.appendChild(timeEl);

  chatMessages.appendChild(wrapper);
  scrollToBottom(false);

  if (!isGuest && role === 'admin') {
    markAdminReplyTime(createdAt);
  }

  if (save && !isGuest) {
    fetch('{{ route("chatbot.send") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({
        message: content ?? '',
        image_path: imagePath ?? null,
        sender_role: role
      })
    })
    .then(async (r) => {
      const data = await r.json().catch(() => ({}));
      if (!r.ok || data.success === false) {
        throw new Error(data.error || 'Unable to send message right now.');
      }
      return data;
    })
    .then(data => {
      if (data?.conversation?.id) lastMessageId = Math.max(lastMessageId, data.conversation.id);
    })
    .catch((err) => {
      const msg = String(err?.message || '');
      if (msg.toLowerCase().includes('messaging is disabled')) {
        notifyChatBlocked();
      }
    });
  }

  return wrapper;
}

/** =========================
* FAQ BOT
* ========================= */
/** =========================
* FAQ BOT - CONTEXT AWARE
* ========================= */
function normalizeText(text) {
  return (text || '').toLowerCase().replace(/\s+/g, ' ').trim();
}

function getFAQAnswer(text) {
  const t = normalizeText(text);
  const isLoggedInUser = !isGuest;

  // Greetings / small talk
  if (/(^|\b)(hello|hi|hey|good morning|good afternoon|good evening)\b/.test(t))
    return isLoggedInUser 
      ? "Hello! 👋 How can I help you today? (booking, services, hours, location)"
      : "Hello! 👋 I can help with clinic FAQs. For personalized help, please log in.";

  if (/(^|\b)(thank|thanks|ty)\b/.test(t))
    return "You're welcome! 😊 Happy to help anytime.";

  if (/(^|\b)(bye|goodbye|see you)\b/.test(t))
    return "Take care! 👋 See you at the clinic!";

  // Hours - same for everyone
  if (t.includes('service hours') || t.includes('hours') || t.includes('open') || t.includes('closing') || t.includes('time'))
    return "⏰ Clinic Hours: 08:00 AM – 06:00 PM (Mon–Sat). Closed on Sundays.";

  // Location - same for everyone  
  if (t.includes('location') || t.includes('address') || t.includes('where') || t.includes('direction') || t.includes('map') || t.includes('how to get'))
    return "📍 Location: In front of Jollibee, Malasiqui (Poblacion area). Landmark: Jollibee Malasiqui.\n\n🅿️ Parking: Available nearby.";

  // Contact - same for everyone
  if (t.includes('contact') || t.includes('phone') || t.includes('number') || t.includes('call') || t.includes('message'))
    return "📞 Contact: 0946 198 8662";

  // BOOKING - ✅ DIFFERENT FOR LOGGED IN VS GUEST
  if (t.includes('book') || t.includes('booking') || t.includes('appointment') || t.includes('schedule')) {
    if (isLoggedInUser) {
      return "📅 *To book your appointment:**\n1) Go to Dashboard → Calendar\n2) Pick available date & time\n3) Fill patient details → Confirm\n\nYour upcoming appointments show in Dashboard!";
    } else {
      return "📅 *To book an appointment:**\n1) Register / Log in\n2) Dashboard → Calendar\n3) Pick date & time\n4) Confirm\n\nLogin to see your schedule!";
    }
  }

  // SERVICES - ✅ DIFFERENT FOR LOGGED IN VS GUEST
  if (t.includes('services') || t.includes('service offer') || t.includes('offer') || t.includes('available')) {
    if (isLoggedInUser) {
      return "👓 **Our Services:**\n• Computerized eye exam\n• Prescription glasses\n• Contact lenses\n• Lens replacement\n• After-care\n\nCheck Dashboard for your pricing & promos!";
    } else {
      return "👓 Services Offered:\n• Computerized eye exam\n• Prescription glasses\n• Contact lenses\n• Lens replacement\n• After-care\n\nLogin for full pricing!";
    }
  }

  // Walk-ins - same for everyone
  if (t.includes('walk in') || t.includes('walk-in') || t.includes('walkins'))
    return "🚶 Walk-ins welcome, but appointments prioritized. Book via Dashboard for fastest service!";

  // Emergency - same for everyone
  if (t.includes('emergency') || t.includes('urgent'))
    return "🚨 Urgent concerns: Visit during hours or call 0946 198 8662. Severe cases → immediate medical attention.";

  // Prices - ✅ DIFFERENT FOR LOGGED IN VS GUEST
  if (t.includes('price') || t.includes('cost') || t.includes('how much') || t.includes('fee') || t.includes('rates')) {
    if (isLoggedInUser) {
      return "💰 View your personalized pricing & current promos in Dashboard → Services!";
    } else {
      return "💰 Pricing varies by service/lens. Login to Dashboard to see exact prices & promos.";
    }
  }

  // Glasses - ✅ DIFFERENT FOR LOGGED IN VS GUEST
  if (t.includes('type of glasses') || t.includes('types of glasses') || t.includes('glasses') || t.includes('frames') || t.includes('lenses') || t.includes('lens')) {
    if (isLoggedInUser) {
      return "🕶️ **Lens Options:**\n• Single vision\n• Bifocal\n• Progressive\n• Photochromic\n\nCheck Gallery for frames & Dashboard for lens pricing!";
    } else {
      return "🕶️ Glasses & Lenses:\n• Single vision • Bifocal • Progressive\n• Various frames\n\nLogin for recommendations & pricing.";
    }
  }

  return null;
}

function loginRequiredReply() {
  return "🔐 Ask me about hours, location, services, or booking steps. Login for personalized help!";
}

/** =========================
* SEND MESSAGE (WITH TYPING)
* ========================= */
function sendMessage(e) {
  e.preventDefault();
  if (isChatBlocked) {
    notifyChatBlocked();
    return;
  }

  const text = input.value.trim();
  if (!text) return;

  addMessage('user', text, null, true);
  scrollToBottom(true);
  input.value = '';

  // If admin has already joined this conversation, stop bot auto-replies.
  if (!isGuest && adminTakeover) {
    return;
  }

  showTyping();

  if (isGuest) {
    setTimeout(() => {
      hideTyping();
      const faq = getFAQAnswer(text);
      addMessage('bot', faq ?? loginRequiredReply(), null, false);
    }, 1200);
    return;
  }

  setTimeout(() => {
    if (adminTakeover) {
      hideTyping();
      return;
    }

    const reply = getFAQAnswer(text) ?? 'Thanks! Please describe what you need (booking, services, hours, location, glasses, etc.).';
    fetch('{{ route("chatbot.send") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({
        message: reply,
        sender_role: 'bot'
      })
    }).catch(() => {
      hideTyping();
    });
  }, 1500);
}

/** =========================
* ATTACHMENTS (WITH TYPING)
* ========================= */
function sendAttachment(e) {
  if (isChatBlocked) {
    notifyChatBlocked();
    e.target.value = '';
    return;
  }

  if (isGuest) {
    addMessage('bot', 'Please log in to send attachments.', null, false);
    e.target.value = '';
    return;
  }

  const file = e.target.files[0];
  if (!file) return;

  showTyping();
  const formData = new FormData();
  formData.append('attachment', file);

  fetch('{{ route("chatbot.attachment") }}', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    hideTyping();
    addMessage('user', '', data.url, true);
    scrollToBottom(true);
  })
  .catch(err => {
    hideTyping();
    console.error(err);
  });

  e.target.value = '';
}

/** =========================
* GALLERY (WITH TYPING)
* ========================= */
function openGallery() {
  if (isGuest) {
    addMessage('bot', 'Please log in to use Gallery.', null, false);
    return;
  }

  if (chatGalleryModal) {
    chatGalleryModal.style.display = 'flex';
  }
  if (chatGalleryGrid) {
    chatGalleryGrid.innerHTML = '<div class="chat-gallery-empty">Loading images...</div>';
  }

  fetch('{{ route("chatbot.fetchGallery") }}')
  .then(res => res.json())
  .then(images => {
    if (!chatGalleryGrid) return;
    if (!Array.isArray(images) || images.length === 0) {
      chatGalleryGrid.innerHTML = '<div class="chat-gallery-empty">No try-on images yet.</div>';
      return;
    }

    chatGalleryGrid.innerHTML = '';
    images.forEach(img => {
      const card = document.createElement('button');
      card.type = 'button';
      card.className = 'chat-gallery-item';
      card.title = 'Send this image';

      const imgEl = document.createElement('img');
      imgEl.src = '/storage/tryon/' + img.image_path;
      imgEl.alt = 'Gallery image';

      card.appendChild(imgEl);
      card.onclick = () => {
        sendImageToChat('storage/tryon/' + img.image_path);
        closeGallery();
      };
      chatGalleryGrid.appendChild(card);
    });
  })
  .catch(() => {
    if (chatGalleryGrid) {
      chatGalleryGrid.innerHTML = '<div class="chat-gallery-empty">Unable to load gallery.</div>';
    }
  });
}

function closeGallery() {
  if (!chatGalleryModal) return;
  chatGalleryModal.style.display = 'none';
}

if (chatGalleryModal) {
  chatGalleryModal.addEventListener('click', (e) => {
    if (e.target === chatGalleryModal) {
      closeGallery();
    }
  });
}

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    closeGallery();
  }
});

function sendImageToChat(imagePath) {
  if (isChatBlocked) {
    notifyChatBlocked();
    return;
  }

  if (isGuest) {
    addMessage('bot', 'Please log in to send images.', null, false);
    return;
  }

  showTyping();
  setTimeout(() => {
    hideTyping();
    addMessage('user', '', imagePath, true);
    scrollToBottom(true);
  }, 800);
}

/** =========================
* QUICK REPLIES (WITH TYPING)
* ========================= */
function renderQuickReplies() {
  quickRepliesContainer.innerHTML = '';

  QUICK_REPLIES.forEach(row => {
    const rowDiv = document.createElement('div');
    rowDiv.className = 'qr-row';

    row.forEach(text => {
      const btn = document.createElement('button');
      btn.innerText = text;

      btn.onclick = () => {
        if (isChatBlocked) {
          notifyChatBlocked();
          return;
        }

        addMessage('user', text, null, true);
        scrollToBottom(true);

        if (!isGuest && adminTakeover) {
          return;
        }

        showTyping();

        if (isGuest) {
          setTimeout(() => {
            hideTyping();
            const faq = getFAQAnswer(text);
            addMessage('bot', faq ?? loginRequiredReply(), null, false);
          }, 1000);
          return;
        }

        setTimeout(() => {
          if (adminTakeover) {
            hideTyping();
            return;
          }

          const reply = getFAQAnswer(text) ?? 'Sure! Please describe your request.';
          fetch('{{ route("chatbot.send") }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
              message: reply,
              sender_role: 'bot'
            })
          }).catch(() => {
            hideTyping();
          });
        }, 1200);
      };

      rowDiv.appendChild(btn);
    });

    quickRepliesContainer.appendChild(rowDiv);
  });
}

renderQuickReplies();

/** =========================
* HISTORY + POLLING (AUTH ONLY)
* ========================= */
@if(auth()->check())
fetch(`{{ route("chatbot.fetchMessages") }}?last_message_id=0`)
.then(res => res.json())
.then(messages => {
  messages.forEach(msg => {
    addMessage(msg.sender_role, msg.message, msg.image_path, false, msg.sender_name, msg.created_at);
  });
  if (messages.length > 0) lastMessageId = Math.max(...messages.map(m => m.id));
  refreshAdminTakeoverState();
  scrollToBottom(true);
});

function fetchNewMessages() {
  const shouldStickToBottom = isScrolledToBottom;
  fetch(`{{ route("chatbot.fetchMessages") }}?last_message_id=${lastMessageId}`, {
    method: 'GET',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
  })
  .then(res => res.json())
  .then(messages => {
    let hasNew = false;
    messages.forEach(msg => {
      if (msg.id > lastMessageId) {
        hideTyping(); // Hide typing when real message arrives
        addMessage(msg.sender_role, msg.message, msg.image_path, false, msg.sender_name, msg.created_at);
        lastMessageId = msg.id;
        hasNew = true;
      }
    });
    refreshAdminTakeoverState();
    if (hasNew && shouldStickToBottom) {
      scrollToBottom(true);
    }
  })
  .catch(err => console.error('Polling failed:', err));
}

setTimeout(() => { setInterval(fetchNewMessages, 3000); }, 1000);
setInterval(refreshAdminTakeoverState, 60000);
@endif
</script>


