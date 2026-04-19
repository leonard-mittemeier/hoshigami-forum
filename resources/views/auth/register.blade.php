@extends('layouts.app')

@php
    use App\Helpers\CaptchaHelper;
    $captchaQuestion = CaptchaHelper::getRandomQuestion();
@endphp

@section('title', 'Регистрация - Портал в другой мир')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="cosmic-card w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 animate-pulse">🌌✨🔮</div>
            <h1 class="text-3xl font-bold magic-text">
                Открой портал
            </h1>
            <p class="text-purple-200/70 mt-2 text-sm">
                Присоединяйся к миру духов
            </p>
        </div>
        
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            
            <!-- ========== HONEYPOT ЗАЩИТА ========== -->
            <!-- Скрытое поле-ловушка для ботов -->
            <div style="position: absolute; left: -9999px; top: -9999px;" aria-hidden="true">
                <label for="website_url">Website (не заполнять)</label>
                <input type="text" 
                       name="website_url" 
                       id="website_url"
                       value=""
                       tabindex="-1"
                       autocomplete="off">
            </div>
            
            <!-- Скрытое поле с временем начала заполнения формы -->
            <input type="hidden" 
                   name="form_start_time" 
                   value="{{ time() }}">
            <!-- ========== КОНЕЦ HONEYPOT ========== -->
            
            <div class="mb-5">
                <label for="name" class="block text-purple-200 text-sm font-bold mb-2">
                    ⭐ Твоё имя
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-purple-400">👤</span>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}"
                           class="w-full pl-10 pr-3 py-3 bg-purple-900/30 border border-purple-500 rounded-xl focus:outline-none focus:border-purple-300 focus:ring-2 focus:ring-purple-500/50 text-white placeholder-purple-300/50 transition"
                           placeholder="Как к тебе обращаться?"
                           required>
                </div>
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-5">
                <label for="email" class="block text-purple-200 text-sm font-bold mb-2">
                    📧 Email
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-purple-400">✉️</span>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           value="{{ old('email') }}"
                           class="w-full pl-10 pr-3 py-3 bg-purple-900/30 border border-purple-500 rounded-xl focus:outline-none focus:border-purple-300 focus:ring-2 focus:ring-purple-500/50 text-white placeholder-purple-300/50 transition"
                           placeholder="Твой email"
                           required>
                </div>
                @error('email')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-5">
                <label for="password" class="block text-purple-200 text-sm font-bold mb-2">
                    🔐 Пароль
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-purple-400">🔑</span>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="w-full pl-10 pr-3 py-3 bg-purple-900/30 border border-purple-500 rounded-xl focus:outline-none focus:border-purple-300 focus:ring-2 focus:ring-purple-500/50 text-white placeholder-purple-300/50 transition"
                           placeholder="Придумай пароль"
                           required>
                </div>
                @error('password')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="password_confirmation" class="block text-purple-200 text-sm font-bold mb-2">
                    ✅ Подтверждение
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-purple-400">✨</span>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation" 
                           class="w-full pl-10 pr-3 py-3 bg-purple-900/30 border border-purple-500 rounded-xl focus:outline-none focus:border-purple-300 focus:ring-2 focus:ring-purple-500/50 text-white placeholder-purple-300/50 transition"
                           placeholder="Повтори пароль"
                           required>
                </div>
            </div>
            
            <!-- ========== КАПЧА С ВОПРОСОМ ========== -->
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

            
            @if($errors->any() && !$errors->has('name') && !$errors->has('email') && !$errors->has('password') && !$errors->has('hao_cat_answer'))
                <div class="mb-4 text-red-400 text-sm text-center">
                    @foreach($errors->all() as $error)
                        <p>⚠️ {{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <button type="submit" class="cosmic-button w-full text-white py-3 rounded-xl font-bold text-lg transition transform hover:scale-105">
                🌟 Открыть портал 🌟
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-purple-200/60 text-sm">
                Уже есть аккаунт?
                <a href="{{ route('login') }}" class="cosmic-link font-semibold transition">
                    Вернуться в мир живых →
                </a>
            </p>
        </div>
        
        <div class="mt-6 text-center text-purple-300/40 text-xs">
            <p>⭐ Присоединяйся к великим шаманам ⭐</p>
        </div>
    </div>
</div>
@endsection