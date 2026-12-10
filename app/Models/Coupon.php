<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_subtotal', 'max_uses', 'used_count', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_subtotal' => 'decimal:2',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function setCodeAttribute(string $value): void
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    /** Returns null when usable, otherwise a customer-facing reason. */
    public function problemFor(float $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'This code is no longer active.';
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'This code has expired.';
        }
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return 'This code has reached its usage limit.';
        }
        if ($subtotal < (float) $this->min_subtotal) {
            return 'Spend at least $'.number_format((float) $this->min_subtotal, 2).' to use this code.';
        }

        return null;
    }

    public function discountFor(float $subtotal): float
    {
        $discount = $this->type === 'fixed'
            ? (float) $this->value
            : $subtotal * ((float) $this->value / 100);

        return round(min($discount, $subtotal), 2);
    }

    public function label(): string
    {
        return $this->type === 'fixed'
            ? '$'.number_format((float) $this->value, 2).' off'
            : rtrim(rtrim(number_format((float) $this->value, 2), '0'), '.').'% off';
    }
}
