<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    protected $fillable = ['path', 'disk', 'type', 'sort_order'];

    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    // Delete file when deleting image record
    protected static function booted()
    {
        static::deleting(function ($image) {
            Storage::disk($image->disk)->delete($image->path);
        });
    }
}
