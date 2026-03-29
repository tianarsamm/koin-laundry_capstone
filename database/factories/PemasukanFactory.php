<?php

namespace Database\Factories;

use App\Models\Layanan;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Pemasukan;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pemasukan>
 */
class PemasukanFactory extends Factory
{
    protected $model = Pemasukan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $layanan = Layanan::inRandomOrder()->first() ?? Layanan::first();
        $koin = rand(1,10);
        $addon_fee = (fake()->boolean(20) ? 10000 : 0) + (fake()->boolean(20) ? 10000 : 0);
        $total = $layanan->harga_per_kg * $koin + $addon_fee;

        return [
            'tanggal' => fake()->dateTimeBetween('-30 days')->format('Y-m-d'),
            'nama_pelanggan' => fake()->name(),
            'layanan_id' => $layanan->id,
            'jumlah_koin' => $koin,
            'total' => $total,
            'cuci_karyawan' => fake()->boolean(20),
            'lipat_pakaian' => fake()->boolean(20),
            'keterangan' => fake()->sentence(),
        ];
    }
}

