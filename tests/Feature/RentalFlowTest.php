<?php

namespace Tests\Feature;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use App\Models\User;
use App\Services\DendaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Kendaraan $kendaraan;
    private Pelanggan $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->kendaraan = Kendaraan::create([
            'kode_kendaraan' => 'KND-001', 'merk' => 'Toyota', 'model' => 'Avanza', 'jenis' => 'Mobil',
            'plat_nomor' => 'PA 1 AA', 'tahun' => 2022, 'kapasitas' => 7, 'transmisi' => 'Manual',
            'bahan_bakar' => 'Bensin', 'harga_sewa_per_hari' => 300000, 'denda_per_hari' => 50000,
            'status' => 'tersedia',
        ]);
        $this->pelanggan = Pelanggan::create([
            'nik' => '1234567890123456', 'nama' => 'Uji Coba', 'jenis_kelamin' => 'L',
            'telepon' => '0812', 'alamat' => 'Jl. Uji',
        ]);
    }

    public function test_hitung_hari_terlambat(): void
    {
        $s = new DendaService();

        $this->assertSame(0, $s->hariTerlambat('2026-12-05', '2026-12-04')); // lebih awal
        $this->assertSame(0, $s->hariTerlambat('2026-12-05', '2026-12-05')); // tepat waktu
        $this->assertSame(3, $s->hariTerlambat('2026-12-05', '2026-12-08')); // telat 3 hari
    }

    public function test_alur_pemesanan_sampai_pengembalian_terlambat(): void
    {
        $this->actingAs($this->admin)->post(route('pemesanan.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'kendaraan_id' => $this->kendaraan->id,
            'tanggal_sewa' => '2026-12-01',
            'tanggal_kembali_rencana' => '2026-12-04',   // 3 hari
            'uang_muka' => 400000,
        ])->assertRedirect();

        $pemesanan = Pemesanan::first();
        $this->assertSame(3, $pemesanan->lama_sewa);
        $this->assertSame(900000, $pemesanan->total_biaya);
        $this->assertSame('disewa', $this->kendaraan->fresh()->status);

        // Kendaraan yang sedang disewa tidak bisa dipesan lagi
        $this->actingAs($this->admin)->post(route('pemesanan.store'), [
            'pelanggan_id' => $this->pelanggan->id,
            'kendaraan_id' => $this->kendaraan->id,
            'tanggal_sewa' => '2026-12-02',
            'tanggal_kembali_rencana' => '2026-12-03',
        ])->assertSessionHasErrors('kendaraan_id');

        // Dikembalikan terlambat 2 hari + biaya kerusakan
        $this->actingAs($this->admin)->post(route('pengembalian.store'), [
            'pemesanan_id' => $pemesanan->id,
            'tanggal_dikembalikan' => '2026-12-06',
            'kondisi' => 'rusak_ringan',
            'biaya_kerusakan' => 150000,
        ])->assertRedirect();

        $kembali = $pemesanan->fresh()->pengembalian;
        $this->assertSame(2, $kembali->hari_terlambat);
        $this->assertSame(100000, $kembali->denda_keterlambatan);   // 2 x 50.000
        $this->assertSame(250000, $kembali->total_denda);           // + 150.000
        $this->assertSame(750000, $kembali->sisa_pembayaran);       // (900.000 - 400.000) + 250.000
        $this->assertSame('selesai', $pemesanan->fresh()->status);
        $this->assertSame('tersedia', $this->kendaraan->fresh()->status);
    }

    public function test_halaman_utama_dan_export_bisa_diakses(): void
    {
        $this->actingAs($this->admin);

        foreach (['dashboard', 'kendaraan.index', 'pelanggan.index', 'pemesanan.index',
                  'pemesanan.create', 'pengembalian.index', 'pengembalian.create', 'laporan.index'] as $route) {
            $this->get(route($route))->assertOk();
        }

        $this->get(route('laporan.export'))->assertOk()->assertDownload();
        $this->get(route('kendaraan.export'))->assertOk()->assertDownload();
    }
}
