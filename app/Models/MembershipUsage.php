<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $customer_membership_id
 * @property int|null $transaction_id
 * @property string|null $service_name
 * @property int $quota_before
 * @property int $quota_after
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon $used_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CustomerMembership $customerMembership
 * @property-read \App\Models\Transaction|null $transaction
 */
class MembershipUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_membership_id',
        'transaction_id',
        'service_name',
        'quota_before',
        'quota_after',
        'notes',
        'used_at',
    ];

    protected $casts = [
        'quota_before' => 'integer',
        'quota_after' => 'integer',
        'used_at' => 'datetime',
    ];

    public function customerMembership(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CustomerMembership::class, 'customer_membership_id');
    }

    public function transaction(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
