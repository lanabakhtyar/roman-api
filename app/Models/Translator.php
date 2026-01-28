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
}
