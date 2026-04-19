@extends('layouts.app')

@section('title', $topic->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('categories.show', $topic->category) }}" class="text-blue-600 hover:text-blue-800">← Назад к категории</a>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h1 class="text-2xl font-bold mb-2">{{ $topic->title }}</h1>
        <div class="text-sm text-gray-500 mb-4">
            Автор: {{ $topic->user->name }} | Создано: {{ $topic->created_at->diffForHumans() }} | Просмотров: {{ $topic->views }}
        </div>
    </div>
    
    @foreach($posts as $post)
        <div class="bg-white rounded-lg shadow p-6 mb-4">
            <div class="flex justify-between items-start mb-4">
                <div class="font-bold">{{ $post->user->name }}</div>
                <div class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</div>
            </div>
            <div class="prose max-w-none">
                {{ $post->content }}
            </div>
        </div>
    @endforeach
    
    <div class="mt-6">
        {{ $posts->links() }}
    </div>
    
    @auth
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h3 class="text-lg font-bold mb-4">Ваш ответ</h3>
            <form method="POST" action="{{ route('topics.posts.store', $topic) }}">
                @csrf
                <textarea name="content" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" required></textarea>
                <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Отправить ответ
                </button>
            </form>
        </div>
    @else
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mt-6">
            <a href="{{ route('login') }}" class="underline">Войдите</a> или 
            <a href="{{ route('register') }}" class="underline">зарегистрируйтесь</a>, чтобы оставить ответ.
        </div>
    @endauth
</div>
@endsection