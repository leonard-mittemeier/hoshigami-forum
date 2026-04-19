@extends('layouts.app')

@section('title', 'Управление пользователями')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold flame-text">👥 Управление пользователями</h1>
    <p class="text-orange-300/70">Всего: {{ $users->total() }}</p>
</div>

<div class="forum-card rounded-2xl overflow-hidden overflow-x-auto">
    <table class="w-full">
        <thead class="bg-orange-900/50">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Имя</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Роль</th>
                <th class="p-3 text-left">Статус</th>
                <th class="p-3 text-left">Тем</th>
                <th class="p-3 text-left">Сообщений</th>
                <th class="p-3 text-left">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-b border-orange-800/30 hover:bg-orange-900/20 {{ $user->isBanned() ? 'bg-red-900/20' : '' }}">
                <td class="p-3">{{ $user->id }}</td>
                <td class="p-3">
                    {{ $user->name }}
                    @if($user->isBanned())
                        <span class="ml-2 text-xs bg-red-600/50 text-red-200 px-2 py-0.5 rounded">🔨 ЗАБАНЕН</span>
                    @endif
                </td>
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
                <td class="p-3">
                    @if($user->isBanned())
                        <span class="text-red-400 text-sm">🔨 Забанен</span>
                        @if($user->ban_reason)
                            <div class="text-xs text-orange-300/50 mt-1">Причина: {{ $user->ban_reason }}</div>
                        @endif
                    @else
                        <span class="text-green-400 text-sm">✅ Активен</span>
                    @endif
                </td>
                <td class="p-3">{{ $user->topics_count }}</td>
                <td class="p-3">{{ $user->posts_count }}</td>
                <td class="p-3">
                    <div class="flex gap-2 flex-wrap">
                        @if(!$user->isBanned())
                            <button onclick="openBanModal({{ $user->id }}, '{{ $user->name }}')" 
                                    class="bg-red-600/50 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition">
                                🔨 Забанить
                            </button>
                        @else
                            <form action="{{ route('admin.users.unban', $user) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-600/50 hover:bg-green-600 text-white px-3 py-1 rounded text-sm transition">
                                    ✅ Разбанить
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('admin.users.toggle-role', $user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-purple-600/50 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm transition">
                                🔄 Сменить роль
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $users->links() }}
</div>

<!-- Модальное окно для бана -->
<div id="banModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
    <div class="forum-card rounded-2xl p-6 w-full max-w-md">
        <h2 class="text-2xl font-bold flame-text mb-4">🔨 Забанить пользователя</h2>
        <p class="text-orange-300/70 mb-4" id="banUserName"></p>
        
        <form id="banForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-orange-200 mb-2">Причина бана</label>
                <textarea name="ban_reason" rows="3" class="w-full px-4 py-2 bg-orange-900/50 border border-orange-500 rounded-lg focus:outline-none focus:border-orange-300 text-white" required placeholder="Укажите причину блокировки..."></textarea>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="fire-button px-6 py-2 rounded-lg text-white flex-1">
                    🔨 Забанить
                </button>
                <button type="button" onclick="closeBanModal()" class="px-6 py-2 rounded-lg border border-orange-500 text-orange-300 hover:bg-orange-900/30">
                    Отмена
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openBanModal(userId, userName) {
        const modal = document.getElementById('banModal');
        const form = document.getElementById('banForm');
        const userNameSpan = document.getElementById('banUserName');
        
        form.action = `/admin/users/${userId}/ban`;
        userNameSpan.innerHTML = `Вы собираетесь забанить: <span class="text-red-400 font-bold">${userName}</span>`;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    
    function closeBanModal() {
        const modal = document.getElementById('banModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    
    // Закрытие по клику вне модального окна
    document.getElementById('banModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeBanModal();
        }
    });
</script>
@endsection