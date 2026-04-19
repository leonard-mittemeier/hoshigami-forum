@extends('layouts.app')

@section('title', 'Вход - Портал')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="cosmic-card w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 animate-pulse">🔮✨🌙</div>
            <h1 class="text-3xl font-bold magic-text">
                Добро пожаловать
            </h1>
            <p class="text-purple-200/70 mt-2 text-sm">
                Войди в мир духов
            </p>
        </div>
        
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            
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
            </div>
            
            <div class="mb-6">
                <label for="password" class="block text-purple-200 text-sm font-bold mb-2">
                    🔐 Пароль
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-purple-400">🔑</span>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="w-full pl-10 pr-3 py-3 bg-purple-900/30 border border-purple-500 rounded-xl focus:outline-none focus:border-purple-300 focus:ring-2 focus:ring-purple-500/50 text-white placeholder-purple-300/50 transition"
                           placeholder="Твой пароль"
                           required>
                </div>
            </div>
            
            @if($errors->any())
                <div class="mb-4 text-red-400 text-sm text-center">
                    {{ $errors->first() }}
                </div>
            @endif
            
            <button type="submit" class="cosmic-button w-full text-white py-3 rounded-xl font-bold text-lg transition transform hover:scale-105">
                ✨ Войти в портал ✨
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-purple-200/60 text-sm">
                Нет аккаунта?
                <a href="{{ route('register') }}" class="cosmic-link font-semibold transition">
                    Создать портал →
                </a>
            </p>
        </div>
        
        <div class="mt-6 text-center text-purple-300/40 text-xs">
            <p>⚡ Сила духов ждет тебя ⚡</p>
        </div>
    </div>
</div>
@endsection