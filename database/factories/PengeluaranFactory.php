<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengeluaran>
 */
class PengeluaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tanggal' => now()->subDays(rand(0,30)),
            'kategori' => fake()->randomElement(['deterjen', 'listrik', 'air', 'gaji', 'perbaikan']),
            'deskripsi' => fake()->sentence(),
            'jumlah' => rand(10000, 100000)/100,
            'keterangan' => fake()->sentence(),
        ];
    }
}
