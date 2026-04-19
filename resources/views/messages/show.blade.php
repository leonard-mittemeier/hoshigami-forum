@extends('layouts.app')

@section('title', 'Диалог с ' . $otherUser->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold flame-text">
            💬 Диалог с {{ $otherUser->name }}
        </h1>
        <a href="{{ route('messages.index') }}" class="fire-link">← Назад</a>
    </div>

    <div class="forum-card rounded-2xl overflow-hidden">
        <div id="messages-container" class="h-96 overflow-y-auto p-4 space-y-3">
            @foreach($messages as $msg)
                <div class="flex {{ $msg->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[70%] {{ $msg->user_id == Auth::id() ? 'bg-orange-600/50' : 'bg-purple-900/50' }} rounded-lg p-3">
                        @if($msg->user_id != Auth::id())
                            <div class="text-xs text-orange-300/70 mb-1">{{ $msg->user->name }}</div>
                        @endif
                        <p class="text-white">{{ $msg->content }}</p>
                        <div class="text-xs text-orange-300/40 mt-1 text-right">
                            {{ $msg->created_at->format('H:i d.m.Y') }}
                            @if($msg->is_read && $msg->user_id != Auth::id())
                                <span class="ml-2">✓✓</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <form action="{{ route('messages.store', $conversation) }}" method="POST" class="p-4 border-t border-orange-800/30 bg-orange-900/20">
            @csrf
            <div class="flex gap-2">
                <textarea name="content" 
                          rows="3" 
                          placeholder="Введите сообщение..." 
                          class="flex-1 px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg focus:outline-none focus:border-orange-300 text-white placeholder-orange-300/50 resize-none"
                          required></textarea>
                <button type="submit" class="fire-button px-6 py-2 rounded-lg text-white font-semibold h-fit">
                    Отправить
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Автоскролл вниз при загрузке
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;
    
    // Обновление страницы для проверки новых сообщений
    setInterval(() => {
        location.reload();
    }, 30000);
</script>
@endsection