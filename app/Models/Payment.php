<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'campus_id', 'subscription_id', 'order_id', 'plan', 'amount', 'status',
        'snap_token', 'redirect_url', 'transaction_id', 'payment_type',
        'gateway_status', 'paid_at', 'gateway_payload',
    ];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'paid_at' => 'datetime', 'gateway_payload' => 'array'];
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
