<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $queue_number
 * @property int $booking_id
 * @property int $vehicle_id
 * @property \Illuminate\Support\Carbon $queue_date
 * @property bool $is_priority
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $called_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Booking $booking
 * @property-read \App\Models\Vehicle $vehicle
 * @property-read \App\Models\WashProcess|null $washProcess
 */
class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'queue_number',
        'booking_id',
        'vehicle_id',
        'queue_date',
        'is_priority',
        'status',
        'called_at',
    ];

    protected $casts = [
        'queue_date' => 'date',
        'is_priority' => 'boolean',
        'called_at' => 'datetime',
    ];

    public function booking(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function vehicle(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function washProcess(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(WashProcess::class);
    }

    public static function generateQueueNumber(string $vehicleType = 'MOBIL'): string
    {
        $prefix = ($vehicleType === 'MOTOR') ? 'M' : 'A';
        $today = now()->toDateString();

        $latest = self::where('queue_date', $today)
            ->where('queue_number', 'LIKE', $prefix . '%')
            ->latest('id')
            ->first();

        if ($latest) {
            $num = intval(substr($latest->queue_number, 1));
            $nextNum = str_pad($num + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNum = '001';
        }

        return $prefix . $nextNum;
    }
}
