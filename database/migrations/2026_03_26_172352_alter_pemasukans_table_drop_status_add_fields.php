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
        Schema::table('pemasukans', function (Blueprint $table) {
            $table->dropColumn('status_bayar');
            $table->dropColumn('jenis_layanan');
$table->foreignId('layanan_id')->constrained('layanans')->onDelete('restrict');

            $table->boolean('cuci_karyawan')->default(false);
            $table->boolean('lipat_pakaian')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemasukans', function (Blueprint $table) {
            $table->string('jenis_layanan');
            $table->enum('status_bayar', ['lunas', 'belum_lunas'])->default('lunas');
$table->dropForeign(['layanan_id']);
            $table->dropColumn(['layanan_id', 'cuci_karyawan', 'lipat_pakaian']);

        });
    }
};

