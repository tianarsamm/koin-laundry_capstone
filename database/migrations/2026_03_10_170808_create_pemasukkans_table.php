<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pemasukans', function (Blueprint $table) {
    $table->id();
    $table->date('tanggal');
    $table->string('nama_pelanggan');
    $table->string('jenis_layanan'); // cuci_kering, cuci_setrika, setrika
    $table->decimal('berat_kg', 8, 2);
    $table->decimal('harga_per_kg', 10, 2);
    $table->decimal('total', 10, 2);
    $table->enum('status_bayar', ['lunas', 'belum_lunas'])->default('lunas');
    $table->text('keterangan')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemasukkans');
    }
};
