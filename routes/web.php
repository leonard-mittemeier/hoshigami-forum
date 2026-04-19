<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use App\Http\Controllers\Forum\CategoryController;
use App\Http\Controllers\Forum\TopicController;
use App\Http\Controllers\Forum\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Маршруты аутентификации
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'Неверный email или пароль.',
    ])->onlyInput('email');
})->name('login.post');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
    ]);

    Auth::login($user);

    return redirect('/');
})->middleware('honeypot')->name('register.post');

Route::post('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Главная страница
Route::get('/', [CategoryController::class, 'index'])->name('forum.index');

// Маршруты форума
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/{category}/topics/create', [TopicController::class, 'create'])->name('categories.topics.create');
Route::post('/categories/{category}/topics', [TopicController::class, 'store'])->middleware('honeypot')->name('categories.topics.store');
Route::get('/topics/{topic}', [TopicController::class, 'show'])->name('topics.show');
Route::post('/topics/{topic}/posts', [PostController::class, 'store'])->middleware('honeypot')->name('topics.posts.store');
Route::delete('/topics/{topic}', [TopicController::class, 'destroy'])->name('topics.destroy');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

// Маршруты профиля (ОСНОВНЫЕ)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Маршруты для смены имени (НОВЫЕ)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/change-name', [ProfileController::class, 'showChangeNameForm'])->name('profile.change-name.form');
    Route::post('/profile/change-name', [ProfileController::class, 'changeName'])->name('profile.change-name');
    Route::post('/profile/toggle-name-notify', [ProfileController::class, 'toggleNameNotify'])->name('profile.toggle-name-notify');
    Route::post('/profile/toggle-show-old-name', [ProfileController::class, 'toggleShowOldName'])->name('profile.toggle-show-old-name');
    Route::post('/profile/check-name', [ProfileController::class, 'checkName'])->name('profile.check-name');
});

// Админ-панель
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Управление пользователями
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{user}/toggle-role', [App\Http\Controllers\Admin\UserController::class, 'toggleRole'])->name('admin.users.toggle-role');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
    
    // Управление категориями
    Route::get('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/{category}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    
    // Управление темами
    Route::get('/topics', [App\Http\Controllers\Admin\TopicController::class, 'index'])->name('admin.topics.index');
    Route::delete('/topics/{topic}', [App\Http\Controllers\Admin\TopicController::class, 'destroy'])->name('admin.topics.destroy');
    Route::post('/topics/{topic}/toggle-pinned', [App\Http\Controllers\Admin\TopicController::class, 'togglePinned'])->name('admin.topics.toggle-pinned');
    Route::post('/topics/{topic}/toggle-locked', [App\Http\Controllers\Admin\TopicController::class, 'toggleLocked'])->name('admin.topics.toggle-locked');
});

// API для сайдбара
Route::get('/api/latest-posts', function() {
    $posts = App\Models\Post::with(['user', 'topic'])
        ->latest()
        ->take(10)
        ->get()
        ->map(function($post) {
            return [
                'id' => $post->id,
                'topic_id' => $post->topic_id,
                'topic_title' => Str::limit($post->topic->title, 50),
                'user_name' => $post->user->name,
                'content_preview' => Str::limit(strip_tags($post->content), 80),
                'time_ago' => $post->created_at->diffForHumans(),
                'created_at' => $post->created_at
            ];
        });
    
    return response()->json(['posts' => $posts]);
});

Route::get('/api/stats', function() {
    return response()->json([
        'total_users' => App\Models\User::count(),
        'total_topics' => App\Models\Topic::count(),
        'total_posts' => App\Models\Post::count(),
        'online_users' => rand(5, 50)
    ]);
});

// Личные сообщения
Route::middleware(['auth'])->group(function () {
    Route::get('/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{conversation}', [App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/start/{user}', [App\Http\Controllers\MessageController::class, 'start'])->name('messages.start');
    
    // Уведомления
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

// Маршрут для чата
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');