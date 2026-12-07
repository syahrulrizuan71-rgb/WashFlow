<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $booking_code
 * @property int $customer_id
 * @property int $vehicle_id
 * @property int|null $service_id
 * @property int|null $package_id
 * @property \Illuminate\Support\Carbon $booking_date
 * @property string $booking_time
 * @property int $estimated_duration_minutes
 * @property float $estimated_price
 * @property string $status
 * @property string|null $notes
 * @property string|null $cancelled_reason
 * @property \Illuminate\Support\Carbon|null $cancelled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer $customer
 * @property-read \App\Models\Vehicle $vehicle
 * @property-read \App\Models\ServicePackage|null $package
 * @property-read \App\Models\Service|null $service
 * @property-read \App\Models\Queue|null $queue
 * @property-read \App\Models\WashProcess|null $washProcess
 * @property-read \App\Models\Transaction|null $transaction
 */
class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'customer_id',
        'vehicle_id',
        'service_id',
        'package_id',
        'booking_date',
        'booking_time',
        'estimated_duration_minutes',
        'estimated_price',
        'status',
        'notes',
        'cancelled_reason',
        'cancelled_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'estimated_duration_minutes' => 'integer',
        'estimated_price' => 'decimal:2',
        'cancelled_at' => 'datetime',
    ];

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function service(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function package(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ServicePackage::class, 'package_id');
    }

    public function bookingAddons(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BookingAddon::class);
    }

    public function addons(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(ServiceAddon::class, 'booking_addons', 'booking_id', 'addon_id')
            ->withPivot('price');
    }

    public function queue(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Queue::class);
    }

    public function washProcess(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(WashProcess::class);
    }

    public function transaction(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public static function generateUniqueBookingCode(): string
    {
        $datePrefix = 'WF-' . date('Ymd') . '-';
        $latest = self::where('booking_code', 'LIKE', $datePrefix . '%')
            ->orderByDesc('id')
            ->first();

        $counter = 1;
        if ($latest) {
            $parts = explode('-', $latest->booking_code);
            $lastNum = intval(end($parts));
            $counter = $lastNum + 1;
        }

        $code = $datePrefix . str_pad($counter, 4, '0', STR_PAD_LEFT);
        while (self::where('booking_code', $code)->exists()) {
            $counter++;
            $code = $datePrefix . str_pad($counter, 4, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}
