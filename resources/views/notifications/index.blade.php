@extends('layouts.app')

@section('title', 'Уведомления')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flame-text">🔔 Уведомления</h1>
        <div class="flex gap-3">
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="fire-link text-sm">Отметить все как прочитанные</button>
            </form>
            <a href="{{ route('forum.index') }}" class="fire-link">← На главную</a>
        </div>
    </div>

    @if($notifications->count() > 0)
        <div class="forum-card rounded-2xl overflow-hidden">
            @foreach($notifications as $notif)
                <div class="border-b border-orange-800/30 {{ !$notif->is_read ? 'bg-orange-900/30' : '' }}">
                    <form action="{{ route('notifications.read', $notif) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left p-4 hover:bg-orange-900/20 transition">
                            <div class="flex items-start gap-3">
                                <div class="text-2xl">
                                    @if($notif->type == 'message') 💬
                                    @elseif($notif->type == 'reply') 📝
                                    @elseif($notif->type == 'mention') @
                                    @else 🔔
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold text-orange-200">
                                        {{ $notif->fromUser->name }}
                                    </div>
                                    <div class="text-sm text-orange-300/70">
                                        {{ $notif->content ?? 'Новое уведомление' }}
                                    </div>
                                    <div class="text-xs text-orange-400/40 mt-1">
                                        {{ $notif->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                @if(!$notif->is_read)
                                    <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                @endif
                            </div>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @else
        <div class="fire-card rounded-2xl p-8 text-center">
            <p class="text-orange-300/70">😢 У вас нет уведомлений</p>
        </div>
    @endif
</div>
@endsection