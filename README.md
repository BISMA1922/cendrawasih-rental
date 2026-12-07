# Cendrawasih Tour N Travel — Aplikasi Rental Kendaraan (Laravel)

Aplikasi administrasi rental kendaraan berbasis **Laravel 12** dan **MySQL** dengan fitur:

| Modul | Isi |
|---|---|
| **Data Kendaraan** | CRUD armada (mobil, minibus, bus, motor), foto, harga sewa & denda per hari, status (Tersedia / Disewa / Perawatan), riwayat sewa, export Excel |
| **Data Pelanggan** | CRUD pelanggan (NIK, telepon, SIM, alamat) |
| **Pemesanan** | Pilih pelanggan & kendaraan tersedia, hitung lama sewa & total otomatis, opsi sopir, uang muka, cetak nota, batalkan |
| **Pengembalian** | Catat tanggal kembali & kondisi, **hitung denda keterlambatan otomatis (live)**, biaya kerusakan, cetak bukti |
| **Laporan** | Filter periode & status, ringkasan pendapatan/denda, rekap per jenis kendaraan, **export ke Excel (.xlsx)** |
| **Dashboard** | Statistik armada, pendapatan bulan ini, pesanan online menunggu konfirmasi, kendaraan terlambat & jatuh tempo |
| **Portal Pelanggan** | Halaman depan publik berisi katalog armada, daftar & masuk akun pelanggan, pesan kendaraan online, pantau status pesanan & denda, ubah profil/password |

## Alamat halaman & akun

| Untuk | Alamat | Akun contoh (dari seeder) |
|---|---|---|
| Pelanggan (situs publik) | http://127.0.0.1:8000 | `yohanes@contoh.test` / `password` atau `maria@contoh.test` / `password` |
| Admin / petugas | http://127.0.0.1:8000/admin | `admin@cendrawasih.test` / `password` |

**Alur pesanan online:** pelanggan memesan di portal → status **Menunggu Konfirmasi** (kendaraan belum
dipegang) → petugas membuka *Pemesanan* (ada badge merah di menu) → **Konfirmasi** (boleh isi uang muka,
kendaraan jadi *Disewa*) atau **Tolak** dengan alasan yang terlihat oleh pelanggan. Pelanggan bisa
membatalkan sendiri selama pesanan masih menunggu. Setelah dikonfirmasi, pengembalian & denda diproses
petugas seperti biasa dan hasilnya terlihat di akun pelanggan.

Pelanggan lama yang dulu diinput petugas bisa mengaktifkan akun lewat **Daftar** dengan NIK dan nomor
telepon yang sama — riwayat sewanya tetap tersambung.

## Sudah memasang versi sebelumnya?

1. Salin semua isi paket ini ke project, timpa file yang sama (termasuk `bootstrap/app.php` dan `config/auth.php`).
2. Jalankan:
   ```bash
   php artisan migrate        # menambah kolom akun pelanggan & sumber pesanan, data lama tetap aman
   php artisan db:seed        # opsional: memberi akun login ke 2 pelanggan contoh
   php artisan optimize:clear
   ```
3. Panel admin sekarang ada di **/admin**; halaman depan `/` menjadi situs pelanggan.

Tampilan memakai Bootstrap 5 via CDN, jadi **tidak perlu npm / Vite**.

---

## Logo & warna

Logo ada di `public/images/logo.png` (ikon tab browser: `public/favicon.png`). Ganti file itu dengan logo lain
bila perlu. Palet warna mengikuti logo: biru tua `#104D8F`, biru tua gelap `#0A3463`, biru cerah `#1B8AD8`,
biru muda `#B6E8FC`. Warna diatur lewat variabel `--cw-teal`, `--cw-gold`, dst. di bagian `<style>` pada
`resources/views/layouts/app.blade.php` dan `layouts/portal.blade.php` (nama variabel dipertahankan dari
versi awal, nilainya sudah biru).

## 1. Kebutuhan

