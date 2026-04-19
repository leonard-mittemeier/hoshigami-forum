@extends('layouts.app')

@section('title', 'Личные сообщения')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold flame-text">💬 Личные сообщения</h1>
        <a href="{{ route('forum.index') }}" class="fire-link">← На главную</a>
    </div>

    @if($conversations->count() > 0)
        <div class="forum-card rounded-2xl overflow-hidden">
            @foreach($conversations as $conv)
                @php
                    $otherUser = $conv->getOtherUser(Auth::id());
                    $unread = $conv->unreadCount(Auth::id());
                @endphp
                <a href="{{ route('messages.show', $conv) }}" class="block border-b border-orange-800/30 hover:bg-orange-900/20 transition">
                    <div class="p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3 flex-1">
                            <div class="text-3xl">👤</div>
                            <div class="flex-1">
                                <div class="font-semibold text-orange-200">
                                    {{ $otherUser->name }}
                                    @if($unread > 0)
                                        <span class="ml-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">новых: {{ $unread }}</span>
                                    @endif
                                </div>
                                @if($conv->lastMessage)
                                    <div class="text-sm text-orange-300/50 truncate">
                                        {{ Str::limit($conv->lastMessage->content, 50) }}
                                    </div>
                                    <div class="text-xs text-orange-400/40 mt-1">
                                        {{ $conv->lastMessage->created_at->diffForHumans() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="text-orange-400">→</div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="fire-card rounded-2xl p-8 text-center">
            <p class="text-orange-300/70">😢 У вас пока нет диалогов</p>
            <p class="text-orange-300/50 text-sm mt-2">Напишите кому-нибудь из пользователей!</p>
            <a href="{{ route('forum.index') }}" class="fire-link mt-4 inline-block">Вернуться на форум</a>
        </div>
    @endif
</div>
@endsection