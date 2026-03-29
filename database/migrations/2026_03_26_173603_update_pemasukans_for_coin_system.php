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
            $table->dropColumn(['berat_kg', 'harga_per_kg']);
            $table->unsignedInteger('jumlah_koin')->default(1);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemasukans', function (Blueprint $table) {
            $table->dropColumn('jumlah_koin');
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('harga_per_kg', 10, 2);
        });
    }

};

