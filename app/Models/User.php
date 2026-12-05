<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
    ];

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

    /** Email admin utama yang diproteksi */
    const ADMIN_EMAIL = 'meubelhidayah11@gmail.com';

    /**
     * Cek apakah user ini adalah admin utama.
     */
    public function isAdmin(): bool
    {
        return $this->email === self::ADMIN_EMAIL;
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }
}
