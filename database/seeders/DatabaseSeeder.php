<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LayananSeeder::class,
        ]);

        if (! User::where('email', 'admin@laundrycoin.com')->exists()) {
            User::factory()->create([
                'name' => 'Admin Laundry',
                'email' => 'admin@laundrycoin.com',
            ]);
        }

        // Pemasukan::factory()->count(10)->create();
        // Pengeluaran::factory()->count(5)->create();
        
        // Add today data for dashboard - COMMENTED for new structure
        /*
        Pemasukan::create([
            'tanggal' => today(),
            'nama_pelanggan' => 'Pelanggan Hari Ini 1',
            'layanan_id' => 1,
            'berat_kg' => 5.5,
            'harga_per_kg' => 15000,
            'total' => 82500, // 5.5*15000
            'cuci_karyawan' => false,
            'lipat_pakaian' => false,
        ]);
        // Add more as needed after migration
        */
        
        // Add today expenses for dashboard
        Pengeluaran::create([
            'tanggal' => today(),
            'kategori' => 'deterjen',
            'deskripsi' => 'Pembelian deterjen untuk cucian hari ini',
            'jumlah' => 15000,
            'keterangan' => 'Deterjen cair 5 liter',
        ]);
        
        Pengeluaran::create([
            'tanggal' => today(),
            'kategori' => 'listrik',
            'deskripsi' => 'Biaya listrik mesin cuci',
            'jumlah' => 25000,
            'keterangan' => 'Penggunaan mesin cuci dan setrika',
        ]);
    }
}

