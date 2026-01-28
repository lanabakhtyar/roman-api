<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'body',
        'associatable_id',
        'associatable_type',
    ];

    // Writer
    public function writer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Book | Author | null
    public function associatable()
    {
        return $this->morphTo();
    }

    // Images
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    // Comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Likes
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