- PHP 8.2+ dengan ekstensi `pdo_mysql`, `zip`, `gd`, `xml`, `mbstring`
- Composer 2
- **MySQL 5.7+ / 8.x** atau **MariaDB 10.3+** (XAMPP, Laragon, atau server MySQL biasa)

> Pengguna XAMPP: pastikan baris `extension=zip` dan `extension=gd` di `php.ini` tidak diberi
> tanda `;` di depannya (dibutuhkan paket export Excel), lalu restart Apache.

## 2. Buat database MySQL

Nyalakan MySQL, lalu buat database kosong lewat phpMyAdmin atau terminal:

```sql
CREATE DATABASE cendrawasih_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 3. Instalasi

```bash
# 1. Buat project Laravel 12 baru
composer create-project laravel/laravel:^12.0 cendrawasih-rental
cd cendrawasih-rental

# 2. Pasang paket export Excel
composer require maatwebsite/excel:^3.1

# 3. Salin semua isi folder paket ini ke dalam project (timpa file yang sama), termasuk
#    file tersembunyi .env.example: app/, config/, database/, resources/, routes/, tests/, .env.example

# 4. Pakai konfigurasi MySQL
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# 5. Sesuaikan DB_USERNAME / DB_PASSWORD di .env bila MySQL Anda memakai password

# 6. Buat tabel & isi data contoh di MySQL
php artisan migrate:fresh --seed

# 7. Tautkan folder storage (untuk foto kendaraan)
php artisan storage:link

