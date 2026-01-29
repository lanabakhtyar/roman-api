<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Translator extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'language_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_translator');
    }

    protected static function booted(): void
    {
        static::saving(function ($translator) {
            if (empty($translator->slug)) {
                $translator->slug = Str::slug($translator->name);
            }
        });
    }
       public function scopeSearch($query, $term)
    {
        if (!$term) return $query;

        return $query->where('name', 'ILIKE', "%{$term}%");
    }

    public function scopeFilter($query, $filters)
    {
        return $query->when($filters['language_id'] ?? null, fn ($q, $langId) =>
            $q->where('language_id', $langId)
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
