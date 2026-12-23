<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['invoice_number', 'cashier_id', 'customer_id', 'sold_at', 'total_usd', 'exchange_rate_khr_per_usd', 'paid_usd', 'paid_khr', 'change_usd'])]
class Sale extends Model
{
    protected function casts(): array
    {
        return [
            'sold_at' => 'datetime',
            'total_usd' => 'decimal:2',
            'paid_usd' => 'decimal:2',
            'paid_khr' => 'integer',
            'change_usd' => 'decimal:2',
        ];
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
