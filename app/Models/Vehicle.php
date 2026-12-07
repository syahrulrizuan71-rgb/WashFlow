<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $customer_id
 * @property int $category_id
 * @property string $plate_number
 * @property string $brand
 * @property string $model
 * @property string|null $color
 * @property int|null $year
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer $customer
 * @property-read \App\Models\VehicleCategory $category
 * @property-read \App\Models\CustomerMembership|null $activeMembership
 */
class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'category_id',
        'plate_number',
        'brand',
        'model',
        'color',
        'year',
        'notes',
    ];

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'category_id');
    }

    public function bookings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function queues(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Queue::class);
    }

    public function transactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function memberships(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CustomerMembership::class);
    }

    public function activeMembership(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CustomerMembership::class)
            ->where('status', 'ACTIVE')
            ->where('expiry_date', '>=', now()->toDateString())
            ->where('remaining_quota', '>', 0)
            ->latestOfMany();
    }
}
