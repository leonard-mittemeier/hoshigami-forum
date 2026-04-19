const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const cors = require('cors');
const path = require('path');

const app = express();
app.use(cors());
app.use(express.json());

const server = http.createServer(app);
const io = socketIo(server, {
    cors: {
        origin: "http://127.0.0.1:8000",
        methods: ["GET", "POST"],
        credentials: true
    }
});

// Хранилище сообщений (в памяти)
let messages = [];
let onlineUsers = new Map();

// Админка чата (статистика)
app.get('/api/chat/stats', (req, res) => {
    res.json({
        online: onlineUsers.size,
        totalMessages: messages.length,
        messagesToday: messages.filter(m => {
            return new Date(m.timestamp).toDateString() === new Date().toDateString();
        }).length
    });
});

io.on('connection', (socket) => {
    console.log('🔥 Новый пользователь подключился:', socket.id);
    
    // Авторизация пользователя
    socket.on('user join', (userData) => {
        socket.userId = userData.id;
        socket.userName = userData.name;
        onlineUsers.set(socket.id, {
            id: userData.id,
            name: userData.name,
            socketId: socket.id,
            joinTime: new Date()
        });
        
        // Отправляем историю сообщений новому пользователю
        socket.emit('chat history', messages.slice(-50));
        
        // Рассылаем всем обновленный список онлайн
        io.emit('online users', Array.from(onlineUsers.values()).map(u => ({
            id: u.id,
            name: u.name
        })));
        
        // Отправляем приветственное сообщение
        socket.emit('chat message', {
            id: Date.now(),
            user: 'Система',
            text: `🔥 Добро пожаловать в чат, ${userData.name}!`,
            time: new Date().toLocaleTimeString(),
            avatar: '🤖',
            system: true,
            timestamp: new Date().toISOString()
        });
        
        console.log(`✅ Пользователь ${userData.name} присоединился к чату`);
    });
    
    // Обработка нового сообщения
    socket.on('chat message', (data) => {
        const message = {
            id: Date.now(),
            user: data.user,
            text: data.text,
            time: new Date().toLocaleTimeString(),
            avatar: data.avatar || '👤',
            userId: data.userId,
            timestamp: new Date().toISOString()
        };
        
        messages.push(message);
        
        // Ограничиваем историю 200 сообщениями
        if (messages.length > 200) {
            messages = messages.slice(-200);
        }
        
        // Рассылаем сообщение всем
        io.emit('chat message', message);
        console.log(`💬 ${data.user}: ${data.text.substring(0, 50)}`);
    });
    
    // Обработка печатания
    socket.on('typing', (data) => {
        socket.broadcast.emit('user typing', {
            user: data.user,
            isTyping: data.isTyping
        });
    });
    
    // Отключение пользователя
    socket.on('disconnect', () => {
        const user = onlineUsers.get(socket.id);
        if (user) {
            console.log(`👋 Пользователь ${user.name} отключился`);
            onlineUsers.delete(socket.id);
            
            // Рассылаем обновленный список онлайн
            io.emit('online users', Array.from(onlineUsers.values()).map(u => ({
                id: u.id,
                name: u.name
            })));
            
            // Отправляем сообщение о выходе
            io.emit('chat message', {
                id: Date.now(),
                user: 'Система',
                text: `👋 ${user.name} покинул чат`,
                time: new Date().toLocaleTimeString(),
                avatar: '🤖',
                system: true,
                timestamp: new Date().toISOString()
            });
        }
    });
});

const PORT = process.env.PORT || 3001;
server.listen(PORT, () => {
    console.log(`
    ╔═══════════════════════════════════════╗
    ║   🔥 ЧАТ-СЕРВЕР ЗАПУЩЕН! 🔥          ║
    ║   Порт: ${PORT}                           ║
    ║   URL: http://localhost:${PORT}          ║
    ╚═══════════════════════════════════════╝
    `);
});