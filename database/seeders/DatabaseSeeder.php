<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin RentGo',
            'email' => 'admin@rentgo.id',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081100001001',
            'sim_number' => null,
        ]);

        User::create([
            'name' => 'Avas Mochti',
            'email' => 'customer@rentgo.id',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567890',
            'sim_number' => '3174051208950001',
        ]);

        $mpv = VehicleCategory::create([
            'name' => 'MPV Keluarga',
            'slug' => 'mpv-keluarga',
            'description' => 'Kendaraan keluarga berkapasitas 7 penumpang yang nyaman untuk perjalanan dalam maupun luar kota.',
        ]);

        $suv = VehicleCategory::create([
            'name' => 'Compact & Full SUV',
            'slug' => 'suv',
            'description' => 'Sport Utility Vehicle tangguh dengan ground clearance tinggi dan fitur keselamatan modern.',
        ]);

        $ev = VehicleCategory::create([
            'name' => 'Kendaraan Listrik (EV)',
            'slug' => 'ev',
            'description' => 'Armada ramah lingkungan bertenaga listrik penuh dengan akselerasi halus dan bebas ganjil genap.',
        ]);

        $motor = VehicleCategory::create([
            'name' => 'Sepeda Motor',
            'slug' => 'motor',
            'description' => 'Pilihan skuter maxi dan motor sport untuk mobilitas harian yang lincah dan efisien.',
        ]);

        $vehicles = [
            [
                'vehicle_category_id' => $mpv->id,
                'brand' => 'Toyota',
                'model' => 'Avanza 1.5 G CVT',
                'plate_number' => 'B 1892 KRF',
                'year' => 2023,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'seat_capacity' => 7,
                'daily_rate' => 450000,
                'late_fee_per_hour' => 50000,
                'status' => 'available',
                'description' => 'Dual VVT-i irit bensin, AC double blower dingin merata, cocok untuk perjalanan keluarga.',
            ],
            [
                'vehicle_category_id' => $mpv->id,
                'brand' => 'Toyota',
                'model' => 'Innova Zenix Hybrid 2.0 V',
                'plate_number' => 'B 2401 SSN',
                'year' => 2024,
                'transmission' => 'matic',
                'fuel_type' => 'hybrid',
                'seat_capacity' => 7,
                'daily_rate' => 850000,
                'late_fee_per_hour' => 75000,
                'status' => 'available',
                'description' => 'MPV premium dengan captain seat dan mesin hybrid generasi ke-5 yang sangat efisien.',
            ],
            [
                'vehicle_category_id' => $suv->id,
                'brand' => 'Honda',
                'model' => 'HR-V RS Turbo',
                'plate_number' => 'B 1540 RSY',
                'year' => 2024,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'seat_capacity' => 5,
                'daily_rate' => 750000,
                'late_fee_per_hour' => 75000,
                'status' => 'available',
                'description' => 'SUV kompak sporty dilengkapi panoramic glass roof dan Honda Sensing.',
            ],
            [
                'vehicle_category_id' => $ev->id,
                'brand' => 'Hyundai',
                'model' => 'Ioniq 5 Signature Long Range',
                'plate_number' => 'B 2108 EVX',
                'year' => 2024,
                'transmission' => 'matic',
                'fuel_type' => 'listrik',
                'seat_capacity' => 5,
                'daily_rate' => 1450000,
                'late_fee_per_hour' => 125000,
                'status' => 'available',
                'description' => 'Mobil listrik murni jarak tempuh hingga 451 km, mendukung fast charging dan fitur V2L.',
            ],
            [
                'vehicle_category_id' => $motor->id,
                'brand' => 'Yamaha',
                'model' => 'NMAX 155 Connected',
                'plate_number' => 'B 3762 UXK',
                'year' => 2024,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'seat_capacity' => 2,
                'daily_rate' => 160000,
                'late_fee_per_hour' => 25000,
                'status' => 'available',
                'description' => 'Skuter maxi nyaman dengan bagasi luas dan sistem pengereman ABS dual channel.',
            ],
            [
                'vehicle_category_id' => $motor->id,
                'brand' => 'Kawasaki',
                'model' => 'Ninja ZX-25R',
                'plate_number' => 'B 4921 NZX',
                'year' => 2023,
                'transmission' => 'manual',
                'fuel_type' => 'bensin',
                'seat_capacity' => 2,
                'daily_rate' => 450000,
                'late_fee_per_hour' => 50000,
                'status' => 'available',
                'description' => 'Motor sport 250cc 4-silinder dengan transmisi manual 6-speed dan quick shifter.',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
