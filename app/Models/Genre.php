<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Genre extends Model
{
    protected $fillable = ['name', 'slug'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Genre $genre) {
            if (empty($genre->slug)) {
                $genre->slug = Str::slug($genre->name);
            }
        });
    }

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_genre');
    }
    public function scopeSearch($query, $term)
    {
        if (!$term) return $query;

        return $query->where('name', 'ILIKE', "%{$term}%");
    }

    public function scopeSort($query, $sortBy, $direction)
    {
        $allowed = ['name', 'created_at'];
        if (!in_array($sortBy, $allowed)) {
            $sortBy = 'created_at';
        }

        return $query->orderBy($sortBy, $direction === 'asc' ? 'asc' : 'desc');
    }
}

