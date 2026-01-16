const chatWindow = document.getElementById('chatWindow');
const chatMessages = document.getElementById('chatMessages');
const quickRepliesContainer = document.getElementById('quickReplies');
const input = document.getElementById('chatInput');
const chatToggle = document.getElementById('chatToggle');
const closeChat = document.getElementById('closeChat');

const QUICK_REPLIES = window.QUICK_REPLIES || [];
const BRAND_INFO = window.BRAND_INFO || {};

// Toggle Chat Window
chatToggle.addEventListener('click', () => {
    chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
});
closeChat.addEventListener('click', () => chatWindow.style.display = 'none');

// Add message
function addMessage(role, content, imagePath = null, save = true) {
    const wrapper = document.createElement('div');
    wrapper.className = 'message ' + role;

    if (imagePath) {
        const img = document.createElement('img');
        img.src = '/storage/' + imagePath;
        wrapper.appendChild(img);
    } else {
        wrapper.innerText = content;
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
            body: JSON.stringify({ message: content, sender_role: role })
        });
    }
}

// Send text message
function sendMessage(e) {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    addMessage('user', text);
    input.value = '';

    setTimeout(() => {
        const reply = getBotReply(text);
        addMessage('bot', reply);
        populateQuickReplies();
    }, 600);
}

// Handle attachments
function sendAttachment(e) {
    const file = e.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('attachment', file);

    fetch('/chatbot/attachment', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': window.CSRF_TOKEN },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        addMessage('user', null, data.url);
    })
    .catch(err => console.error(err));

    e.target.value = '';
}

// Example bot reply
function getBotReply(text) {
    const t = text.toLowerCase();
    if (t.includes('book')) return 'To book an appointment: ...';
    if (t.includes('service offer')) return 'We provide eye exams, lenses, and glasses.';
    if (t.includes('glasses')) return 'We carry a wide range of glasses.';
    if (t.includes('service hours')) return `Clinic hours: ${BRAND_INFO.serviceHours}`;
    return 'Thanks for your question! Our team will follow up shortly.';
}

// Quick Replies
function populateQuickReplies() {
    quickRepliesContainer.innerHTML = '';
    QUICK_REPLIES.forEach(group => {
        const row = document.createElement('div');
        group.forEach(reply => {
            const btn = document.createElement('button');
            btn.innerText = reply;
            btn.onclick = () => {
                addMessage('user', reply);
                setTimeout(() => addMessage('bot', getBotReply(reply)), 400);
            };
            row.appendChild(btn);
        });
        quickRepliesContainer.appendChild(row);
    });
}

// Initialize
populateQuickReplies();

// Fetch conversation history
fetch('/chatbot/fetch')
    .then(res => res.json())
    .then(messages => {
        messages.forEach(msg => {
            addMessage(msg.sender_role, msg.message, msg.image_path, false);
        });
        chatMessages.scrollTop = chatMessages.scrollHeight;
    });

// Form events
document.getElementById('chatForm').addEventListener('submit', sendMessage);
document.getElementById('chatAttachment').addEventListener('change', sendAttachment);
