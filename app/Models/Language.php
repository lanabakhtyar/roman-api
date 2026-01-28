<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Language extends Model
{
    protected $fillable = ['name', 'slug'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::creating(function (Language $language) {
            if (empty($language->slug)) {
                $language->slug = Str::slug($language->name);
            }
        });

        static::updating(function (Language $language) {
            if (empty($language->slug)) {
                $language->slug = Str::slug($language->name);
            }
        });
    }

    public function authors()
    {
        return $this->hasMany(Author::class);
    }

    public function translators()
    {
        return $this->hasMany(Translator::class, 'native_language_id');
    }

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
