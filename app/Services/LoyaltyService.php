<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\CustomerLoyalty;
use App\Models\LoyaltyReward;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class LoyaltyService
{
    /**
     * Menambahkan stamp loyalty setelah transaksi cuci berbayar selesai
     */
    public function recordPaidWash(Customer $customer, Transaction $transaction): array
    {
        return DB::transaction(function () use ($customer, $transaction) {
            $loyalty = CustomerLoyalty::firstOrCreate(
                ['customer_id' => $customer->id],
                [
                    'total_paid_washes' => 0,
                    'current_stamps' => 0,
                    'total_rewards_earned' => 0,
                ]
            );

            $loyalty->increment('total_paid_washes', 1);
            $loyalty->increment('current_stamps', 1);

            $earnedReward = null;

            // Jika mencapai 5 stamp, berikan 1 reward cuci gratis reguler
            if ($loyalty->current_stamps >= 5) {
                $loyalty->decrement('current_stamps', 5);
                $loyalty->increment('total_rewards_earned', 1);

                $rewardCode = 'RWD-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -6));
                $earnedReward = LoyaltyReward::create([
                    'customer_loyalty_id' => $loyalty->id,
                    'reward_code' => $rewardCode,
                    'title' => 'Gratis 1x Cuci Paket Reguler (Reward Cuci 5x)',
                    'reward_value' => 50000,
                    'status' => 'AVAILABLE',
                    'expiry_date' => now()->addMonths(3)->toDateString(),
                ]);

                AuditLog::log(
                    'EARN_REWARD',
                    'LOYALTY',
                    "Customer {$customer->name} mencapai milestone 5x cuci dan mendapatkan Kupon Reward: {$rewardCode}"
                );
            }

            return [
                'current_stamps' => $loyalty->current_stamps,
                'total_paid_washes' => $loyalty->total_paid_washes,
                'earned_reward' => $earnedReward,
            ];
        });
    }

    /**
     * Mengklaim reward voucher loyalitas saat transaksi di kasir
     */
    public function claimReward(LoyaltyReward $reward, Transaction $transaction): bool
    {
        return DB::transaction(function () use ($reward, $transaction) {
            if ($reward->status !== 'AVAILABLE') {
                throw new \Exception('Kupon reward ini sudah pernah digunakan atau kedaluwarsa.');
            }

            $reward->update([
                'status' => 'CLAIMED',
                'claimed_at' => now(),
                'transaction_id' => $transaction->id,
            ]);

            AuditLog::log(
                'CLAIM_REWARD',
                'LOYALTY',
                "Voucher reward {$reward->reward_code} senilai Rp" . number_format($reward->reward_value, 0, ',', '.') . " berhasil diklaim pada transaksi {$transaction->invoice_number}."
            );

            return true;
        });
    }
}
