<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::updateOrCreate([
            'name' => 'Cuci Tas',
        ], [
            'name' => 'Cuci Tas',
            'description' => 'Mencuci tas atau backpack besar .',
            'price' => 500000,
        ]);

        Service::updateOrCreate([
            'name' => 'Cuci Sepatu',
        ], [
            'name' => 'Cuci Sepatu',
            'description' => 'Cuci Sepatu dan Heels.',
            'price' => 300000,
        ]);

        Service::updateOrCreate([
            'name' => 'Dry Cleaning',
        ], [
            'name' => 'Dry Cleaning',
            'description' => 'Professional dry cleaning service.',
            'price' => 200000,
        ]);

        Service::updateOrCreate([
            'name' => 'Carpet Cleaning',
        ], [
            'name' => 'Carpet Cleaning',
            'description' => 'Deep cleaning for carpets.',
            'price' => 100000,
        ]);
    }
}
