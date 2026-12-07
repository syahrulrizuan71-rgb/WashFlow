<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\LoyaltyReward;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Support\Facades\DB;

class BillingService
{
    protected MembershipService $membershipService;
    protected LoyaltyService $loyaltyService;

    public function __construct(MembershipService $membershipService, LoyaltyService $loyaltyService)
    {
        $this->membershipService = $membershipService;
        $this->loyaltyService = $loyaltyService;
    }

    /**
     * Menghitung total transaksi secara ketat di Backend
     */
    public function calculateBillingDetails(
        int $vehicleId,
        ?int $packageId = null,
        ?int $serviceId = null,
        array $addonIds = [],
        ?int $customerMembershipId = null,
        ?int $loyaltyRewardId = null
    ): array {
        $vehicle = Vehicle::with('category', 'customer')->findOrFail($vehicleId);
        $category = $vehicle->category;
        $surcharge = $category ? (float)$category->surcharge_amount : 0;

        $subtotalService = 0;
        $serviceName = 'Layanan Cuci';

        if ($packageId) {
            $package = ServicePackage::find($packageId);
            if ($package) {
                $serviceName = $package->name;
                $isLarge = $category && in_array($category->type, ['MOBIL']) && (str_contains(strtolower($category->name), 'large') || str_contains(strtolower($category->name), 'suv') || str_contains(strtolower($category->name), 'vip'));
                $subtotalService = $isLarge ? (float)$package->price_large_vip : (float)$package->price_small_medium;
            }
        } elseif ($serviceId) {
            $service = Service::find($serviceId);
            if ($service) {
                $serviceName = $service->name;
                $subtotalService = (float)$service->base_price;
            }
        }

        $subtotalAddons = 0;
        $addonItems = [];
        if (!empty($addonIds)) {
            $addons = ServiceAddon::whereIn('id', $addonIds)->get();
            foreach ($addons as $addon) {
                $subtotalAddons += (float)$addon->price;
                $addonItems[] = [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'price' => (float)$addon->price,
                ];
            }
        }

        $discountMembership = 0;
        $usedMembership = null;
        if ($customerMembershipId) {
            $membership = CustomerMembership::with('plan')->find($customerMembershipId);
            if ($membership && $membership->isValid()) {
                $usedMembership = $membership;
                // Diskon 100% biaya layanan pokok
                $discountMembership = $subtotalService;
            }
        }

        $discountReward = 0;
        $usedReward = null;
        if ($loyaltyRewardId && !$usedMembership) { // Jika tidak pakai membership, bisa gunakan kupon reward
            $reward = LoyaltyReward::find($loyaltyRewardId);
            if ($reward && $reward->status === 'AVAILABLE') {
                $usedReward = $reward;
                $discountReward = min($subtotalService, (float)$reward->reward_value);
            }
        }

        $grossTotal = $subtotalService + $subtotalAddons + $surcharge;
        $grandTotal = max(0, $grossTotal - $discountMembership - $discountReward);

        return [
            'vehicle' => $vehicle,
            'customer' => $vehicle->customer,
            'service_name' => $serviceName,
            'subtotal_service' => $subtotalService,
            'subtotal_addons' => $subtotalAddons,
            'vehicle_surcharge' => $surcharge,
            'discount_membership' => $discountMembership,
            'discount_reward' => $discountReward,
            'grand_total' => $grandTotal,
            'addons' => $addonItems,
            'membership' => $usedMembership,
            'reward' => $usedReward,
        ];
    }

