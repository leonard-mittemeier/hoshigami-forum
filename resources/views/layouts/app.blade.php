<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Шаман Кинг Форум - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Фон с Хао */
        body {
            background-image: url('/images/fire/Hao1250.jpg');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            position: relative;
            min-height: 100vh;
        }
        
        /* Темная накладка для читаемости */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 0;
        }
        
        /* Карточки с огненным эффектом */
        .forum-card {
            background: rgba(30, 15, 10, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 100, 0, 0.4);
            transition: all 0.3s;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
        }
        
        .forum-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 100, 0, 0.8);
            box-shadow: 0 15px 40px rgba(255, 100, 0, 0.3);
            background: rgba(30, 15, 10, 0.9);
        }
        
        /* Огненный текст */
        .flame-text {
            background: linear-gradient(135deg, #ff9900, #ff3300);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: flameGlow 1.5s ease-in-out infinite;
        }
        
        @keyframes flameGlow {
            0%, 100% { 
                text-shadow: 0 0 5px rgba(255, 100, 0, 0.5);
            }
            50% { 
                text-shadow: 0 0 20px rgba(255, 100, 0, 0.8);
            }
        }
        
        /* Огненная навигация */
        .nav-fire {
            background: rgba(20, 10, 5, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid #ff6600;
            box-shadow: 0 2px 20px rgba(255, 100, 0, 0.3);
            position: relative;
            z-index: 10;
        }
        
        /* Огненные кнопки */
        .fire-button {
            background: linear-gradient(135deg, #ff6600, #ff3300);
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(255, 100, 0, 0.5);
        }
        
        .fire-button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(255, 100, 0, 0.8);
        }
        
        /* Огненные ссылки */
        .fire-link {
            color: #ff9966;
            transition: all 0.3s;
        }
        
        .fire-link:hover {
            color: #ff6600;
            text-shadow: 0 0 5px rgba(255, 100, 0, 0.5);
        }
        
        /* Огненная карточка для форм */
        .fire-card {
            background: rgba(30, 15, 10, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 100, 0, 0.5);
            border-radius: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 30px rgba(255, 100, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        /* Эффект искр внутри карточки */
        .fire-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 100, 0, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: sparkDrift 20s linear infinite;
            pointer-events: none;
        }
        
        @keyframes sparkDrift {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        /* Искры костра */
        .spark {
            position: fixed;
            width: 3px;
            height: 3px;
            background: #ff6600;
            border-radius: 50%;
            pointer-events: none;
            animation: sparkRise 2s ease-out forwards;
            z-index: 1;
        }
        
        @keyframes sparkRise {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
            100% {
                transform: translateY(-200px) scale(0);
                opacity: 0;
            }
        }
        
        /* Полоса прокрутки */
        ::-webkit-scrollbar {
            width: 10px;
            background: #2c1a0f;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a0b05;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff6600, #ff3300);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #ff6600;
        }
        
        /* Таблицы в админке */
        table {
            color: #ffcc99;
        }
        
        th {
            color: #ff9966;
        }
        
        td {
            border-bottom-color: rgba(255, 100, 0, 0.2);
        }
        
        /* Пагинация */
        .pagination .page-link {
            background: rgba(30, 15, 10, 0.7);
            border-color: #ff6600;
            color: #ff9966;
        }
        
        .pagination .page-link:hover {
            background: rgba(255, 100, 0, 0.3);
        }
        
        /* Баннер для забаненных пользователей */
        .banned-banner {
            background: linear-gradient(135deg, #8b0000, #ff3300);
            color: white;
            text-align: center;
            padding: 10px;
            position: sticky;
            top: 64px;
            z-index: 45;
            font-weight: bold;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .banned-banner small {
            font-size: 12px;
            opacity: 0.9;
        }
        
        /* ========== HONEYPOT - скрываем от людей, видно ботам ========== */
        .honeypot-field {
            position: absolute;
            left: -9999px;
            top: -9999px;
            opacity: 0;
            pointer-events: none;
            height: 0;
            width: 0;
            overflow: hidden;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Баннер для забаненных пользователей -->
    @auth
        @if(auth()->user()->isBanned())
            <div class="banned-banner">
                ⚠️ ВАШ АККАУНТ ЗАБЛОКИРОВАН ⚠️
                @if(auth()->user()->ban_reason)
                    <br><small>Причина: {{ auth()->user()->ban_reason }}</small>
                @endif
                <br><small>Вы не можете создавать темы, писать сообщения и редактировать профиль</small>
            </div>
        @endif
    @endauth

    <nav class="nav-fire sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('forum.index') }}" class="text-2xl font-bold flame-text">
                        🔥 Шаман Кинг Форум 🔥
                    </a>
                </div>
                
                <!-- ПОИСК -->
                <div class="hidden md:block">
                    <form action="{{ route('search') }}" method="GET" class="relative">
                        <input type="text" 
                               name="q" 
                               placeholder="🔍 Поиск по форуму..." 
                               class="bg-orange-900/50 border border-orange-500 rounded-lg px-4 py-1.5 text-sm text-white placeholder-orange-300/50 focus:outline-none focus:border-orange-300 w-64">
                        <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-orange-300">
                            🔍
                        </button>
                    </form>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="flex items-center space-x-4">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="fire-link transition">👑 Админка</a>
                            @endif
                            <span class="text-xs {{ auth()->user()->rank['color'] }}">
                                {{ auth()->user()->rank['name'] }}
                            </span>
                            
                            <!-- Иконка сообщений -->
                            <a href="{{ route('messages.index') }}" class="fire-link transition relative">
                                💬
                                @if(auth()->check() && auth()->user()->unreadMessagesCount() > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ auth()->user()->unreadMessagesCount() }}
                                    </span>
                                @endif
                            </a>
                            
                            <!-- Иконка уведомлений -->
                            <a href="{{ route('notifications.index') }}" class="fire-link transition relative">
                                🔔
                                @if(auth()->check() && auth()->user()->unreadNotificationsCount() > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ auth()->user()->unreadNotificationsCount() }}
                                    </span>
                                @endif
                            </a>
                            
                            <a href="{{ route('chat.index') }}" class="fire-link transition">💬 Чат</a>
                            <a href="{{ route('profile.edit') }}" class="fire-link transition">
                                👤 {{ Auth::user()->name }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="fire-link transition">🚪 Выйти</button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('chat.index') }}" class="fire-link transition">💬 Чат</a>
                            <a href="{{ route('login') }}" class="fire-link transition">🔑 Вход</a>
                            <a href="{{ route('register') }}" class="fire-link transition">📝 Регистрация</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-8 px-4 relative z-10">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Основной контент -->
            <div class="flex-1">
                @if(session('success'))
                    <div class="bg-gradient-to-r from-orange-600/90 to-red-600/90 text-white px-6 py-3 rounded-lg mb-6 shadow-lg animate-pulse">
                        ✨ {{ session('success') }} ✨
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-600/90 text-white px-6 py-3 rounded-lg mb-6 shadow-lg">
                        ⚠️ {{ session('error') }} ⚠️
                    </div>
                @endif

                @yield('content')
            </div>
            
            <!-- Сайдбар -->
            <div class="lg:w-80">
                @include('partials.sidebar')
            </div>
        </div>
    </main>

    <footer class="text-center text-orange-300/60 py-6 mt-12 relative z-10">
        <p>🔥 Шаман Кинг Форум | У священного костра 🔥</p>
        <p class="text-sm mt-2">"Пламя духов освещает путь"</p>
    </footer>

    <script>
        // Создание искр костра
        function createSpark() {
            const spark = document.createElement('div');
            spark.className = 'spark';
            spark.style.left = Math.random() * window.innerWidth + 'px';
            spark.style.bottom = '0px';
            spark.style.width = Math.random() * 5 + 2 + 'px';
            spark.style.height = spark.style.width;
            
            // Случайный цвет искры (от желтого до красного)
            const colors = ['#ff9900', '#ff6600', '#ff3300', '#ffcc00'];
            spark.style.background = colors[Math.floor(Math.random() * colors.length)];
            
            document.body.appendChild(spark);
            
            setTimeout(() => {
                spark.remove();
            }, 2000);
        }
        
        setInterval(createSpark, 80);
    </script>
</body>
</html>