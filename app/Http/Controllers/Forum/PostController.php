<?php

namespace App\Http\Controllers\Forum;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Проверка бана
     */
    private function checkBanned()
    {
        if (auth()->check() && auth()->user()->isBanned()) {
            return redirect()->route('forum.index')->with('error', '❌ Ваш аккаунт заблокирован. Вы не можете отправлять сообщения.');
        }
        return null;
    }

    public function store(Request $request, Topic $topic)
    {
        // Проверка бана
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        // Проверка, закрыта ли тема
        if ($topic->is_locked) {
            return back()->with('error', '🔒 Тема закрыта. Нельзя оставлять сообщения.');
        }
        
        $request->validate([
            'content' => 'required|string|min:2',
        ]);
        
        $post = $topic->posts()->create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'parent_id' => $request->parent_id,
            'is_solution' => false,
        ]);
        
        return redirect()->route('topics.show', $topic)
            ->with('success', '💬 Сообщение добавлено!');
    }
    
    public function destroy(Post $post)
    {
        // Проверка бана
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        if (!auth()->user()->isModerator() && auth()->id() !== $post->user_id) {
            abort(403);
        }
        
        $topic = $post->topic;
        $post->delete();
        
        return redirect()->route('topics.show', $topic)
            ->with('success', '🗑️ Сообщение удалено!');
    }
    
    public function markAsSolution(Post $post)
    {
        // Проверка бана для модерации
        $banCheck = $this->checkBanned();
        if ($banCheck) return $banCheck;
        
        if (!auth()->user()->isModerator()) {
            abort(403);
        }
        
        // Снимаем пометку с предыдущего решения
        $post->topic->posts()->update(['is_solution' => false]);
        
        // Отмечаем текущий пост как решение
        $post->update(['is_solution' => true]);
        
        return back()->with('success', '✅ Отмечено как решение!');
    }
}