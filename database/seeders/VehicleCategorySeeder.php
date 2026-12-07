<?php

namespace Database\Seeders;

use App\Models\VehicleCategory;
use Illuminate\Database\Seeder;

class VehicleCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // MOTOR
            [
                'name' => 'Motor Bebek / Matic Kecil',
                'type' => 'MOTOR',
                'surcharge_amount' => 0,
                'description' => 'Honda Beat, Vario 125, Scoopy, Supra X, Yamaha Mio, Jupiter Z.',
            ],
            [
                'name' => 'Motor Besar / Maxi',
                'type' => 'MOTOR',
                'surcharge_amount' => 5000,
                'description' => 'Yamaha NMAX, Aerox, XMAX, Honda PCX, ADV, Kawasaki Ninja, CBR 250.',
            ],
            // MOBIL
            [
                'name' => 'City Car / Hatchback',
                'type' => 'MOBIL',
                'surcharge_amount' => 0,
                'description' => 'Honda Brio, Yaris, Jazz, Agya, Ayla, Suzuki Swift, Mazda 2.',
            ],
            [
                'name' => 'MPV / Sedan',
                'type' => 'MOBIL',
                'surcharge_amount' => 10000,
                'description' => 'Toyota Avanza, Xpander, Ertiga, Veloz, Honda Civic, Corolla Altis.',
            ],
            [
                'name' => 'Large MPV',
                'type' => 'MOBIL',
                'surcharge_amount' => 25000,
                'description' => 'Toyota Innova Zenix/Reborn, Alphard, Vellfire, Hyundai Staria, Serena.',
            ],
            [
                'name' => 'SUV / VIP',
                'type' => 'MOBIL',
                'surcharge_amount' => 25000,
                'description' => 'Toyota Fortuner, Mitsubishi Pajero Sport, Hyundai Palisade, CR-V, Land Cruiser.',
            ],
        ];

        foreach ($categories as $cat) {
            VehicleCategory::updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
