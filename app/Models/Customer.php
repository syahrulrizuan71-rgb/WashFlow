<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property string $phone
 * @property string|null $email
 * @property string|null $address
 * @property int $total_visits
 * @property float $total_spent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Vehicle[] $vehicles
 * @property-read \App\Models\CustomerMembership|null $activeMembership
 * @property-read \App\Models\CustomerLoyalty|null $loyalty
 */
class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'email',
        'address',
        'total_visits',
        'total_spent',
    ];

    protected $casts = [
        'total_visits' => 'integer',
        'total_spent' => 'decimal:2',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function bookings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Booking::class);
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

    public function loyalty(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CustomerLoyalty::class);
    }
}
