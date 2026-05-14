<!-- Chat Launcher Button -->
<button id="chatLauncher" onclick="toggleChat()" class="fixed bottom-4 left-4 sm:bottom-6 sm:left-6 z-50 w-12 h-12 sm:w-14 sm:h-14 bg-blue-600 hover:bg-blue-500 rounded-full flex items-center justify-center shadow-lg transition-all duration-300" style="box-shadow: 0 4px 20px rgba(59, 130, 246, 0.5);">
    <i class="fas fa-headset text-white text-lg sm:text-xl"></i>
</button>

<!-- Chat Widget -->
<div id="chatWidget" class="fixed bottom-20 left-3 right-3 sm:bottom-24 sm:left-6 sm:right-auto sm:w-96 glass-morphism-dark rounded-xl shadow-2xl border border-gray-700 hidden" style="max-height: 80vh; display: none; flex-direction: column;">
    <!-- Chat Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-t-xl p-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <i class="fas fa-robot text-white"></i>
            <span class="text-white font-medium">المساعد الذكي</span>
        </div>
        <button onclick="toggleChat()" class="text-white hover:text-gray-300">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Chat Messages -->
    <div id="chatMessages" class="flex-1 p-4 space-y-3 overflow-y-auto" style="height: 350px; background: rgba(0,0,0,0.2);">
        <div class="flex items-start gap-2">
            <div class="bg-blue-600 bg-opacity-20 rounded-lg p-3 max-w-[80%] text-sm text-gray-200">
                👋 مرحباً بك في Zeus Gym! أنا المساعد الذكي. أسألني أي سؤال عن الجيم، الباقات، المواعيد، أو أي استفسار تاني.
            </div>
        </div>
    </div>

    <!-- Chat Input -->
    <div class="p-3 border-t border-gray-700">
        <form id="chatForm" class="flex gap-2">
            <input type="text" id="chatInput" placeholder="اكتب سؤالك..." class="flex-1 bg-gray-800 text-white rounded-lg px-4 py-2 text-sm border border-gray-600 focus:border-blue-500 focus:outline-none" required>
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white rounded-lg px-4 py-2">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
        <div id="chatStatus" class="hidden mt-2 text-xs text-yellow-400 text-center">⏳ يتم التحويل للإدارة...</div>
    </div>
</div>

<script>
let chatConversationId = null;
let chatLoading = false;

function toggleChat() {
    const widget = document.getElementById('chatWidget');
    const launcher = document.getElementById('chatLauncher');
    const isHidden = widget.style.display === 'none' || widget.style.display === '';
    
    if (isHidden) {
        widget.style.display = 'flex';
        launcher.classList.add('hidden');
        initChat();
    } else {
        widget.style.display = 'none';
        launcher.classList.remove('hidden');
    }
}

function initChat() {
    if (chatConversationId) return;

    fetch('/support/chat/conversation', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Accept': 'application/json',
        }
    })
    .then(r => r.json())
    .then(data => {
        chatConversationId = data.conversation.id;
        const messages = data.conversation.messages || [];
        messages.forEach(msg => addMessage(msg.message, msg.sender));
        scrollChat();
    })
    .catch(() => addMessage('حدث خطأ في الاتصال. حاول مرة أخرى.', 'ai'));
}

document.getElementById('chatForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    if (chatLoading) return;

    const input = document.getElementById('chatInput');
    const msg = input.value.trim();
    if (!msg || !chatConversationId) return;

    chatLoading = true;
    addMessage(msg, 'user');
    input.value = '';

    fetch('/support/chat/send', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            message: msg,
            conversation_id: chatConversationId,
        })
    })
    .then(r => r.json())
    .then(data => {
        addMessage(data.ai_message.message, 'ai');
        if (data.needs_admin) {
            document.getElementById('chatStatus').classList.remove('hidden');
        }
        scrollChat();
        chatLoading = false;
    })
    .catch(() => {
        addMessage('عذراً، حدث خطأ. حاول مرة أخرى.', 'ai');
        chatLoading = false;
    });
});

function addMessage(text, sender) {
    const container = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = 'flex items-start gap-2 ' + (sender === 'user' ? 'justify-end' : '');

    const bubble = document.createElement('div');
    bubble.className = sender === 'user'
        ? 'bg-blue-600 rounded-lg p-3 max-w-[80%] text-sm text-white'
        : 'bg-gray-700 bg-opacity-50 rounded-lg p-3 max-w-[80%] text-sm text-gray-200';
    bubble.textContent = text;
    div.appendChild(bubble);
    container.appendChild(div);
}

function scrollChat() {
    const container = document.getElementById('chatMessages');
    container.scrollTop = container.scrollHeight;
}
</script>
