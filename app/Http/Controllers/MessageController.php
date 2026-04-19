<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Список диалогов
     */
    public function index()
    {
        $conversations = Auth::user()->conversations()
            ->with(['userOne', 'userTwo', 'lastMessage'])
            ->orderBy('last_message_at', 'desc')
            ->get();
            
        return view('messages.index', compact('conversations'));
    }

    /**
     * Открыть диалог с пользователем
     */
    public function show(Conversation $conversation)
    {
        // Проверка, что пользователь участник разговора
        if ($conversation->user_one_id != Auth::id() && $conversation->user_two_id != Auth::id()) {
            abort(403);
        }
        
        // Помечаем сообщения как прочитанные
        $conversation->messages()
            ->where('user_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
        
        $messages = $conversation->messages()->with('user')->get();
        $otherUser = $conversation->getOtherUser(Auth::id());
        
        return view('messages.show', compact('conversation', 'messages', 'otherUser'));
    }

    /**
     * Отправить сообщение
     */
    public function store(Request $request, Conversation $conversation)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
        ]);
        
        $message = $conversation->messages()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
            'is_read' => false,
        ]);
        
        $conversation->update(['last_message_at' => now()]);
        
        $otherUser = $conversation->getOtherUser(Auth::id());
        
        // Уведомление получателю
        $otherUser->notify(
            Auth::user(),
            'message',
            'Вам новое сообщение от ' . Auth::user()->name,
            $message->id
        );
        
        return redirect()->route('messages.show', $conversation)
            ->with('success', 'Сообщение отправлено!');
    }

    /**
     * Начать новый диалог с пользователем
     */
    public function start(User $user)
    {
        if ($user->id == Auth::id()) {
            return redirect()->route('messages.index')->with('error', 'Нельзя отправить сообщение самому себе');
        }
        
        // Ищем существующий диалог
        $conversation = Conversation::where(function($q) use ($user) {
            $q->where('user_one_id', Auth::id())->where('user_two_id', $user->id);
        })->orWhere(function($q) use ($user) {
            $q->where('user_one_id', $user->id)->where('user_two_id', Auth::id());
        })->first();
        
        if (!$conversation) {
            $conversation = Conversation::create([
                'user_one_id' => Auth::id(),
                'user_two_id' => $user->id,
                'last_message_at' => null,
            ]);
        }
        
        return redirect()->route('messages.show', $conversation);
    }
}