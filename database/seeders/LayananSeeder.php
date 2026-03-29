<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        Layanan::create(['nama' => 'Cuci biasa', 'harga_per_kg' => 15000]);
        Layanan::create(['nama' => 'Pengering lvl 1', 'harga_per_kg' => 15000]);
        Layanan::create(['nama' => 'Pengering lvl 2', 'harga_per_kg' => 22000]);
        Layanan::create(['nama' => 'Pengering lvl 3', 'harga_per_kg' => 30000]);
    }
}

