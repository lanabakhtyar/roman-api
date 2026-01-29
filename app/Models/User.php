<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    //we add some functions to easily assign roles 

     public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isAdmin(): bool
    { 
        //if a user is a superadmin they  also need admin privelages
        return in_array($this->role, ['admin','superadmin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }
    public function orders()
{
    return $this->hasMany(Order::class);
}

// Convenience: get current cart
public function cart()
{
    return $this->hasOne(Order::class)->where('status', 'await');
}

public function scopeSearch($query, $term)
{
    if (!$term) return $query;

    return $query->where('name', 'ILIKE', "%{$term}%")
                 ->orWhere('email', 'ILIKE', "%{$term}%");
}

public function scopeRole($query, $role)
{
    if (!$role) return $query;

    return $query->where('role', $role);
}

}
