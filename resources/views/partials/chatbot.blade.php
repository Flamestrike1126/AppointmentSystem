@php 
$brand = [
    "name" => "Dra. Charina Chatbot",
    "subtitle" => "Service Hours",
    "serviceHours" => "08:00–18:00 (Mon–Sat)",
];

// Quick replies arranged in 2 buttons per row
$quickReplies = [
    ["How to Book Appointment", "Service Offer"],
    ["Service Hours", "Type of Glasses"]
];
@endphp

<!-- Link to the external CSS file -->
<link href="{{ asset('design/chatbot/chatbot.css') }}" rel="stylesheet">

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
        <input type="text" id="chatInput" placeholder="Type a message...">
        <!-- Attachment button -->
        <label for="chatAttachment" style="cursor:pointer; font-size:20px; margin-right:6px;">📎</label>
        <input type="file" id="chatAttachment" style="display:none" onchange="sendAttachment(event)">
        
        <!-- Gallery Button -->
        <button type="button" onclick="openGallery()">📸 Gallery</button>
        <button type="submit">➤</button>
    </form>
</div>

<script>
const chatWindow = document.getElementById('chatWindow');
const chatMessages = document.getElementById('chatMessages');
const quickRepliesContainer = document.getElementById('quickReplies');
const input = document.getElementById('chatInput');

const QUICK_REPLIES = @json($quickReplies);

let isScrolledToBottom = true; // Flag to track if user is at the bottom
let lastMessageId = 0; // Track last fetched message ID to prevent duplicates

// Scroll to bottom helper
function scrollToBottom() {
    if (isScrolledToBottom) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
}

// Toggle chat visibility
function toggleChat() {
    chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
    chatWindow.style.flexDirection = 'column';
    scrollToBottom();
}

// Track manual scrolling
chatMessages.addEventListener('scroll', () => {
    const isAtBottom = chatMessages.scrollHeight - chatMessages.scrollTop === chatMessages.clientHeight;
    isScrolledToBottom = isAtBottom;
});

// Append message to chat
function addMessage(role, content, imagePath = null, save = true, senderName = '') {
    const wrapper = document.createElement('div');
    wrapper.className = 'message ' + role;

    const displaySenderName = senderName || getSenderName(role);
    const senderLabel = document.createElement('div');
    senderLabel.className = 'sender-label';
    senderLabel.textContent = displaySenderName;
    wrapper.appendChild(senderLabel);

    // Image message
    if (imagePath || (content && (content.includes('.png') || content.includes('.jpg')))) {
        const img = document.createElement('img');
        let filename = (imagePath || content).split('/').pop();
        img.src = '/chat_attachments/' + filename;
        img.style.maxWidth = '160px';
        img.style.borderRadius = '12px';
        img.onerror = () => console.log('Image 404:', img.src);
        wrapper.appendChild(img);
    } 
    // Text message
    else if (content) {
        const textDiv = document.createElement('div');
        textDiv.className = 'message-content';
        textDiv.textContent = content;
        wrapper.appendChild(textDiv);
    }

    chatMessages.appendChild(wrapper);
    scrollToBottom();

    // Save user messages to DB
    if (save && content && !imagePath) {
        fetch('{{ route("chatbot.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                message: content,
                sender_role: role
            })
        }).catch(err => console.error('Save failed:', err));
    }

    return wrapper;
}

// Return display name by role
function getSenderName(role) {
    switch (role) {
        case 'admin': return 'Admin';
        case 'bot': return 'Dra. Charina Bot';
        case 'user': return 'Me';
        default: return 'Unknown';
    }
}

// Bot reply logic
function getBotReply(text){
    const t = text.toLowerCase();

    // Small talk
    if(t.includes('hello') || t.includes('hi') || t.includes('hey') || t.includes('good morning') || t.includes('good afternoon'))
        return 'Hello! 👋 How can Dra. Charina help you with your eye care today?';
    if(t.includes('how are you') || t.includes('how r u') || t.includes('how do you do'))
        return 'I\'m doing great, thank you! 😊 Just here to help you with all your eye care needs. What can I assist you with?';
    if(t.includes('thank') || t.includes('thanks') || t.includes('ty'))
        return 'You\'re welcome! 😊 Happy to help. Is there anything else about your eye care I can assist with?';
    if(t.includes('bye') || t.includes('goodbye'))
        return 'Take care! 👋 Feel free to chat anytime for eye care questions or appointments.';

    // Clinic info
    if(t.includes('clinic') || t.includes('location') || t.includes('address'))
        return '📍 We\'re located at Ilocos region. Full address available on your dashboard. Easy parking and accessible location!';
    if(t.includes('doctor') || t.includes('dra') || t.includes('charina'))
        return '👩‍⚕️ Dra. Charina is our expert optometrist with years of experience in comprehensive eye care. She specializes in accurate prescriptions and personalized recommendations.';
    if(t.includes('phone') || t.includes('contact') || t.includes('call'))
        return '📞 You can reach us through the dashboard notifications or contact form. Our team responds within 2-4 hours during clinic hours!';
    if(t.includes('price') || t.includes('cost') || t.includes('how much'))
        return '💰 Prices vary by service. Check your dashboard for the complete services list with pricing. We offer competitive rates and payment plans!';
    if(t.includes('walk-in') || t.includes('walk in'))
        return '🚶‍♂️ Walk-ins welcome! However, booked appointments get priority. Check available slots on your dashboard calendar.';
    if(t.includes('emergency') || t.includes('urgent'))
        return '🚨 For eye emergencies, please visit during clinic hours or contact us immediately through dashboard notifications. We prioritize urgent cases!';
    if(t.includes('book') || t.includes('appointment'))
        return '📅 To book: Go to dashboard → Calendar → Pick date → Fill details → Book. Slots fill fast, so book early!';
    if(t.includes('service offer') || t.includes('services'))
        return '👓 Services: Eye exams, prescription glasses, contact lenses, lens replacement. Full list + prices on your dashboard!';
    if(t.includes('change') || t.includes('lenses'))
        return '🥽 Contact lenses: Follow your prescription (daily/bi-weekly/monthly). We have replacements at competitive prices!';
    if(t.includes('types') || t.includes('glasses'))
        return '🕶️ Wide range of prescription glasses & designer frames. Single vision, bifocals, progressives available. Check dashboard!';
    if(t.includes('service hours') || t.includes('time') || t.includes('open'))
        return '⏰ Clinic hours: 08:00 AM - 6:00 PM (Mon-Sat). Closed Sundays.';
    if(t.includes('dashboard'))
        return '📊 Dashboard has everything: Calendar, services, prices, notifications, chat history. Check the menu on left!';

    return 'Thanks for reaching out! 😊 What eye care question can I help you with today? Type “services”, “hours”, “book”, or “clinic” for quick info!';
}

