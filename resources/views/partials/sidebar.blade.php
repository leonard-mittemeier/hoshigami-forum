<div class="sidebar">
    <div class="forum-card rounded-2xl p-4 mb-4">
        <h3 class="text-lg font-bold flame-text mb-3 flex items-center">
            🔥 Последние сообщения
            <span class="ml-2 text-xs text-orange-300/50 animate-pulse">live</span>
        </h3>
        
        <div id="latest-posts-container" class="space-y-3 max-h-96 overflow-y-auto">
            <!-- Сообщения будут загружаться здесь -->
            <div class="text-center text-orange-300/50 py-4">
                <div class="animate-spin inline-block">⏳</div> Загрузка...
            </div>
        </div>
    </div>
    
    <div class="forum-card rounded-2xl p-4">
        <h3 class="text-lg font-bold flame-text mb-3">📊 Статистика</h3>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-orange-300/70">👥 Всего пользователей:</span>
                <span class="text-orange-200 font-bold" id="total-users">0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-orange-300/70">📝 Всего тем:</span>
                <span class="text-orange-200 font-bold" id="total-topics">0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-orange-300/70">💬 Всего сообщений:</span>
                <span class="text-orange-200 font-bold" id="total-posts">0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-orange-300/70">👤 Онлайн:</span>
                <span class="text-orange-200 font-bold" id="online-users">0</span>
            </div>
        </div>
    </div>
</div>

<script>
    // Функция для загрузки последних сообщений
    function loadLatestPosts() {
        fetch('/api/latest-posts')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('latest-posts-container');
                if (data.posts && data.posts.length > 0) {
                    container.innerHTML = data.posts.map(post => `
                        <div class="border-b border-orange-800/30 pb-2 hover:bg-orange-900/20 p-2 rounded transition">
                            <a href="/topics/${post.topic_id}" class="fire-link text-sm font-medium block truncate">
                                ${post.topic_title}
                            </a>
                            <div class="text-xs text-orange-300/50 mt-1">
                                <span class="font-medium text-orange-300">${post.user_name}</span>
                                <span class="mx-1">•</span>
                                <span>${post.time_ago}</span>
                            </div>
                            <div class="text-xs text-orange-300/40 mt-1 truncate">
                                ${post.content_preview}
                            </div>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = '<div class="text-center text-orange-300/50 py-4">😢 Пока нет сообщений</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('latest-posts-container').innerHTML = '<div class="text-center text-orange-300/50 py-4">⚠️ Ошибка загрузки</div>';
            });
    }
    
    // Функция для загрузки статистики
    function loadStats() {
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-users').textContent = data.total_users;
                document.getElementById('total-topics').textContent = data.total_topics;
                document.getElementById('total-posts').textContent = data.total_posts;
                document.getElementById('online-users').textContent = data.online_users;
            })
            .catch(error => console.error('Error loading stats:', error));
    }
    
    // Загружаем сразу
    loadLatestPosts();
    loadStats();
    
    // Обновляем каждые 30 секунд
    setInterval(loadLatestPosts, 30000);
    setInterval(loadStats, 60000);
</script>

<style>
    .sidebar {
        position: sticky;
        top: 80px;
    }
    
    #latest-posts-container::-webkit-scrollbar {
        width: 4px;
    }
    
    #latest-posts-container::-webkit-scrollbar-track {
        background: rgba(255, 100, 0, 0.2);
        border-radius: 10px;
    }
    
    #latest-posts-container::-webkit-scrollbar-thumb {
        background: #ff6600;
        border-radius: 10px;
    }
</style>