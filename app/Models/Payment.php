<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One KHQR code shown to a customer. An order can have several if codes expire. */
class Payment extends Model
{
    public const STATUSES = [
        'pending' => 'Waiting',
        'paid' => 'Paid',
        'review' => 'Needs review',
        'handled' => 'Handled',
        'expired' => 'Expired',
    ];

    protected $fillable = [
        'order_id', 'gateway', 'status', 'amount', 'currency', 'qr', 'qr_md5',
        'transaction_hash', 'payer_account', 'note', 'expires_at', 'checked_at', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'checked_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function scopePending(Builder $query): void
    {
        $query->where('status', 'pending');
    }

    /** Can the customer still scan this code? */
    public function isPayable(): bool
    {
        return $this->status === 'pending' && $this->expires_at->isFuture();
    }

    /** True once a late payment is no longer expected either. */
    public function isPastGrace(): bool
    {
        return $this->expires_at->copy()->addMinutes(config('payments.grace_minutes'))->isPast();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
