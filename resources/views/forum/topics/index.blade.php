@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('forum.index') }}" class="fire-link transition">← На главную</a>
</div>

<div class="fire-card rounded-2xl p-6 mb-6">
    <div class="flex items-center">
        <span class="text-6xl mr-6">{{ $category->icon ?? '📁' }}</span>
        <div>
            <h1 class="text-3xl font-bold flame-text">{{ $category->name }}</h1>
            <p class="text-orange-300/70 mt-2">{{ $category->description }}</p>
        </div>
    </div>
</div>

@auth
    <div class="mb-6 text-right">
        <a href="{{ route('categories.topics.create', $category) }}" class="fire-button text-white px-6 py-3 rounded-xl inline-block shadow-lg">
            🔥 Создать новую тему 🔥
        </a>
    </div>
@endauth

<div class="forum-card rounded-2xl overflow-hidden">
    @forelse($topics as $topic)
        <div class="border-b border-orange-800/30 p-5 hover:bg-orange-900/20 transition">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-xl font-semibold">
                        <a href="{{ route('topics.show', $topic) }}" class="fire-link hover:text-orange-300">
                            {{ $topic->title }}
                        </a>
                        @if($topic->is_pinned)
                            <span class="ml-2 text-xs bg-orange-600/50 text-orange-200 px-2 py-1 rounded">📌 Закреплено</span>
                        @endif
                        @if($topic->is_locked)
                            <span class="ml-2 text-xs bg-red-600/50 text-red-200 px-2 py-1 rounded">🔒 Закрыто</span>
                        @endif
                    </h3>
                    <div class="text-sm text-orange-300/60 mt-2">
                        👤 {{ $topic->user->name }} | 
                        📅 {{ $topic->created_at->diffForHumans() }} | 
                        👁️ {{ $topic->views }} просмотров
                    </div>
                </div>
                <div class="text-sm text-orange-300/60 text-right">
                    @if($topic->latestPost)
                        <div>💬 {{ $topic->posts_count ?? 0 }} ответов</div>
                        <div>Последний: {{ $topic->latestPost->created_at->diffForHumans() }}</div>
                        <div>от {{ $topic->latestPost->user->name }}</div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="p-8 text-center text-orange-300/60">
            <p class="text-xl">😢 В этой категории пока нет тем</p>
            @auth
                <p class="mt-2">Будьте первым, кто начнет обсуждение!</p>
            @else
                <p class="mt-2"><a href="{{ route('login') }}" class="fire-link">Войдите</a> или <a href="{{ route('register') }}" class="fire-link">зарегистрируйтесь</a>, чтобы создать тему</p>
            @endauth
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $topics->links() }}
</div>
@endsection