    /**
     * Memproses checkout transaksi dan mencetak struk
     */
    public function checkout(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $booking = !empty($data['booking_id']) ? Booking::find($data['booking_id']) : null;
            $vehicleId = $data['vehicle_id'] ?? ($booking ? $booking->vehicle_id : null);
            $packageId = $data['package_id'] ?? ($booking ? $booking->package_id : null);
            $serviceId = $data['service_id'] ?? ($booking ? $booking->service_id : null);
            $addonIds = $data['addon_ids'] ?? ($booking ? $booking->addons()->pluck('service_addons.id')->toArray() : []);
            $membershipId = $data['customer_membership_id'] ?? null;
            $rewardId = $data['loyalty_reward_id'] ?? null;

            $billing = $this->calculateBillingDetails(
                $vehicleId,
                $packageId,
                $serviceId,
                $addonIds,
                $membershipId,
                $rewardId
            );

            $customer = $billing['customer'];
            $vehicle = $billing['vehicle'];
            $grandTotal = $billing['grand_total'];
            $amountPaid = (float)($data['amount_paid'] ?? $grandTotal);
            $paymentMethod = $data['payment_method'] ?? 'CASH';

            if ($paymentMethod === 'CASH' && $amountPaid < $grandTotal) {
                throw new \Exception('Nominal pembayaran tunai kurang dari total tagihan.');
            }

            $changeAmount = ($paymentMethod === 'CASH') ? max(0, $amountPaid - $grandTotal) : 0;
            $invoiceNumber = Transaction::generateInvoiceNumber();

            $cashierId = $data['cashier_user_id'] ?? null;
            if (!$cashierId && app()->bound('request') && request()) {
                try {
                    $cashierId = auth()->check() ? auth()->id() : null;
                } catch (\Throwable $e) {
                    $cashierId = null;
                }
            }

            $transaction = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'booking_id' => $booking ? $booking->id : null,
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'cashier_user_id' => $cashierId,
                'customer_membership_id' => $membershipId,
                'loyalty_reward_id' => $rewardId,
                'subtotal_service' => $billing['subtotal_service'],
                'subtotal_addons' => $billing['subtotal_addons'],
                'vehicle_surcharge' => $billing['vehicle_surcharge'],
                'discount_amount' => $billing['discount_membership'],
                'reward_deduction' => $billing['discount_reward'],
                'grand_total' => $grandTotal,
                'payment_status' => 'PAID',
                'payment_method' => $paymentMethod,
                'notes' => $data['notes'] ?? null,
            ]);

            // Catat Item Transaksi
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'item_type' => $packageId ? 'PACKAGE' : 'SERVICE',
                'item_name' => $billing['service_name'],
                'price' => $billing['subtotal_service'],
                'quantity' => 1,
                'subtotal' => $billing['subtotal_service'],
            ]);

            if ($billing['vehicle_surcharge'] > 0) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_type' => 'SERVICE',
                    'item_name' => "Surcharge Kategori {$vehicle->category->name}",
                    'price' => $billing['vehicle_surcharge'],
                    'quantity' => 1,
                    'subtotal' => $billing['vehicle_surcharge'],
                ]);
            }

            foreach ($billing['addons'] as $addon) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_type' => 'ADDON',
                    'item_name' => $addon['name'],
                    'price' => $addon['price'],
                    'quantity' => 1,
                    'subtotal' => $addon['price'],
                ]);
            }

            // Catat Pembayaran
            Payment::create([
                'transaction_id' => $transaction->id,
                'payment_method' => $paymentMethod,
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'reference_number' => $data['reference_number'] ?? null,
                'paid_at' => now(),
            ]);

            // Eksekusi Pemotongan Kuota Membership jika digunakan
            if ($billing['membership']) {
                $this->membershipService->useQuota(
                    $billing['membership'],
                    $billing['service_name'],
                    $transaction->id,
                    "Potong kuota invoice #{$transaction->invoice_number}"
                );
            }

            // Eksekusi Klaim Reward Voucher jika digunakan
            if ($billing['reward']) {
                $this->loyaltyService->claimReward($billing['reward'], $transaction);
            }

            // Eksekusi Penambahan Stamp Loyalitas jika transaksi berbayar (tidak menggunakan membership gratis 100%)
            if (!$billing['membership'] && $grandTotal > 0) {
                $this->loyaltyService->recordPaidWash($customer, $transaction);
            }

            // Update status booking & queue jika ada
            if ($booking) {
                $booking->update(['status' => 'PAID']);
                if ($booking->queue) {
                    $booking->queue->update(['status' => 'COMPLETED']);
                }
            }

            // Update Statistik Customer
            $customer->increment('total_visits', 1);
            $customer->increment('total_spent', $grandTotal);

            AuditLog::log(
                'CHECKOUT',
                'POS',
                "Transaksi #{$transaction->invoice_number} selesai senilai Rp" . number_format($grandTotal, 0, ',', '.') . " ({$customer->name} - {$vehicle->plate_number})",
                null,
                $transaction->toArray()
            );

            return $transaction;
        });
    }
}
