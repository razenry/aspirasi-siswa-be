<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'content',
        'status',
        'visibility'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(AspirationImage::class);
    }

    public function responses()
    {
        return $this->hasMany(AspirationResponse::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(AspirationStatusLog::class);
    }
}
