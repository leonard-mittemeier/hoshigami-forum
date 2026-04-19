<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'topic_id',
        'user_id',
        'parent_id',
        'is_solution'
    ];

    /**
     * Связь с темой
     */
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * Связь с автором поста
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Связь с родительским постом (для ответов)
     */
    public function parent()
    {
        return $this->belongsTo(Post::class, 'parent_id');
    }

    /**
     * Связь с ответами на пост
     */
    public function replies()
    {
        return $this->hasMany(Post::class, 'parent_id');
    }
}