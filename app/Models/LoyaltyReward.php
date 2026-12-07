<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $customer_loyalty_id
 * @property string $reward_code
 * @property string $title
 * @property float $reward_value
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $claimed_at
 * @property int|null $transaction_id
 * @property \Illuminate\Support\Carbon|null $expiry_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CustomerLoyalty $loyalty
 * @property-read \App\Models\Transaction|null $transaction
 */
class LoyaltyReward extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_loyalty_id',
        'reward_code',
        'title',
        'reward_value',
        'status',
        'claimed_at',
        'transaction_id',
        'expiry_date',
    ];

    protected $casts = [
        'reward_value' => 'decimal:2',
        'claimed_at' => 'datetime',
        'expiry_date' => 'date',
    ];

    public function loyalty(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CustomerLoyalty::class, 'customer_loyalty_id');
    }

    public function transaction(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
