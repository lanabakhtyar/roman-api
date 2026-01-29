<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Author extends Model
{
    protected $fillable = ['name', 'slug', 'language_id', 'bio'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        // Auto-generate slug
        static::saving(function (Author $author) {
            if (empty($author->slug)) {
                $author->slug = Str::slug($author->name);
            }
        });

        // Delete related images on deletion
        static::deleting(function (Author $author) {
            $author->images->each->delete();
        });
    }

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function coAuthoredBooks()
    {
        return $this->belongsToMany(Book::class, 'author_book');
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }
    public function posts()
{
    return $this->morphMany(Post::class, 'associatable');
}
public function scopeSearch($query, $term)
    {
        if (!$term) return $query;

        return $query->where('name', 'ILIKE', "%{$term}%")
                     ->orWhere('bio', 'ILIKE', "%{$term}%");
    }

    public function scopeFilter($query, $filters)
    {
        return $query
            ->when($filters['language_id'] ?? null, fn ($q, $lang) =>
                $q->where('language_id', $lang)
            );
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
