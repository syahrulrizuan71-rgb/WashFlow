<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property float $price
 * @property int $total_quota
 * @property int $bonus_quota
 * @property int $duration_months
 * @property float $surcharge_large_vehicle
 * @property bool $is_priority_queue
 * @property string $allowed_vehicle_types
 * @property string|null $benefits_description
 * @property bool $is_active
 * @property-read int $effective_total_quota
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CustomerMembership[] $customerMemberships
 */
class MembershipPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'total_quota',
        'bonus_quota',
        'duration_months',
        'surcharge_large_vehicle',
        'is_priority_queue',
        'allowed_vehicle_types',
        'benefits_description',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'surcharge_large_vehicle' => 'decimal:2',
        'total_quota' => 'integer',
        'bonus_quota' => 'integer',
        'duration_months' => 'integer',
        'is_priority_queue' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function customerMemberships(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CustomerMembership::class, 'plan_id');
    }

    public function getEffectiveTotalQuotaAttribute(): int
    {
        return $this->total_quota + $this->bonus_quota;
    }
}
