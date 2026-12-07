<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $customer_id
 * @property int $plan_id
 * @property int|null $vehicle_id
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $expiry_date
 * @property int $total_quota
 * @property int $used_quota
 * @property int $remaining_quota
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer $customer
 * @property-read \App\Models\MembershipPlan $plan
 * @property-read \App\Models\Vehicle|null $vehicle
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\MembershipUsage[] $usages
 */
class CustomerMembership extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'plan_id',
        'vehicle_id',
        'start_date',
        'expiry_date',
        'total_quota',
        'used_quota',
        'remaining_quota',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expiry_date' => 'date',
        'total_quota' => 'integer',
        'used_quota' => 'integer',
        'remaining_quota' => 'integer',
    ];

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function plan(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'plan_id');
    }

    public function vehicle(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function usages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MembershipUsage::class, 'customer_membership_id');
    }

    public function isValid(): bool
    {
        return $this->status === 'ACTIVE' 
            && $this->remaining_quota > 0 
            && ($this->expiry_date->isFuture() || $this->expiry_date->isToday());
    }
}
