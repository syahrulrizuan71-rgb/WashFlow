<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $customer_id
 * @property int $total_paid_washes
 * @property int $current_stamps
 * @property int $total_rewards_earned
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer $customer
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\LoyaltyReward[] $rewards
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\LoyaltyReward[] $availableRewards
 */
class CustomerLoyalty extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'total_paid_washes',
        'current_stamps',
        'total_rewards_earned',
    ];

    protected $casts = [
        'total_paid_washes' => 'integer',
        'current_stamps' => 'integer',
        'total_rewards_earned' => 'integer',
    ];

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function rewards(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LoyaltyReward::class, 'customer_loyalty_id');
    }

    public function availableRewards(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LoyaltyReward::class, 'customer_loyalty_id')
            ->where('status', 'AVAILABLE');
    }
}
