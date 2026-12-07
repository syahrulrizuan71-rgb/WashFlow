<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndCustomerSeeder extends Seeder
{
    /**
     * Seed only the default Administrator account.
     * Additional staff accounts can be created by Admin via /admin/users.
     */
    public function run(): void
    {
        $roleAdmin = Role::where('slug', 'admin')->first();

        if (! $roleAdmin) {
            return;
        }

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
    }
}
