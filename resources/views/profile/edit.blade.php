@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold flame-text mb-6">Мой профиль</h1>

    @if(session('success'))
        <div class="bg-orange-600/90 text-white px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="forum-card rounded-2xl p-6">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-orange-200 mb-2">👤 Имя пользователя</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-orange-200 mb-2">📧 Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg" required>
            </div>

            <div class="border-t border-orange-800/30 my-6 pt-6">
                <h3 class="text-lg font-semibold mb-4">🔐 Смена пароля</h3>
                <div class="mb-4">
                    <label class="block text-orange-200 mb-2">Текущий пароль</label>
                    <input type="password" name="current_password" class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-orange-200 mb-2">Новый пароль</label>
                    <input type="password" name="new_password" class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-orange-200 mb-2">Подтверждение нового пароля</label>
                    <input type="password" name="new_password_confirmation" class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg">
                </div>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('forum.index') }}" class="fire-link">← На главную</a>
                <button type="submit" class="fire-button px-6 py-2 rounded-lg text-white">Сохранить</button>
            </div>
        </form>
    </div>
</div>
@endsection