<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    use HasFactory;

    // Константы статусов модерации
    const MODERATION_PENDING = 'pending';
    const MODERATION_APPROVED = 'approved';
    const MODERATION_REJECTED = 'rejected';

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'user_id',
        'views',
        'is_pinned',
        'is_locked',
        'moderation_status',
        'moderation_reason',
        'moderated_by',
        'moderated_at',
    ];

    /**
     * Атрибуты для преобразования в дату
     */
    protected $casts = [
        'moderated_at' => 'datetime',
    ];

    /**
     * Автоматическая загрузка количества постов
     */
    protected $withCount = ['posts'];

    /**
     * Связь с категорией
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Связь с автором темы
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Связь с постами
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Связь с последним постом
     */
    public function latestPost()
    {
        return $this->hasOne(Post::class)->latest();
    }

    /**
     * Связь с модератором (кто одобрил/отклонил)
     */
    public function moderator()
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    // ========== МЕТОДЫ ДЛЯ ПРОВЕРКИ СТАТУСА ==========

    /**
     * Тема на модерации?
     */
    public function isPending()
    {
        return $this->moderation_status === self::MODERATION_PENDING;
    }

    /**
     * Тема одобрена?
     */
    public function isApproved()
    {
        return $this->moderation_status === self::MODERATION_APPROVED;
    }

    /**
     * Тема отклонена?
     */
    public function isRejected()
    {
        return $this->moderation_status === self::MODERATION_REJECTED;
    }

    // ========== МЕТОДЫ ДЛЯ ДЕЙСТВИЙ ==========

    /**
     * Одобрить тему
     */
    public function approve($moderatorId = null)
    {
        $this->update([
            'moderation_status' => self::MODERATION_APPROVED,
            'moderated_by' => $moderatorId ?? auth()->id(),
            'moderated_at' => now(),
            'moderation_reason' => null,
        ]);
    }

    /**
     * Отклонить тему с указанием причины
     */
    public function reject($reason, $moderatorId = null)
    {
        $this->update([
            'moderation_status' => self::MODERATION_REJECTED,
            'moderation_reason' => $reason,
            'moderated_by' => $moderatorId ?? auth()->id(),
            'moderated_at' => now(),
        ]);
    }

    /**
     * Отправить тему на модерацию
     */
    public function sendToModeration()
    {
        $this->update([
            'moderation_status' => self::MODERATION_PENDING,
            'moderated_by' => null,
            'moderated_at' => null,
            'moderation_reason' => null,
        ]);
    }
}