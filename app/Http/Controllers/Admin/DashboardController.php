<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Topic;
use App\Models\Post;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'topics' => Topic::count(),
            'posts' => Post::count(),
            'categories' => Category::count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_topics_today' => Topic::whereDate('created_at', today())->count(),
            'active_users' => User::has('posts')->count(),
        ];
        
        $latestUsers = User::latest()->take(5)->get();
        $latestTopics = Topic::with('user')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'latestUsers', 'latestTopics'));
    }
}