<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $invoice_number
 * @property int|null $booking_id
 * @property int $customer_id
 * @property int $vehicle_id
 * @property int|null $cashier_user_id
 * @property int|null $customer_membership_id
 * @property int|null $loyalty_reward_id
 * @property float $subtotal_service
 * @property float $subtotal_addons
 * @property float $vehicle_surcharge
 * @property float $discount_amount
 * @property float $reward_deduction
 * @property float $grand_total
 * @property string $payment_status
 * @property string $payment_method
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer $customer
 * @property-read \App\Models\Vehicle $vehicle
 * @property-read \App\Models\User|null $cashier
 * @property-read \App\Models\CustomerMembership|null $membership
 * @property-read \App\Models\LoyaltyReward|null $loyaltyReward
 * @property-read \App\Models\Booking|null $booking
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\TransactionItem[] $items
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Payment[] $payments
 * @property-read \App\Models\Payment|null $latestPayment
 */
class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'booking_id',
        'customer_id',
        'vehicle_id',
        'cashier_user_id',
        'customer_membership_id',
        'loyalty_reward_id',
        'subtotal_service',
        'subtotal_addons',
        'vehicle_surcharge',
        'discount_amount',
        'reward_deduction',
        'grand_total',
        'payment_status',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'subtotal_service' => 'decimal:2',
        'subtotal_addons' => 'decimal:2',
        'vehicle_surcharge' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'reward_deduction' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function booking(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function cashier(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_user_id');
    }

    public function membership(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CustomerMembership::class, 'customer_membership_id');
    }

    public function loyaltyReward(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(LoyaltyReward::class, 'loyalty_reward_id');
    }

    public function items(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function payments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public static function generateInvoiceNumber(): string
    {
        $datePrefix = 'WF-INV-' . date('Ymd') . '-';
        $latest = self::where('invoice_number', 'LIKE', $datePrefix . '%')
            ->orderByDesc('id')
            ->first();

        $counter = 1;
        if ($latest) {
            $parts = explode('-', $latest->invoice_number);
            $lastNum = intval(end($parts));
            $counter = $lastNum + 1;
        }

        $code = $datePrefix . str_pad($counter, 4, '0', STR_PAD_LEFT);
        while (self::where('invoice_number', $code)->exists()) {
            $counter++;
            $code = $datePrefix . str_pad($counter, 4, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}
