<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_number', 'status', 'total_amount',
        'shipping_address', 'shipping_city', 'shipping_zip',
        'shipping_country', 'notes', 'paid_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at'      => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($order) {
            $order->order_number = 'MAL-' . strtoupper(Str::random(8));
        });
    }

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helpers
    public function statusLabel(): string
    {
        return match($this->status) {
            'pending'   => 'En attente',
            'validated' => 'Validée',
            'cancelled' => 'Annulée',
            'shipped'   => 'Expédiée',
            'delivered' => 'Livrée',
            default     => ucfirst($this->status),
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'pending'   => 'yellow',
            'validated' => 'green',
            'cancelled' => 'red',
            'shipped'   => 'blue',
            'delivered' => 'purple',
            default     => 'gray',
        };
    }
}
