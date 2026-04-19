@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold flame-text">👑 Админ-панель</h1>
    <p class="text-purple-300/70">Управление форумом Шаман Кинг</p>
</div>

<!-- Статистика -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    <div class="forum-card rounded-xl p-4 text-center">
        <div class="text-3xl mb-2">👥</div>
        <div class="text-2xl font-bold text-purple-300">{{ $stats['users'] }}</div>
        <div class="text-xs text-purple-300/50">Пользователей</div>
    </div>
    <div class="forum-card rounded-xl p-4 text-center">
        <div class="text-3xl mb-2">📝</div>
        <div class="text-2xl font-bold text-purple-300">{{ $stats['topics'] }}</div>
        <div class="text-xs text-purple-300/50">Тем</div>
    </div>
    <div class="forum-card rounded-xl p-4 text-center">
        <div class="text-3xl mb-2">💬</div>
        <div class="text-2xl font-bold text-purple-300">{{ $stats['posts'] }}</div>
        <div class="text-xs text-purple-300/50">Сообщений</div>
    </div>
    <div class="forum-card rounded-xl p-4 text-center">
        <div class="text-3xl mb-2">📁</div>
        <div class="text-2xl font-bold text-purple-300">{{ $stats['categories'] }}</div>
        <div class="text-xs text-purple-300/50">Разделов</div>
    </div>
    <div class="forum-card rounded-xl p-4 text-center">
        <div class="text-3xl mb-2">⭐</div>
        <div class="text-2xl font-bold text-purple-300">{{ $stats['active_users'] }}</div>
        <div class="text-xs text-purple-300/50">Активных</div>
    </div>
    <div class="forum-card rounded-xl p-4 text-center">
        <div class="text-3xl mb-2">📈</div>
        <div class="text-2xl font-bold text-purple-300">{{ $stats['new_topics_today'] }}</div>
        <div class="text-xs text-purple-300/50">Тем сегодня</div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="forum-card rounded-2xl p-5">
        <h2 class="text-xl font-bold mb-4 flame-text">👤 Новые пользователи</h2>
        @foreach($latestUsers as $user)
            <div class="flex justify-between items-center border-b border-purple-800/30 pb-2 mb-2">
                <div>
                    <span class="font-semibold">{{ $user->name }}</span>
                    <div class="text-xs text-purple-300/50">{{ $user->email }}</div>
                </div>
                <div class="text-xs text-purple-300/50">{{ $user->created_at->diffForHumans() }}</div>
            </div>
        @endforeach
        <div class="mt-4 text-right">
            <a href="{{ route('admin.users.index') }}" class="cosmic-link text-sm">Все пользователи →</a>
        </div>
    </div>
    
    <div class="forum-card rounded-2xl p-5">
        <h2 class="text-xl font-bold mb-4 flame-text">📝 Последние темы</h2>
        @foreach($latestTopics as $topic)
            <div class="border-b border-purple-800/30 pb-2 mb-2">
                <a href="{{ route('topics.show', $topic) }}" class="cosmic-link hover:text-purple-300">
                    {{ $topic->title }}
                </a>
                <div class="text-xs text-purple-300/50">
                    от {{ $topic->user->name }} • {{ $topic->created_at->diffForHumans() }}
                </div>
            </div>
        @endforeach
        <div class="mt-4 text-right">
            <a href="{{ route('admin.topics.index') }}" class="cosmic-link text-sm">Все темы →</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
    <a href="{{ route('admin.users.index') }}" class="forum-card rounded-xl p-4 text-center hover:border-purple-500 transition">
        <div class="text-3xl mb-2">👥</div>
        <div class="font-semibold">Управление пользователями</div>
    </a>
    <a href="{{ route('admin.categories.index') }}" class="forum-card rounded-xl p-4 text-center hover:border-purple-500 transition">
        <div class="text-3xl mb-2">📁</div>
        <div class="font-semibold">Управление разделами</div>
    </a>
    <a href="{{ route('admin.topics.index') }}" class="forum-card rounded-xl p-4 text-center hover:border-purple-500 transition">
        <div class="text-3xl mb-2">📝</div>
        <div class="font-semibold">Управление темами</div>
    </a>
</div>
@endsection