// Send message
function sendMessage(e){
    e.preventDefault();
    const text = input.value.trim();
    if(!text) return;

    // Append locally as user and get wrapper
    const tempMessage = addMessage('user', text, null, false);

    // ✅ Update lastMessageId immediately to prevent duplicate display
    lastMessageId++;

    input.value = '';

    // Save to server
    fetch('{{ route("chatbot.send") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            message: text,
            sender_role: 'user'
        })
    })
    .then(res => res.json())
    .then(data => {
        // Ensure lastMessageId matches DB ID
        if(data.conversation?.id) lastMessageId = data.conversation.id;
    })
    .catch(err => console.error('Save failed:', err));

    // Bot reply after delay
    // Bot reply: send to server, let polling fetch it
setTimeout(() => {
    const reply = getBotReply(text);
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
    }).catch(err => console.error('Bot save failed:', err));
}, 600);

}


// Send attachment
function sendAttachment(e){
    const file = e.target.files[0];
    if(!file) return;

    const formData = new FormData();
    formData.append('attachment', file);

    fetch('{{ route("chatbot.attachment") }}', {method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'},body:formData})
    .then(res=>res.json())
    .then(data=>{
        const filename = data.url.split('/').pop();
        addMessage('user','',filename);
    }).catch(err=>console.error(err));

    e.target.value='';
}

// Gallery popup
function openGallery(){
    fetch('{{ route("chatbot.fetchGallery") }}')
        .then(res=>res.json())
        .then(images=>{
            const galleryWindow = window.open('', 'Gallery', 'width=600,height=400,scrollbars=yes');
            galleryWindow.document.write('<h3 style="text-align:center;">Select an image</h3>');
            galleryWindow.document.write('<div style="display:flex;flex-wrap:wrap;justify-content:center;padding:10px;"></div>');
            const container = galleryWindow.document.querySelector('div');

            if(images.length===0){
                container.innerHTML='<p style="text-align:center;color:#64748b;">No try-on images yet.</p>';
            }

            images.forEach(img=>{
                const imgEl = galleryWindow.document.createElement('img');
                imgEl.src = '/storage/tryon/' + img.image_path;
                imgEl.style.cssText=`width:100px;height:100px;object-fit:cover;border-radius:12px;margin:8px;cursor:pointer;border:2px solid transparent;transition:all 0.3s;`;
                imgEl.onclick = ()=>{ sendImageToChat(img.image_path); galleryWindow.close(); };
                container.appendChild(imgEl);
            });
        }).catch(err=>console.error('Error fetching gallery:', err));
}

// Send image to chat
function sendImageToChat(imagePath) {
    // Append locally
    addMessage('user', '', imagePath, false); // false = don't save locally yet

    // Save to server
    fetch('{{ route("chatbot.send") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            message: '',          // empty because it's an image
            image_path: imagePath, // add this key
            sender_role: 'user'
        })
    }).catch(err => console.error('Gallery image save failed:', err));
}


// Quick replies
QUICK_REPLIES.forEach(row=>{
    const rowDiv=document.createElement('div');
    row.forEach(text=>{
        const btn=document.createElement('button');
        btn.innerText=text;
        btn.onclick=()=>{ addMessage('user',text); setTimeout(()=>{addMessage('bot',getBotReply(text));},600); };
        rowDiv.appendChild(btn);
    });
    quickRepliesContainer.appendChild(rowDiv);
});

// Load history
fetch(`{{ route("chatbot.fetchMessages") }}?last_message_id=0`)
    .then(res=>res.json())
    .then(messages=>{
        messages.forEach(msg=>{
            addMessage(msg.sender_role,msg.message,msg.image_path,false,msg.sender_name);
        });
        if(messages.length>0) lastMessageId=Math.max(...messages.map(m=>m.id));
        scrollToBottom();
    });

// Polling new messages
function fetchNewMessages(){
    fetch(`{{ route("chatbot.fetchMessages") }}?last_message_id=${lastMessageId}`,{
        method:'GET',
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
    }).then(res=>res.json())
      .then(messages=>{
          messages.forEach(msg=>{
              if(msg.id>lastMessageId){
                  // Skip empty user messages (already displayed locally)
                  if(msg.sender_role==='user' && msg.message.trim()==='') return;
                  addMessage(msg.sender_role,msg.message,msg.image_path,false,msg.sender_name);
                  lastMessageId=msg.id;
              }
          });
          scrollToBottom();
      }).catch(err=>console.error('Polling failed:',err));
}

// Start polling
setTimeout(()=>{ setInterval(fetchNewMessages,3000); },1000);

</script>
