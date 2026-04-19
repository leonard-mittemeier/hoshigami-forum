@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<!-- Шапка форума -->
<div class="forum-card rounded-2xl p-6 mb-8 text-center">
    <h1 class="text-3xl font-bold flame-text mb-2">🔥 Добро пожаловать на форум Шаман Кинг! 🔥</h1>
    <p class="text-purple-200/80">Крупнейшее русскоязычное сообщество фанатов Shaman King</p>
    <div class="flex justify-center gap-6 mt-4 text-sm text-purple-300/60">
        <span>👥 Пользователей: {{ \App\Models\User::count() }}</span>
        <span>📝 Тем: {{ \App\Models\Topic::count() }}</span>
        <span>💬 Сообщений: {{ \App\Models\Post::count() }}</span>
    </div>
</div>

@foreach($categories as $category)
    <div class="mb-6">
        <!-- Заголовок раздела -->
        <div class="bg-gradient-to-r from-purple-900/50 to-pink-900/50 rounded-t-xl p-3 px-4">
            <h2 class="text-xl font-bold text-purple-300">
                {{ $category->icon }} {{ $category->name }}
            </h2>
            <p class="text-xs text-purple-300/50">{{ $category->description }}</p>
        </div>
        
        <!-- Таблица подразделов -->
        <div class="forum-card rounded-b-xl overflow-hidden">
            <table class="w-full">
                @forelse($category->children as $child)
                    <tr class="border-b border-purple-800/30 hover:bg-purple-900/20 transition">
                        <td class="p-4 w-12 text-2xl text-center">
                            {{ $child->icon }}
                        </td>
                        <td class="p-4">
                            <a href="{{ route('categories.show', $child) }}" class="text-lg font-semibold cosmic-link hover:text-purple-300">
                                {{ $child->name }}
                            </a>
                            <p class="text-xs text-purple-300/50 mt-1">{{ $child->description }}</p>
                        </td>
                        <td class="p-4 text-center w-24">
                            <div class="text-sm font-bold text-purple-300">{{ $child->topics_count }}</div>
                            <div class="text-xs text-purple-300/50">тем</div>
                        </td>
                        <td class="p-4 text-center w-24">
                            <div class="text-sm font-bold text-purple-300">{{ $child->topics->sum('posts_count') ?? 0 }}</div>
                            <div class="text-xs text-purple-300/50">сообщений</div>
                        </td>
                        <td class="p-4 w-48">
                            @php
                                $lastTopic = $child->topics()->with('latestPost.user')->latest()->first();
                            @endphp
                            @if($lastTopic && $lastTopic->latestPost)
                                <div class="text-xs">
                                    <a href="{{ route('topics.show', $lastTopic) }}" class="cosmic-link">
                                        {{ Str::limit($lastTopic->title, 25) }}
                                    </a>
                                </div>
                                <div class="text-xs text-purple-300/50 mt-1">
                                    от {{ $lastTopic->latestPost->user->name }}<br>
                                    {{ $lastTopic->latestPost->created_at->diffForHumans() }}
                                </div>
                            @else
                                <div class="text-xs text-purple-300/50">Нет сообщений</div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-purple-300/50">
                            В этом разделе пока нет подкатегорий
                        </td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>
@endforeach

<!-- Статистика форума -->
<div class="forum-card rounded-2xl p-4 mt-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
        <div>
            <div class="text-2xl font-bold flame-text">{{ \App\Models\Topic::count() }}</div>
            <div class="text-xs text-purple-300/60">Тем</div>
        </div>
        <div>
            <div class="text-2xl font-bold flame-text">{{ \App\Models\Post::count() }}</div>
            <div class="text-xs text-purple-300/60">Сообщений</div>
        </div>
        <div>
            <div class="text-2xl font-bold flame-text">{{ \App\Models\User::count() }}</div>
            <div class="text-xs text-purple-300/60">Пользователей</div>
        </div>
        <div>
            @php
                $lastUser = \App\Models\User::latest()->first();
            @endphp
            <div class="text-sm font-bold text-purple-300">{{ $lastUser->name ?? '—' }}</div>
            <div class="text-xs text-purple-300/60">Последний участник</div>
        </div>
    </div>
</div>
@endsection