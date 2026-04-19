@extends('layouts.app')

@section('title', 'Управление пользователями')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold flame-text">👥 Управление пользователями</h1>
    <p class="text-purple-300/70">Всего пользователей: {{ $users->total() }}</p>
</div>

<div class="forum-card rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead class="bg-purple-900/50">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Имя</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Роль</th>
                <th class="p-3 text-left">Тем</th>
                <th class="p-3 text-left">Сообщений</th>
                <th class="p-3 text-left">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-b border-purple-800/30 hover:bg-purple-900/20">
                <td class="p-3">{{ $user->id }}</td>
                <td class="p-3">{{ $user->name }}</td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3">
                    @if($user->isAdmin())
                        <span class="text-red-400">👑 Админ</span>
                    @elseif($user->isModerator())
                        <span class="text-purple-400">🛡️ Модератор</span>
                    @else
                        <span class="text-green-400">👤 Пользователь</span>
                    @endif
                </td>
                <td class="p-3">{{ $user->topics_count }}</td>
                <td class="p-3">{{ $user->posts_count }}</td>
                <td class="p-3">
                    <form action="{{ route('admin.users.toggle-role', $user) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="cosmic-link text-sm">Сменить роль</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $users->links() }}
</div>
@endsection