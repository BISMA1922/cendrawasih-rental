<?php

namespace Tests\Feature;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPelangganTest extends TestCase
{
    use RefreshDatabase;

    private Kendaraan $kendaraan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kendaraan = Kendaraan::create([
            'kode_kendaraan' => 'KND-001', 'merk' => 'Toyota', 'model' => 'Avanza', 'jenis' => 'Mobil',
            'plat_nomor' => 'PA 1 AA', 'tahun' => 2022, 'kapasitas' => 7, 'transmisi' => 'Manual',
            'bahan_bakar' => 'Bensin', 'harga_sewa_per_hari' => 300000, 'denda_per_hari' => 50000,
            'status' => 'tersedia',
        ]);
    }

    private function dataDaftar(array $ubah = []): array
    {
        return array_merge([
            'nik' => '9171000000000001', 'nama' => 'Pelanggan Baru', 'jenis_kelamin' => 'L',
            'telepon' => '0812-1111-2222', 'email' => 'baru@contoh.test', 'alamat' => 'Jl. Uji 1',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'setuju' => '1',
        ], $ubah);
    }

    public function test_beranda_publik_menampilkan_kendaraan_tersedia(): void
    {
        $this->get('/')->assertOk()->assertSee('Toyota Avanza');
    }

    public function test_pelanggan_bisa_daftar_dan_masuk(): void
    {
        $this->post(route('portal.register.store'), $this->dataDaftar())
            ->assertRedirect(route('portal.dashboard'));
        $this->assertAuthenticated('pelanggan');

        $this->post(route('portal.logout'));
        $this->assertGuest('pelanggan');

        $this->post(route('portal.login.attempt'), ['email' => 'baru@contoh.test', 'password' => 'rahasia123'])
            ->assertRedirect(route('portal.dashboard'));
        $this->assertAuthenticated('pelanggan');
    }

    public function test_pelanggan_lama_dari_petugas_bisa_aktivasi_akun_dengan_telepon_sama(): void
    {
        $lama = Pelanggan::create([
            'nik' => '9171000000000001', 'nama' => 'Pelanggan Lama', 'jenis_kelamin' => 'L',
            'telepon' => '081211112222', 'alamat' => 'Jl. Lama',
        ]);

        // telepon beda -> ditolak
        $this->post(route('portal.register.store'), $this->dataDaftar(['telepon' => '0899']))
            ->assertSessionHasErrors('nik');

        // telepon sama (format beda) -> akun lama diaktifkan, tidak membuat pelanggan baru
        $this->post(route('portal.register.store'), $this->dataDaftar())->assertRedirect();
        $this->assertSame(1, Pelanggan::count());
        $this->assertTrue($lama->fresh()->punya_akun);
    }

    public function test_alur_pesan_online_lalu_dikonfirmasi_admin(): void
    {
        $pelanggan = Pelanggan::create($this->dataDaftar(['password' => 'rahasia123']));

        $this->actingAs($pelanggan, 'pelanggan')->post(route('portal.pesan.store'), [
            'kendaraan_id' => $this->kendaraan->id,
            'tanggal_sewa' => today()->addDay()->toDateString(),
            'tanggal_kembali_rencana' => today()->addDays(3)->toDateString(),
        ])->assertRedirect();

        $pesanan = Pemesanan::first();
        $this->assertSame('menunggu', $pesanan->status);
        $this->assertSame('online', $pesanan->sumber);
        $this->assertSame(600000, $pesanan->total_biaya);
        $this->assertSame('tersedia', $this->kendaraan->fresh()->status); // belum dipegang

        // Pesanan menunggu tidak dihitung pendapatan
        $this->assertFalse($pesanan->dihitung);

        $admin = User::factory()->create();
        $this->actingAs($admin)->patch(route('pemesanan.konfirmasi', $pesanan), ['uang_muka' => 200000])
            ->assertRedirect(route('pemesanan.show', $pesanan));

        $pesanan->refresh();
        $this->assertSame('berjalan', $pesanan->status);
        $this->assertSame(200000, $pesanan->uang_muka);
        $this->assertSame('disewa', $this->kendaraan->fresh()->status);
    }

    public function test_admin_bisa_menolak_dan_pelanggan_bisa_membatalkan(): void
    {
        $pelanggan = Pelanggan::create($this->dataDaftar());
        $buat = fn () => Pemesanan::create([
            'kode_pemesanan' => 'PSN-UJI-' . uniqid(), 'pelanggan_id' => $pelanggan->id, 'kendaraan_id' => $this->kendaraan->id,
            'tanggal_sewa' => today(), 'tanggal_kembali_rencana' => today()->addDay(), 'lama_sewa' => 1,
            'harga_per_hari' => 300000, 'denda_per_hari' => 50000, 'total_biaya' => 300000,
            'status' => 'menunggu', 'sumber' => 'online',
        ]);

        $a = $buat();
        $this->actingAs(User::factory()->create())
            ->patch(route('pemesanan.tolak', $a), ['catatan_admin' => 'Sedang perawatan'])->assertRedirect();
        $this->assertSame('ditolak', $a->fresh()->status);

        $b = $buat();
        $this->actingAs($pelanggan, 'pelanggan')->patch(route('portal.pesanan.batal', $b))->assertRedirect();
        $this->assertSame('dibatalkan', $b->fresh()->status);
    }

    public function test_pelanggan_tidak_bisa_melihat_pesanan_orang_lain_atau_panel_admin(): void
    {
        $saya = Pelanggan::create($this->dataDaftar());
        $orangLain = Pelanggan::create($this->dataDaftar(['nik' => '9171000000000002', 'email' => 'lain@contoh.test']));
        $pesananOrangLain = Pemesanan::create([
            'kode_pemesanan' => 'PSN-UJI-1', 'pelanggan_id' => $orangLain->id, 'kendaraan_id' => $this->kendaraan->id,
            'tanggal_sewa' => today(), 'tanggal_kembali_rencana' => today()->addDay(), 'lama_sewa' => 1,
            'harga_per_hari' => 300000, 'denda_per_hari' => 50000, 'total_biaya' => 300000, 'status' => 'menunggu',
        ]);

        $this->actingAs($saya, 'pelanggan')->get(route('portal.pesanan.show', $pesananOrangLain))->assertNotFound();
        $this->actingAs($saya, 'pelanggan')->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_tamu_diarahkan_ke_halaman_masuk_pelanggan(): void
    {
        $this->get(route('portal.pesan'))->assertRedirect(route('portal.login'));
        $this->get(route('portal.dashboard'))->assertRedirect(route('portal.login'));
    }
}
