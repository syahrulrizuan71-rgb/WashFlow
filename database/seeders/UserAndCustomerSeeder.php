<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerLoyalty;
use App\Models\CustomerMembership;
use App\Models\LoyaltyReward;
use App\Models\MembershipPlan;
use App\Models\Role;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndCustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleAdmin = Role::where('slug', 'admin')->first();
        $roleCashier = Role::where('slug', 'cashier')->first();
        $roleWasher = Role::where('slug', 'washer')->first();
        $roleOwner = Role::where('slug', 'owner')->first();
        $roleCustomer = Role::where('slug', 'customer')->first();

        // 1. ADMIN
        User::updateOrCreate(
            ['email' => 'admin@washflow.test'],
            [
                'role_id' => $roleAdmin->id,
                'name' => 'Administrator Utama',
                'phone' => '08110000001',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // 2. KASIR / OPERATOR
        User::updateOrCreate(
            ['email' => 'kasir@washflow.test'],
            [
                'role_id' => $roleCashier->id,
                'name' => 'Rina - Kasir Front Office',
                'phone' => '08110000002',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // 3. PETUGAS CUCI
        User::updateOrCreate(
            ['email' => 'budi.petugas@washflow.test'],
            [
                'role_id' => $roleWasher->id,
                'name' => 'Budi Santoso (Petugas Bay 1)',
                'phone' => '08110000003',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'agus.petugas@washflow.test'],
            [
                'role_id' => $roleWasher->id,
                'name' => 'Agus Pratama (Petugas Bay 2)',
                'phone' => '08110000004',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // 4. OWNER
        User::updateOrCreate(
            ['email' => 'owner@washflow.test'],
            [
                'role_id' => $roleOwner->id,
                'name' => 'H. Hartono (Pimpinan/Owner)',
                'phone' => '08110000005',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // 5. CUSTOMER 1 - Member Sultan (Hendra Wijaya)
        $userCust1 = User::updateOrCreate(
            ['email' => 'hendra.customer@washflow.test'],
            [
                'role_id' => $roleCustomer->id,
                'name' => 'Hendra Wijaya',
                'phone' => '081288881111',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $cust1 = Customer::updateOrCreate(
            ['phone' => '081288881111'],
            [
                'user_id' => $userCust1->id,
                'name' => 'Hendra Wijaya',
                'email' => 'hendra.customer@washflow.test',
                'address' => 'Pondok Indah Blok A No. 12, Jakarta Selatan',
                'total_visits' => 8,
                'total_spent' => 1450000,
            ]
        );

        $catSuv = VehicleCategory::where('name', 'LIKE', '%SUV%')->first();
        $veh1 = Vehicle::updateOrCreate(
            ['plate_number' => 'B 1234 SUL'],
            [
                'customer_id' => $cust1->id,
                'category_id' => $catSuv->id,
                'brand' => 'Toyota',
                'model' => 'Fortuner GR Sport',
                'color' => 'Hitam Metalik',
                'year' => 2024,
                'notes' => 'Cat nano-ceramic coating, gunakan microfiber halus.',
            ]
        );

        // Berikan Member Sultan aktif
        $planSultan = MembershipPlan::where('slug', 'member-sultan')->first();
        CustomerMembership::updateOrCreate(
            ['customer_id' => $cust1->id, 'plan_id' => $planSultan->id],
            [
                'vehicle_id' => $veh1->id,
                'start_date' => now()->subMonth(),
                'expiry_date' => now()->addMonths(5),
                'total_quota' => 10,
                'used_quota' => 3,
                'remaining_quota' => 7,
                'status' => 'ACTIVE',
            ]
        );

        CustomerLoyalty::updateOrCreate(
            ['customer_id' => $cust1->id],
            [
                'total_paid_washes' => 8,
                'current_stamps' => 3, // 8 washes = 1 reward used, now 3 stamps towards next
                'total_rewards_earned' => 1,
            ]
        );

        // 6. CUSTOMER 2 - Member Super Hemat (Siti Rahma)
        $userCust2 = User::updateOrCreate(
            ['email' => 'siti.customer@washflow.test'],
            [
                'role_id' => $roleCustomer->id,
                'name' => 'Siti Rahma',
                'phone' => '081299992222',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $cust2 = Customer::updateOrCreate(
            ['phone' => '081299992222'],
            [
                'user_id' => $userCust2->id,
                'name' => 'Siti Rahma',
                'email' => 'siti.customer@washflow.test',
                'address' => 'Tebet Barat Dalam No. 45, Jakarta Selatan',
                'total_visits' => 6,
                'total_spent' => 650000,
            ]
        );

        $catCity = VehicleCategory::where('name', 'LIKE', '%City Car%')->first();
        $catMaxi = VehicleCategory::where('name', 'LIKE', '%Motor Besar%')->first();

        $veh2 = Vehicle::updateOrCreate(
            ['plate_number' => 'B 2345 SMR'],
            [
                'customer_id' => $cust2->id,
                'category_id' => $catCity->id,
                'brand' => 'Honda',
                'model' => 'Brio RS',
                'color' => 'Putih Mutiara',
                'year' => 2023,
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'B 3456 MAX'],
            [
                'customer_id' => $cust2->id,
                'category_id' => $catMaxi->id,
                'brand' => 'Yamaha',
                'model' => 'NMAX 155 Connected',
                'color' => 'Matte Blue',
                'year' => 2023,
            ]
        );

        $planSuperHemat = MembershipPlan::where('slug', 'member-super-hemat')->first();
        CustomerMembership::updateOrCreate(
            ['customer_id' => $cust2->id, 'plan_id' => $planSuperHemat->id],
            [
                'vehicle_id' => $veh2->id,
                'start_date' => now()->subMonths(2),
                'expiry_date' => now()->addMonths(4),
                'total_quota' => 11, // 10 + 1 bonus
                'used_quota' => 2,
                'remaining_quota' => 9,
                'status' => 'ACTIVE',
            ]
        );

        $loyaltyCust2 = CustomerLoyalty::updateOrCreate(
            ['customer_id' => $cust2->id],
            [
                'total_paid_washes' => 5,
                'current_stamps' => 0, // Telah mencapai 5x, dapat 1 reward
                'total_rewards_earned' => 1,
            ]
        );

        // Terbitkan 1 reward kupon aktif untuk customer 2
        LoyaltyReward::updateOrCreate(
            ['reward_code' => 'RWD-202609-0001'],
            [
                'customer_loyalty_id' => $loyaltyCust2->id,
                'title' => 'Gratis 1x Cuci Reguler (Reward Cuci 5x)',
                'reward_value' => 50000,
                'status' => 'AVAILABLE',
                'expiry_date' => now()->addMonths(3),
            ]
        );

        // 7. CUSTOMER 3 - Reguler Progress Loyalty (Dani Kusuma)
        $userCust3 = User::updateOrCreate(
            ['email' => 'dani.customer@washflow.test'],
            [
                'role_id' => $roleCustomer->id,
                'name' => 'Dani Kusuma',
                'phone' => '081377773333',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $cust3 = Customer::updateOrCreate(
            ['phone' => '081377773333'],
            [
                'user_id' => $userCust3->id,
                'name' => 'Dani Kusuma',
                'email' => 'dani.customer@washflow.test',
                'address' => 'Kemang Raya No. 19, Jakarta Selatan',
                'total_visits' => 4,
                'total_spent' => 280000,
            ]
        );

        $catMpv = VehicleCategory::where('name', 'LIKE', '%MPV%')->first();
        Vehicle::updateOrCreate(
            ['plate_number' => 'B 7890 AVZ'],
            [
                'customer_id' => $cust3->id,
                'category_id' => $catMpv->id,
                'brand' => 'Toyota',
                'model' => 'Avanza Veloz',
                'color' => 'Silver Metallic',
                'year' => 2022,
            ]
        );

        CustomerLoyalty::updateOrCreate(
            ['customer_id' => $cust3->id],
            [
                'total_paid_washes' => 4,
                'current_stamps' => 4, // 4/5 stamps! 1 lagi dapat reward gratis!
                'total_rewards_earned' => 0,
            ]
        );
    }
}
