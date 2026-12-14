<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'customer', 'phone', 'email', 'type', 'address', 'payment', 'notes',
        'subtotal', 'discount', 'fee', 'total', 'status',
        'payment_status', 'payment_ref', 'payment_proof', 'paid_at',
    ];

    protected $casts = ['paid_at' => 'datetime'];

    public const STATUSES = ['New', 'Cooking', 'Ready', 'Done'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Orders the kitchen should see: GCash verified, or paying on pickup/delivery. */
    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->whereIn('payment_status', ['paid', 'pay_on_pickup']);
    }

    /** Example: #TAY-0012 */
    public function getReferenceAttribute(): string
    {
        return '#TAY-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? 'New';
    }

    public function getPaymentLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'PAID',
            'verifying' => 'PAYMENT BEING VERIFIED',
            'pay_on_pickup' => $this->type === 'Delivery' ? 'PAY ON DELIVERY' : 'PAY ON PICKUP',
            default => 'AWAITING GCASH PAYMENT',
        };
    }
}
