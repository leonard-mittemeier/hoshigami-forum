let socket = null;
let currentUser = null;

document.addEventListener('DOMContentLoaded', () => {
    // Получаем данные пользователя из meta-тегов
    const userMeta = document.querySelector('meta[name="user-id"]');
    const nameMeta = document.querySelector('meta[name="user-name"]');
    
    currentUser = {
        id: userMeta ? userMeta.content : null,
        name: nameMeta ? nameMeta.content : 'Гость'
    };
    
    // Если пользователь не авторизован, показываем только чтение
    if (!currentUser.id) {
        const input = document.getElementById('chat-input');
        const sendBtn = document.getElementById('send-btn');
        if (input) {
            input.disabled = true;
            input.placeholder = 'Войдите, чтобы участвовать в чате';
        }
        if (sendBtn) sendBtn.disabled = true;
    }
    
    connectToChat();
});

function connectToChat() {
    // Подключаемся к серверу чата
    socket = io('http://localhost:3001');
    
    socket.on('connect', () => {
        console.log('✅ Подключен к чат-серверу');
        
        // Отправляем информацию о пользователе
        if (currentUser.id) {
            socket.emit('user join', {
                id: currentUser.id,
                name: currentUser.name
            });
        } else {
            socket.emit('user join', {
                id: 'guest_' + Math.random(),
                name: 'Гость_' + Math.floor(Math.random() * 1000)
            });
        }
    });
    
    // Получаем историю сообщений
    socket.on('chat history', (messages) => {
        const messagesDiv = document.getElementById('chat-messages');
        if (messagesDiv) {
            messagesDiv.innerHTML = '';
            messages.forEach(addMessage);
        }
    });
    
    // Получаем новое сообщение
    socket.on('chat message', addMessage);
    
    // Обновление списка онлайн
    socket.on('online users', (users) => {
        updateOnlineUsers(users);
    });
    
    // Индикатор печатания
    socket.on('user typing', (data) => {
        showTypingIndicator(data.user, data.isTyping);
    });
    
    socket.on('disconnect', () => {
        console.log('❌ Отключено от чат-сервера');
    });
}

function addMessage(msg) {
    const messagesDiv = document.getElementById('chat-messages');
    if (!messagesDiv) return;
    
    const messageElement = document.createElement('div');
    
    const isSystem = msg.system || msg.user === 'Система';
    const isOwn = currentUser.id && msg.userId == currentUser.id;
    
    messageElement.className = `mb-3 ${isOwn ? 'text-right' : 'text-left'}`;
    
    messageElement.innerHTML = `
        <div class="inline-block max-w-[80%] ${isSystem ? 'bg-gray-600/50' : (isOwn ? 'bg-orange-600/50' : 'bg-purple-900/50')} rounded-lg p-3">
            ${!isOwn && !isSystem ? `<div class="flex items-center gap-2 mb-1">
                <span class="text-sm font-bold fire-link">${escapeHtml(msg.user)}</span>
                <span class="text-xs text-orange-300/50">${msg.time}</span>
            </div>` : ''}
            ${isSystem ? `<div class="text-xs text-orange-300/50 mb-1">${msg.user} • ${msg.time}</div>` : ''}
            <p class="text-white ${isOwn ? 'text-right' : 'text-left'}">${escapeHtml(msg.text)}</p>
        </div>
    `;
    
    messagesDiv.appendChild(messageElement);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

let typingTimeout;
function sendMessage() {
    const input = document.getElementById('chat-input');
    const text = input ? input.value.trim() : '';
    
    if (text && socket && currentUser.id) {
        socket.emit('chat message', {
            user: currentUser.name,
            userId: currentUser.id,
            text: text,
            avatar: '🔥'
        });
        
        if (socket) {
            socket.emit('typing', { user: currentUser.name, isTyping: false });
        }
        
        if (input) input.value = '';
        
        if (typingTimeout) clearTimeout(typingTimeout);
    }
}

function onTyping() {
    if (socket && currentUser.id) {
        socket.emit('typing', { user: currentUser.name, isTyping: true });
        
        if (typingTimeout) clearTimeout(typingTimeout);
        typingTimeout = setTimeout(() => {
            if (socket) {
                socket.emit('typing', { user: currentUser.name, isTyping: false });
            }
        }, 1000);
    }
}

let typingIndicatorTimeout;
function showTypingIndicator(user, isTyping) {
    const indicator = document.getElementById('typing-indicator');
    if (!indicator) return;
    
    if (isTyping) {
        indicator.innerHTML = `<span class="text-xs text-orange-300/70 animate-pulse">✍️ ${user} печатает...</span>`;
        if (typingIndicatorTimeout) clearTimeout(typingIndicatorTimeout);
        typingIndicatorTimeout = setTimeout(() => {
            indicator.innerHTML = '';
        }, 3000);
    } else {
        indicator.innerHTML = '';
    }
}

function updateOnlineUsers(users) {
    const onlineList = document.getElementById('online-users-list');
    const onlineCount = document.getElementById('online-count');
    
    if (onlineList) {
        onlineList.innerHTML = users.map(user => `
            <div class="flex items-center gap-2 text-sm py-1">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-orange-200">${escapeHtml(user.name)}</span>
            </div>
        `).join('');
    }
    
    if (onlineCount) {
        onlineCount.textContent = users.length;
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Отправка по Enter
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-btn');
    
    if (input) {
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
        input.addEventListener('input', onTyping);
    }
    
    if (sendBtn) {
        sendBtn.addEventListener('click', sendMessage);
    }
});