<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Book extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'language_id',
        'stock_count',
    ];

    /**
     * Use slug for route model binding
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Model events
     */
    protected static function booted(): void
    {
        // Auto-generate slug if empty
        static::saving(function (Book $book) {
            if (empty($book->slug)) {
                $book->slug = Str::slug($book->title);
            }
        });

        // Delete only this book's images when the book is deleted
        static::deleting(function (Book $book) {
            $book->images->each->delete();
        });
    }

    /**
     * Polymorphic images relationship
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    /**
     * Relationships
     */

    // Primary language of the book
    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    // A book can belong to many genres
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'book_genre');
    }

    // A book must have at least one author (handled via pivot table)
    public function authors()
    {
        return $this->belongsToMany(Author::class, 'author_book');
    }

    // A book can have multiple translators (optional)
    public function translators()
    {
        return $this->belongsToMany(Translator::class, 'book_translator');
    }
    public function posts()
{
    return $this->morphMany(Post::class, 'associatable');
}
public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

//query builders
public function scopeSearch($query, $term)
{
    if (!$term) return $query;

    return $query->where('title', 'ILIKE', "%{$term}%")
                 ->orWhere('description', 'ILIKE', "%{$term}%");
}

public function scopeFilter($query, $filters)
{
    return $query
        ->when($filters['min_price'] ?? null, fn ($q, $min) =>
            $q->where('price', '>=', $min)
        )
        ->when($filters['max_price'] ?? null, fn ($q, $max) =>
            $q->where('price', '<=', $max)
        );
}

public function scopeSort($query, $sortBy, $direction)
{
    $allowed = ['title', 'price', 'created_at'];

    if (!in_array($sortBy, $allowed)) {
        $sortBy = 'created_at';
    }

    return $query->orderBy($sortBy, $direction === 'asc' ? 'asc' : 'desc');
}
}