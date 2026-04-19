<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('topics')->orderBy('order')->get();
        return view('forum.categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $topics = $category->topics()
            ->with(['user', 'latestPost.user'])
            ->latest()
            ->paginate(20);
            
        return view('forum.topics.index', compact('category', 'topics'));
    }
}