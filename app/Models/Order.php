<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'voucher_id',
        'voucher_code',
        'address_snapshot',
        'subtotal',
        'shipping_cost',
        'discount_amount',
        'total_price',
        'courier_name',
        'tracking_number',
        'payment_type',
        'payment_method',
        'va_bank',
        'va_number',
        'payment_proof_url',
        'payment_due_at',
        'paid_at',
        'status',
        'has_unread_update',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'address_snapshot' => 'array',
            'subtotal' => 'integer',
            'shipping_cost' => 'integer',
            'discount_amount' => 'integer',
            'total_price' => 'integer',
            'payment_due_at' => 'datetime',
            'paid_at' => 'datetime',
            'has_unread_update' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
