<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'total', 'whatsapp_message', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'       => 'Menunggu Konfirmasi',
            'dikonfirmasi'  => 'Dikonfirmasi',
            'dibatalkan'    => 'Dibatalkan',
            default         => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'       => '#FF9800',
            'dikonfirmasi'  => '#4CAF50',
            'dibatalkan'    => '#E53935',
            default         => '#999',
        };
    }

    public function getStatusBgAttribute(): string
    {
        return match($this->status) {
            'pending'       => '#FFF3E0',
            'dikonfirmasi'  => '#E8F5E9',
            'dibatalkan'    => '#FFEBEE',
            default         => '#f5f5f5',
        };
    }

    // Generate nomor order unik
    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $last = static::whereDate('created_at', today())->count() + 1;
        return 'MH-' . $date . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}
