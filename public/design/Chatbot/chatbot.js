const chatWindow = document.getElementById('chatWindow');
const chatMessages = document.getElementById('chatMessages');
const quickRepliesContainer = document.getElementById('quickReplies');
const input = document.getElementById('chatInput');
const chatToggle = document.getElementById('chatToggle');
const closeChat = document.getElementById('closeChat');

const QUICK_REPLIES = window.QUICK_REPLIES || [];
const BRAND_INFO = window.BRAND_INFO || {};

let typingEl = null;

/* ===============================
   TOGGLE
=================================*/
function toggleChatUI(open = null) {
  const isOpen = chatWindow.style.display === 'flex';
  const next = open === null ? !isOpen : open;
  chatWindow.style.display = next ? 'flex' : 'none';
  if (next) chatMessages.scrollTop = chatMessages.scrollHeight;
}

if (chatToggle) chatToggle.addEventListener('click', () => toggleChatUI());
if (closeChat) closeChat.addEventListener('click', () => toggleChatUI(false));

/* ===============================
   TYPING INDICATOR
=================================*/
function showTyping() {
  if (typingEl) return;

  const wrapper = document.createElement('div');
  wrapper.className = 'message bot typing';

  const sender = document.createElement('div');
  sender.className = 'sender-label';
  sender.innerText = 'Dra. Charina Bot';

  const dots = document.createElement('div');
  dots.className = 'typing-dots';
  dots.innerHTML = `<span></span><span></span><span></span>`;

  const label = document.createElement('small');
  label.textContent = 'Typing...';
  label.style.color = '#64748b';
  label.style.fontWeight = '600';

  wrapper.appendChild(sender);
  wrapper.appendChild(dots);
  wrapper.appendChild(label);

  chatMessages.appendChild(wrapper);
  typingEl = wrapper;
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

function hideTyping() {
  if (!typingEl) return;
  typingEl.remove();
  typingEl = null;
}

/* ===============================
   ADD MESSAGE
=================================*/
function addMessage(role, content, imagePath = null, save = true) {
  const wrapper = document.createElement('div');
  wrapper.className = 'message ' + role;

  const sender = document.createElement('div');
  sender.className = 'sender-label';
  sender.innerText = role === 'user' ? 'Me' : 'Dra. Charina Bot';
  wrapper.appendChild(sender);

  if (imagePath) {
    const img = document.createElement('img');
    img.src = imagePath.startsWith('http') ? imagePath : '/storage/' + imagePath;
    wrapper.appendChild(img);
  } else {
    const textDiv = document.createElement('div');
    textDiv.className = 'message-content';
    textDiv.innerText = content || '';
    wrapper.appendChild(textDiv);
  }

  chatMessages.appendChild(wrapper);
  chatMessages.scrollTop = chatMessages.scrollHeight;

  if (save) {
    fetch('/chatbot/send', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': window.CSRF_TOKEN
      },
      body: JSON.stringify({ message: content ?? '', sender_role: role, image_path: imagePath ?? null })
    }).catch(() => {});
  }
}

/* ===============================
   SEND MESSAGE
=================================*/
function sendMessage(e) {
  e.preventDefault();
  const text = input.value.trim();
  if (!text) return;

  addMessage('user', text, null, true);
  input.value = '';

  showTyping();

  setTimeout(() => {
    const reply = getBotReply(text);
    hideTyping();
    addMessage('bot', reply, null, true);
    populateQuickReplies();
  }, 600);
}

/* ===============================
   ATTACHMENTS
=================================*/
function sendAttachment(e) {
  const file = e.target.files[0];
  if (!file) return;

  const formData = new FormData();
  formData.append('attachment', file);

  showTyping();

  fetch('/chatbot/attachment', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': window.CSRF_TOKEN },
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    hideTyping();
    // data.url should be full path OR relative. We handle both.
    addMessage('user', '', data.url, false);
  })
  .catch(err => {
    hideTyping();
    console.error(err);
  });

  e.target.value = '';
}

/* ===============================
   BOT REPLY (SAMPLE)
=================================*/
function getBotReply(text) {
  const t = (text || '').toLowerCase();

  if (t.includes('book')) return 'To book an appointment: Register/Login → Dashboard → Calendar → pick schedule → confirm.';
  if (t.includes('service offer') || t.includes('services')) return 'We provide eye exams, lenses, prescription glasses, and after-care support.';
  if (t.includes('glasses') || t.includes('frames') || t.includes('lens')) return 'We carry a wide range of frames and lenses (single vision, bifocal, progressive).';
  if (t.includes('service hours') || t.includes('hours')) return `Clinic hours: ${BRAND_INFO.serviceHours || '08:00–18:00 (Mon–Sat)'}.`;
  if (t.includes('location') || t.includes('address')) return 'Clinic location: In front of Jollibee, Malasiqui (Poblacion area).';
  if (t.includes('contact') || t.includes('number')) return 'You can contact us at: 0946 198 8662.';

  return 'Thanks for your question! 😊 How can I help you — booking, services, hours, location?';
}

/* ===============================
   QUICK REPLIES
=================================*/
function populateQuickReplies() {
  quickRepliesContainer.innerHTML = '';

  QUICK_REPLIES.forEach(group => {
    const row = document.createElement('div');
    row.className = 'qr-row';

    group.forEach(reply => {
      const btn = document.createElement('button');
      btn.innerText = reply;

      btn.onclick = () => {
        addMessage('user', reply, null, true);

        showTyping();
        setTimeout(() => {
          hideTyping();
          addMessage('bot', getBotReply(reply), null, true);
        }, 400);
      };

      row.appendChild(btn);
    });

    quickRepliesContainer.appendChild(row);
  });
}

populateQuickReplies();

/* ===============================
   HISTORY LOAD
=================================*/
fetch('/chat/fetch-messages?last_message_id=0')
  .then(res => res.json())
  .then(messages => {
    messages.forEach(msg => {
      addMessage(msg.sender_role, msg.message, msg.image_path, false);
    });
    chatMessages.scrollTop = chatMessages.scrollHeight;
  })
  .catch(() => {});
/* ===============================
   EVENTS
=================================*/
document.getElementById('chatForm')?.addEventListener('submit', sendMessage);
document.getElementById('chatAttachment')?.addEventListener('change', sendAttachment);
