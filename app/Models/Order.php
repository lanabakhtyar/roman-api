<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status', // await, completed, canceled, etc.
        'total_price', // optional: can calculate dynamically
    ];

    /**
     * The user who owns this order
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The items (books) in this order
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Convenience: check if this is the current cart
     */
    public function isCart(): bool
    {
        return $this->status === 'await';
    }
    public function scopeStatus($query, $status)
{
    if (!$status) return $query;

    return $query->where('status', $status);
}

public function scopeSearch($query, $term)
{
    if (!$term) return $query;

    return $query->whereHas('user', fn ($q) =>
        $q->where('name', 'ILIKE', "%{$term}%")
          ->orWhere('email', 'ILIKE', "%{$term}%")
    );
}

public function scopeSort($query, $sortBy, $direction)
{
    return $query->orderBy(
        in_array($sortBy, ['created_at', 'status']) ? $sortBy : 'created_at',
        $direction === 'asc' ? 'asc' : 'desc'
    );
}

}
