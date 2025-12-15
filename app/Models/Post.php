<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'views'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        // Берем только "корневые" комментарии
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }
}