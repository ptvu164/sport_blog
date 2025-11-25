<?php
// app/Models/Comment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'user_id',        // BẮT BUỘC đăng nhập → user_id
        'parent_id',      // Cho phép reply
        'content',
        'is_approved',    // Thay 'status' → rõ nghĩa hơn
    ];

    protected $casts = [
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'is_approved' => 'boolean',
    ];

    // === RELATIONSHIPS ===
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')
                 ->orderBy('created_at');
    }

    // === SCOPES ===
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    // === MUTATOR: TỰ ĐỘNG LỌC HTML, JS, PHP... ===
    public function setContentAttribute($value)
    {
        // Loại bỏ hoàn toàn HTML, JS, PHP tags
        $clean = strip_tags($value);
        // Loại bỏ khoảng trắng thừa
        $clean = trim($clean);
        // Giới hạn độ dài (tùy ý)
        $this->attributes['content'] = $clean;
    }
}