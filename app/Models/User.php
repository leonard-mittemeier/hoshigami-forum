<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'banned_at' => 'datetime',
        ];
    }

    /**
     * Связь с темами форума
     */
    public function topics()
    {
        return $this->hasMany(Topic::class);
    }

    /**
     * Связь с постами форума
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Получить ранг пользователя по количеству сообщений
     */
    public function getRankAttribute()
    {
        $postsCount = $this->posts()->count();
        
        if ($postsCount == 0) {
            return ['name' => '🌱 Новичок', 'color' => 'text-green-400'];
        } elseif ($postsCount < 10) {
            return ['name' => '🔥 Ученик шамана', 'color' => 'text-yellow-400'];
        } elseif ($postsCount < 50) {
            return ['name' => '⚡ Воин духа', 'color' => 'text-orange-400'];
        } elseif ($postsCount < 200) {
            return ['name' => '⭐ Мастер', 'color' => 'text-purple-400'];
        } elseif ($postsCount < 500) {
            return ['name' => '👑 Король духов', 'color' => 'text-red-400'];
        } else {
            return ['name' => '🌌 Легендарный шаман', 'color' => 'text-pink-400 flame-text'];
        }
    }

    /**
     * Проверка, является ли пользователь модератором
     */
    public function isModerator()
    {
        return in_array($this->role, ['moderator', 'admin']);
    }

    /**
     * Проверка, является ли пользователь администратором
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Проверка, может ли пользователь управлять темой/постом
     */
    public function canManage($topic)
    {
        return $this->isAdmin() || $this->isModerator() || $this->id === $topic->user_id;
    }

    /**
     * Проверка, может ли пользователь модерировать конкретную категорию
     */
    public function canModerateCategory($categoryId)
    {
        if ($this->isAdmin()) {
            return true;
        }
        
        return $this->categoryModerators()->where('category_id', $categoryId)->exists();
    }

    /**
     * Связь с модерацией категорий
     */
    public function categoryModerators()
    {
        return $this->hasMany(CategoryModerator::class);
    }

    /**
     * Проверка, забанен ли пользователь
     */
    public function isBanned()
    {
        return !is_null($this->banned_at);
    }

    /**
     * Забанить пользователя
     */
    public function ban($reason = null)
    {
        $this->update([
            'banned_at' => now(),
            'ban_reason' => $reason
        ]);
    }

    /**
     * Разбанить пользователя
     */
    public function unban()
    {
        $this->update([
            'banned_at' => null,
            'ban_reason' => null
        ]);
    }

    // ========== ЛИЧНЫЕ СООБЩЕНИЯ ==========

    /**
     * Разговоры, где пользователь участник
     */
    public function conversations()
    {
        return Conversation::where('user_one_id', $this->id)
            ->orWhere('user_two_id', $this->id);
    }

    /**
     * Непрочитанные сообщения во всех диалогах
     */
    public function unreadMessagesCount()
    {
        $count = 0;
        foreach ($this->conversations()->get() as $conv) {
            $count += $conv->unreadCount($this->id);
        }
        return $count;
    }

    /**
     * Отправленные сообщения
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class);
    }

    // ========== УВЕДОМЛЕНИЯ ==========

    /**
     * Уведомления пользователя
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    /**
     * Непрочитанные уведомления
     */
    public function unreadNotificationsCount()
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    /**
     * Создать уведомление
     */
    public function notify($fromUser, $type, $content = null, $messageId = null, $topicId = null)
    {
        return Notification::create([
            'user_id' => $this->id,
            'type' => $type,
            'from_user_id' => $fromUser->id,
            'message_id' => $messageId,
            'topic_id' => $topicId,
            'content' => $content,
            'is_read' => false,
        ]);
    }

    // ========== НОВЫЕ МЕТОДЫ ДЛЯ СМЕНЫ ИМЕНИ ==========
    // (вставить после строки 180, перед последней скобкой)

    public function nameChangeHistory()
    {
        return $this->hasMany(NameChangeHistory::class)->orderBy('created_at', 'desc');
    }

    public function canChangeName()
    {
        if (is_null($this->last_name_change)) {
            return true;
        }
        
        return $this->last_name_change->addDays(30)->isPast();
    }

    public function daysUntilNameChange()
    {
        if (!$this->last_name_change) {
            return 0;
        }
        
        $nextChangeDate = $this->last_name_change->addDays(30);
        if ($nextChangeDate->isPast()) {
            return 0;
        }
        
        return now()->diffInDays($nextChangeDate);
    }

    public function changeName($newName, $ip = null)
    {
        $oldName = $this->name;
        
        NameChangeHistory::create([
            'user_id' => $this->id,
            'old_name' => $oldName,
            'new_name' => $newName,
            'ip_address' => $ip,
        ]);
        
        $this->update([
            'name' => $newName,
            'last_name_change' => now(),
        ]);
        
        if ($this->notify_on_name_change) {
            $this->notifyFriendsAboutNameChange($oldName, $newName);
        }
        
        return true;
    }

    public function notifyFriendsAboutNameChange($oldName, $newName)
    {
        $friends = User::whereHas('conversations', function($q) {
            $q->where('user_one_id', $this->id)
              ->orWhere('user_two_id', $this->id);
        })->get();
        
        foreach ($friends as $friend) {
            if ($friend->notify_on_name_change) {
                $friend->notify(
                    $this,
                    'name_change',
                    "Пользователь {$oldName} сменил имя на {$newName}"
                );
            }
        }
    }

    public function getDisplayNameAttribute()
    {
        if ($this->show_old_name_in_posts && $this->nameChangeHistory->count() > 0) {
            $lastChange = $this->nameChangeHistory->first();
            return $this->name . ' (ранее ' . $lastChange->old_name . ')';
        }
        
        return $this->name;
    }

}