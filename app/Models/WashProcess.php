<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $queue_id
 * @property int $booking_id
 * @property int|null $washer_user_id
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $finishing_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Queue $queue
 * @property-read \App\Models\Booking $booking
 * @property-read \App\Models\User|null $washer
 */
class WashProcess extends Model
{
    use HasFactory;

    protected $fillable = [
        'queue_id',
        'booking_id',
        'washer_user_id',
        'status',
        'started_at',
        'finishing_at',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finishing_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function queue(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Queue::class);
    }

    public function booking(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function washer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'washer_user_id');
    }
}
