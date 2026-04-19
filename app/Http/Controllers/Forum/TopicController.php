<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TopicController extends Controller
{
    /**
     * Проверка бана
     */
    private function checkBanned()
    {
        if (auth()->check() && auth()->user()->isBanned()) {
            return redirect()->route('forum.index')->with('error', '❌ Ваш аккаунт заблокирован. Вы не можете создавать темы и сообщения.');
        }
        return null;
    }

    public function create(Category $category)
    {
        // Проверка бана
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        return view('forum.topics.create', compact('category'));
    }
    
    public function store(Request $request, Category $category)
    {
        // Проверка бана
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        
        $topic = Topic::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'category_id' => $category->id,
            'user_id' => auth()->id(),
            'views' => 0,
            'is_pinned' => false,
            'is_locked' => false,
        ]);
        
        $topic->posts()->create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'parent_id' => null,
            'is_solution' => false,
        ]);
        
        return redirect()->route('topics.show', $topic)
            ->with('success', '🔥 Тема успешно создана!');
    }
    
    public function show(Topic $topic)
    {
        $topic->increment('views');
        $posts = $topic->posts()->with('user')->whereNull('parent_id')->paginate(20);
        return view('forum.topics.show', compact('topic', 'posts'));
    }
    
    public function destroy(Topic $topic)
    {
        // Проверка бана для удаления
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        if (!auth()->user()->isModerator() && auth()->id() !== $topic->user_id) {
            abort(403);
        }
        
        $topic->delete();
        
        return redirect()->route('categories.show', $topic->category)
            ->with('success', '🗑️ Тема удалена!');
    }
    
    public function togglePinned(Topic $topic)
    {
        // Проверка бана для модерации
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        if (!auth()->user()->isModerator()) {
            abort(403);
        }
        
        $topic->update(['is_pinned' => !$topic->is_pinned]);
        
        return back()->with('success', $topic->is_pinned ? '📌 Тема закреплена!' : '📌 Тема откреплена!');
    }
    
    public function toggleLocked(Topic $topic)
    {
        // Проверка бана для модерации
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        if (!auth()->user()->isModerator()) {
            abort(403);
        }
        
        $topic->update(['is_locked' => !$topic->is_locked]);
        
        return back()->with('success', $topic->is_locked ? '🔒 Тема закрыта!' : '🔓 Тема открыта!');
    }
}