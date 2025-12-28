<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->where('status', 1)->latest();
    }

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'description',
        'image',
        'user_id',
        'status',
    ];
}
