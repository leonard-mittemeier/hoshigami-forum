@extends('layouts.app')

@section('title', 'Поиск: ' . $query)

@section('content')
<div class="mb-6">
    <a href="{{ route('forum.index') }}" class="fire-link transition">← На главную</a>
</div>

<div class="fire-card rounded-2xl p-6 mb-6">
    <h1 class="text-2xl font-bold flame-text mb-4">🔍 Результаты поиска: "{{ $query }}"</h1>
    <p class="text-orange-300/70">Найдено тем: {{ $topics->total() }}</p>
</div>

@if($topics->count() > 0)
    <div class="forum-card rounded-2xl overflow-hidden">
        @foreach($topics as $topic)
            <div class="border-b border-orange-800/30 p-4 hover:bg-orange-900/20 transition">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold">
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
                        <div class="text-sm text-orange-300/60 mt-1">
                            Раздел: <a href="{{ route('categories.show', $topic->category) }}" class="fire-link">{{ $topic->category->name }}</a> •
                            Автор: {{ $topic->user->name }} •
                            {{ $topic->created_at->diffForHumans() }}
                        </div>
                        <div class="text-sm text-orange-300/40 mt-1">
                            💬 {{ $topic->posts_count }} ответов • 👁️ {{ $topic->views }} просмотров
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="mt-6">
        {{ $topics->appends(['q' => $query])->links() }}
    </div>
@else
    <div class="fire-card rounded-2xl p-8 text-center">
        <p class="text-orange-300/70">😢 По запросу "{{ $query }}" ничего не найдено</p>
        <a href="{{ route('forum.index') }}" class="fire-link mt-4 inline-block">Вернуться на главную</a>
    </div>
@endif
@endsection