<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\MembershipPlan;
use App\Models\MembershipUsage;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class MembershipService
{
    /**
     * Mendaftarkan atau membeli paket membership untuk customer
     */
    public function subscribe(Customer $customer, MembershipPlan $plan, ?Vehicle $vehicle = null, string $paymentMethod = 'CASH'): CustomerMembership
    {
        return DB::transaction(function () use ($customer, $plan, $vehicle, $paymentMethod) {
            $totalQuota = $plan->total_quota + $plan->bonus_quota;
            $startDate = now()->toDateString();
            $expiryDate = now()->addMonths($plan->duration_months)->toDateString();

            // Hitung surcharge jika kendaraan besar
            $surcharge = 0;
            if ($vehicle && $vehicle->category && in_array($vehicle->category->type, ['MOBIL']) && (str_contains(strtolower($vehicle->category->name), 'large') || str_contains(strtolower($vehicle->category->name), 'suv'))) {
                $surcharge = (float)$plan->surcharge_large_vehicle;
            }

            $grandTotal = (float)$plan->price + $surcharge;

            $membership = CustomerMembership::create([
                'customer_id' => $customer->id,
                'plan_id' => $plan->id,
                'vehicle_id' => $vehicle ? $vehicle->id : null,
                'start_date' => $startDate,
                'expiry_date' => $expiryDate,
                'total_quota' => $totalQuota,
                'used_quota' => 0,
                'remaining_quota' => $totalQuota,
                'status' => 'ACTIVE',
            ]);

            // Catat transaksi pembelian membership
            $invoiceNumber = Transaction::generateInvoiceNumber();
            $transaction = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle ? $vehicle->id : ($customer->vehicles()->first()?->id ?? 1),
                'cashier_user_id' => auth()->id(),
                'subtotal_service' => $plan->price,
                'subtotal_addons' => 0,
                'vehicle_surcharge' => $surcharge,
                'discount_amount' => 0,
                'reward_deduction' => 0,
                'grand_total' => $grandTotal,
                'payment_status' => 'PAID',
                'payment_method' => $paymentMethod,
                'notes' => "Pembelian paket {$plan->name} ({$totalQuota}x kuota)",
            ]);

            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'item_type' => 'MEMBERSHIP',
                'item_name' => "Paket {$plan->name} ({$totalQuota} Kuota Cuci)",
                'price' => $plan->price,
                'quantity' => 1,
                'subtotal' => $plan->price,
            ]);

            Payment::create([
                'transaction_id' => $transaction->id,
                'payment_method' => $paymentMethod,
                'amount_paid' => $grandTotal,
                'change_amount' => 0,
                'reference_number' => 'MEM-' . time(),
                'paid_at' => now(),
            ]);

            // Update statistik customer
            $customer->increment('total_spent', $grandTotal);

            AuditLog::log(
                'BUY_MEMBERSHIP',
                'MEMBERSHIP',
                "Customer {$customer->name} membeli {$plan->name} senilai Rp" . number_format($grandTotal, 0, ',', '.') . " (Kuota: {$totalQuota}x)",
                null,
                $membership->toArray()
            );

            return $membership;
        });
    }

    /**
     * Memotong kuota membership dan mencatat riwayat log
     */
    public function useQuota(CustomerMembership $membership, string $serviceName, ?int $transactionId = null, ?string $notes = null): MembershipUsage
    {
        return DB::transaction(function () use ($membership, $serviceName, $transactionId, $notes) {
            if (!$membership->isValid()) {
                throw new \Exception('Membership tidak valid, kuota habis, atau sudah kedaluwarsa.');
            }

            $before = $membership->remaining_quota;
            $after = $before - 1;

            $membership->decrement('remaining_quota', 1);
            $membership->increment('used_quota', 1);

            if ($after <= 0) {
                $membership->update(['status' => 'USED_UP']);
            }

            $usage = MembershipUsage::create([
                'customer_membership_id' => $membership->id,
                'transaction_id' => $transactionId,
                'service_name' => $serviceName,
                'quota_before' => $before,
                'quota_after' => $after,
                'notes' => $notes ?? "Penggunaan kuota cuci untuk {$serviceName}",
                'used_at' => now(),
            ]);

            AuditLog::log(
                'USE_MEMBERSHIP',
                'MEMBERSHIP',
                "Kuota membership {$membership->plan->name} milik {$membership->customer->name} dipotong (Sisa: {$after}/{$membership->total_quota})",
                ['remaining_quota' => $before],
                ['remaining_quota' => $after, 'status' => $membership->status]
            );

            return $usage;
        });
    }
}
