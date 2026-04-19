@extends('layouts.app')

@section('title', 'Чат')

@section('content')
<meta name="user-id" content="{{ Auth::id() }}">
<meta name="user-name" content="{{ Auth::user()->name ?? 'Гость' }}">

<div class="flex flex-col lg:flex-row gap-6">
    <!-- Основная область чата -->
    <div class="flex-1">
        <div class="fire-card rounded-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-orange-900/50 to-red-900/50 p-4 border-b border-orange-500/30">
                <h1 class="text-2xl font-bold flame-text">💬 Общий чат</h1>
                <p class="text-orange-300/70 text-sm">Общайтесь в реальном времени с другими участниками форума</p>
            </div>
            
            <div id="chat-messages" class="h-96 overflow-y-auto p-4 space-y-2">
                <div class="text-center text-orange-300/50 py-8">
                    <div class="animate-pulse">🔥 Подключение к чату... 🔥</div>
                </div>
            </div>
            
            <div id="typing-indicator" class="px-4 py-1 h-6"></div>
            
            <div class="p-4 border-t border-orange-500/30 bg-orange-900/20">
                <div class="flex gap-2">
                    <input type="text" 
                           id="chat-input" 
                           placeholder="{{ Auth::check() ? 'Введите сообщение...' : 'Войдите, чтобы участвовать в чате' }}" 
                           class="flex-1 px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg focus:outline-none focus:border-orange-300 text-white placeholder-orange-300/50"
                           {{ Auth::check() ? '' : 'disabled' }}>
                    <button id="send-btn" 
                            class="fire-button px-6 py-2 rounded-lg text-white font-semibold"
                            {{ Auth::check() ? '' : 'disabled' }}>
                        Отправить
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Сайдбар чата -->
    <div class="lg:w-80">
        <div class="forum-card rounded-2xl p-4">
            <h3 class="text-lg font-bold flame-text mb-3 flex items-center">
                🟢 Онлайн
                <span id="online-count" class="ml-2 text-sm text-orange-300">0</span>
            </h3>
            <div id="online-users-list" class="space-y-2 max-h-64 overflow-y-auto">
                <div class="text-center text-orange-300/50 py-4">Загрузка...</div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script src="{{ asset('js/chat.js') }}"></script>
@endsection