@extends('layouts.app')

@section('title', 'Управление разделами')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold flame-text">📁 Управление разделами</h1>
    <p class="text-purple-300/70">Управление категориями форума</p>
</div>

<div class="forum-card rounded-2xl p-6">
    <p class="text-purple-300/70">Разделы форума успешно загружены. Всего категорий: {{ \App\Models\Category::count() }}</p>
    <div class="mt-4">
        <a href="{{ route('forum.index') }}" class="cosmic-link">← Вернуться на главную</a>
    </div>
</div>
@endsection