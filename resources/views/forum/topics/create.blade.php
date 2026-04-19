@extends('layouts.app')

@section('title', 'Создать тему')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('categories.show', $category) }}" class="fire-link transition">← Назад к категории</a>
    </div>
    
    <h1 class="text-2xl font-bold flame-text mb-6">Создать новую тему в {{ $category->name }}</h1>
    
    <form method="POST" action="{{ route('categories.topics.store', $category) }}">
        @csrf
        
        <!-- ========== HONEYPOT ЗАЩИТА ========== -->
        <div style="position: absolute; left: -9999px; top: -9999px;" aria-hidden="true">
            <label for="website_url">Website (не заполнять)</label>
            <input type="text" 
                   name="website_url" 
                   id="website_url"
                   value=""
                   tabindex="-1"
                   autocomplete="off">
        </div>
        <input type="hidden" name="form_start_time" value="{{ time() }}">
        <!-- ========== КОНЕЦ HONEYPOT ========== -->
        
        <div class="mb-4">
            <label for="title" class="block text-orange-200 text-sm font-bold mb-2">Заголовок темы</label>
            <input type="text" 
                   name="title" 
                   id="title" 
                   class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg focus:outline-none focus:border-orange-300 text-white placeholder-orange-300/50 transition" 
                   placeholder="Введите заголовок"
                   required>
            @error('title')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="content" class="block text-orange-200 text-sm font-bold mb-2">Сообщение</label>
            <textarea name="content" 
                      id="content" 
                      rows="10" 
                      class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg focus:outline-none focus:border-orange-300 text-white placeholder-orange-300/50 transition" 
                      placeholder="Введите текст сообщения..."
                      required></textarea>
            @error('content')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- ========== КАПЧА С ВОПРОСОМ ========== -->
        @php
            use App\Helpers\CaptchaHelper;
            $captchaQuestion = CaptchaHelper::getRandomQuestion();
        @endphp
        <div class="mb-4">
            <label for="hao_cat_answer" class="block text-orange-200 text-sm font-bold mb-2">
                🐱 Вопрос: {{ $captchaQuestion }}
            </label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-orange-400">🐾</span>
                <input type="text" 
                       name="hao_cat_answer" 
                       id="hao_cat_answer"
                       class="w-full pl-10 pr-3 py-2 bg-orange-900/50 border border-orange-500 rounded-lg focus:outline-none focus:border-orange-300 text-white placeholder-orange-300/50 transition"
                       placeholder="Напиши ответ..."
                       required>
            </div>
            @error('hao_cat_answer')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
            @if(session('captcha_error'))
                <p class="text-red-400 text-sm mt-1">{{ session('captcha_error') }}</p>
            @endif
        </div>
        <!-- ========== КОНЕЦ КАПЧИ ========== -->
        
        <div class="flex justify-between items-center">
            <button type="submit" class="fire-button px-6 py-2 rounded-lg text-white font-semibold">
                🔥 Создать тему 🔥
            </button>
        </div>
    </form>
</div>
@endsection