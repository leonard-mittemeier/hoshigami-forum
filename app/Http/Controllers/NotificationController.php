<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Список уведомлений
     */
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Отметить уведомление как прочитанное
     */
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id != Auth::id()) {
            abort(403);
        }
        
        $notification->update(['is_read' => true]);
        
        // Перенаправление на связанный контент
        if ($notification->type == 'message' && $notification->message_id) {
            return redirect()->route('messages.show', $notification->message->conversation_id);
        }
        
        return back()->with('success', 'Уведомление отмечено как прочитанное');
    }

    /**
     * Отметить все как прочитанные
     */
    public function markAllAsRead()
    {
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Все уведомления отмечены как прочитанные');
    }
}