<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->unique()->constrained('pemesanan')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_dikembalikan');
            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->unsignedBigInteger('denda_keterlambatan')->default(0);
            $table->string('kondisi', 15)->default('baik');          // baik, rusak_ringan, rusak_berat
            $table->unsignedBigInteger('biaya_kerusakan')->default(0);
            $table->unsignedBigInteger('total_denda')->default(0);
            $table->unsignedBigInteger('sisa_pembayaran')->default(0); // sisa sewa + total denda
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
