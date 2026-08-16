<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        Destination::create(['name' => 'Taman Safari & Konservasi', 'location' => 'Bogor', 'price' => 150000]);
        Destination::create(['name' => 'Pantai Pasir Putih', 'location' => 'Anyer', 'price' => 35000]);
        Destination::create(['name' => 'Kawah Putih & Geopark', 'location' => 'Bandung', 'price' => 60000]);
    }
}