<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kendaraan', 20)->unique();
            $table->string('merk', 50);
            $table->string('model', 80);
            $table->string('jenis', 20);                 // Mobil, Minibus, Bus, Motor
            $table->string('plat_nomor', 15)->unique();
            $table->unsignedSmallInteger('tahun');
            $table->string('warna', 30)->nullable();
            $table->unsignedTinyInteger('kapasitas')->default(4); // jumlah penumpang
            $table->string('transmisi', 10)->default('Manual');
            $table->string('bahan_bakar', 10)->default('Bensin');
            $table->unsignedBigInteger('harga_sewa_per_hari');
            $table->unsignedBigInteger('denda_per_hari');           // denda keterlambatan per hari
            $table->string('status', 15)->default('tersedia');      // tersedia, disewa, perawatan
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['status', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
