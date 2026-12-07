<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pemesanan', 30)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->foreignId('kendaraan_id')->constrained('kendaraan')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali_rencana');
            $table->unsignedInteger('lama_sewa');                    // hari
            $table->unsignedBigInteger('harga_per_hari');            // snapshot harga saat dipesan
            $table->unsignedBigInteger('denda_per_hari');            // snapshot denda saat dipesan
            $table->boolean('dengan_sopir')->default(false);
            $table->unsignedBigInteger('biaya_sopir_per_hari')->default(0);
            $table->unsignedBigInteger('total_biaya');
            $table->unsignedBigInteger('uang_muka')->default(0);
            $table->string('status', 15)->default('berjalan');       // berjalan, selesai, dibatalkan
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_sewa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