# 8. Jalankan
php artisan serve
```

- Situs pelanggan: http://127.0.0.1:8000 (contoh: `yohanes@contoh.test` / `password`)
- Panel admin: http://127.0.0.1:8000/admin (`admin@cendrawasih.test` / `password`)

> Segera ganti password admin setelah dipakai sungguhan.

### Pengaturan database di `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cendrawasih_rental
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
```

Setelah migrasi, database `cendrawasih_rental` berisi tabel aplikasi `kendaraan`, `pelanggan`,
`pemesanan`, dan `pengembalian` (dengan foreign key InnoDB), ditambah tabel bawaan Laravel
(`users`, `sessions`, `cache`, `jobs`, `migrations`, dll.).

### Masalah umum

| Pesan error | Solusi |
|---|---|
| `SQLSTATE[HY000] [1049] Unknown database` | Database belum dibuat — jalankan langkah 2 |
| `SQLSTATE[HY000] [1045] Access denied` | `DB_USERNAME` / `DB_PASSWORD` di `.env` salah |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL belum menyala, atau port bukan 3306 |
| `could not find driver` | Aktifkan `extension=pdo_mysql` di `php.ini` |
| `Specified key was too long` | Sudah ditangani `Schema::defaultStringLength(191)` di `AppServiceProvider` |
| Perubahan `.env` tidak terbaca | `php artisan config:clear` |

### Identitas rental (di `.env`)

```env
RENTAL_NAMA="Cendrawasih Tour N Travel"
RENTAL_ALAMAT="Jl. ... No. ..., Kota"
RENTAL_TELEPON="0812-xxxx-xxxx"
RENTAL_EMAIL="info@cendrawasihtour.co.id"
RENTAL_BIAYA_SOPIR=150000
```

> Laravel 12 membaca zona waktu dari `config/app.php` (`'timezone' => 'UTC'`). Ganti menjadi
> `'Asia/Jayapura'`, `'Asia/Makassar'`, atau `'Asia/Jakarta'` sesuai lokasi agar "hari ini" dan
> perhitungan denda tepat.

---

## 4. Aturan Perhitungan

**Lama sewa** = selisih hari antara tanggal sewa dan tanggal kembali rencana (minimal 1 hari).
Contoh: sewa 1 Des, kembali 4 Des → 3 hari.

**Total biaya** = lama sewa × (harga sewa per hari + biaya sopir per hari bila memakai sopir)

**Denda keterlambatan** (di `app/Services/DendaService.php`):

```
hari_terlambat      = max(0, tanggal_dikembalikan − tanggal_kembali_rencana)
denda_keterlambatan = hari_terlambat × denda_per_hari kendaraan
total_denda         = denda_keterlambatan + biaya_kerusakan
harus_dibayar       = (total_biaya − uang_muka) + total_denda
```

Harga & denda per hari **disimpan saat pemesanan dibuat**, jadi perubahan tarif kendaraan
tidak mengubah transaksi lama.

Contoh: Avanza denda Rp50.000/hari, harus kembali 4 Des, dikembalikan 6 Des → terlambat 2 hari →
denda Rp100.000.

Ingin aturan lain (misal denda per jam, atau persentase dari harga sewa)? Cukup ubah method
`hitung()` di `DendaService` — semua halaman, laporan, dan export otomatis ikut.

---

## 5. Export Excel

- **Laporan → Export Excel** menghasilkan file `.xlsx` berisi 2 sheet:
  - **Ringkasan**: jumlah transaksi, pendapatan sewa, denda keterlambatan, biaya kerusakan,
    total pendapatan, rekap per jenis kendaraan
  - **Transaksi**: rincian tiap pemesanan (tanggal, pelanggan, kendaraan, lama sewa, biaya,
    hari terlambat, denda, status) + baris TOTAL dengan rumus `SUM`, format Rupiah, filter, freeze header
- **Data Kendaraan → Export Excel** menghasilkan daftar seluruh armada.

Kode export ada di `app/Exports/`.

---

## 6. Struktur File

```
app/
├── Exports/
│   ├── KendaraanExport.php
│   ├── LaporanRentalExport.php
│   └── Sheets/{RingkasanSheet,TransaksiSheet}.php
├── Http/Controllers/
│   ├── Portal/{PortalController,PelangganAuthController}.php   (situs pelanggan)
│   ├── AuthController.php        DashboardController.php
│   ├── KendaraanController.php   PelangganController.php
│   ├── PemesananController.php   PengembalianController.php
│   └── LaporanController.php
├── Models/{Kendaraan,Pelanggan,Pemesanan,Pengembalian}.php   (Pelanggan = akun login guard "pelanggan")
├── Providers/AppServiceProvider.php   (helper rupiah(), tgl(), pagination Bootstrap)
├── Services/{DendaService,LaporanService}.php
└── Support/helpers.php
bootstrap/app.php                      (arah redirect login admin vs pelanggan)
config/auth.php                        (guard "web" untuk petugas, "pelanggan" untuk portal)
config/rental.php                      (identitas & pilihan master data)
database/migrations/2026_01_01_00000{1-5}_*.php
database/seeders/DatabaseSeeder.php    (admin, 11 kendaraan, 5 pelanggan (2 punya akun), 8 transaksi contoh)
resources/views/…                      (admin: layout, dashboard, kendaraan, pelanggan, pemesanan, pengembalian, laporan)
resources/views/portal/…               (pelanggan: beranda, masuk, daftar, pesanan saya, pesan, profil)
routes/web.php                         (/ = publik, /akun = pelanggan, /admin = petugas)
tests/Feature/{RentalFlowTest,PortalPelangganTest}.php
```

## 7. Pengujian

```bash
php artisan test
```

Secara bawaan Laravel menjalankan test di SQLite *in-memory* (lihat `phpunit.xml`), jadi data
MySQL Anda **tidak tersentuh**. Bila ekstensi `pdo_sqlite` tidak aktif, buat database terpisah
`cendrawasih_rental_test` lalu ubah bagian `<php>` di `phpunit.xml`:

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_DATABASE" value="cendrawasih_rental_test"/>
```

> Jangan arahkan test ke database utama — test memakai `RefreshDatabase` yang mengosongkan tabel.

Test mencakup perhitungan hari terlambat, alur pemesanan → pengembalian terlambat
(denda, sisa bayar, perubahan status kendaraan), akses semua halaman, unduhan Excel, serta portal
pelanggan (daftar, aktivasi akun lama, pesan online, konfirmasi/tolak admin, batal, dan larangan
melihat pesanan orang lain).
