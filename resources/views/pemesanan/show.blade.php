@extends('layouts.app')
@section('title', 'Detail Pemesanan')

@section('content')
@php $k = $pemesanan->kendaraan; $pl = $pemesanan->pelanggan; $kb = $pemesanan->pengembalian; @endphp

<div class="d-flex flex-wrap gap-2 mb-3 no-print">
    <a href="{{ route('pemesanan.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
    <div class="ms-auto d-flex gap-2">
        @if (in_array($pemesanan->status, ['berjalan', 'menunggu']))
            <form method="POST" action="{{ route('pemesanan.batal', $pemesanan) }}" data-confirm="Batalkan pemesanan {{ $pemesanan->kode_pemesanan }}? Kendaraan akan kembali tersedia.">
                @csrf @method('PATCH')
                <button class="btn btn-outline-danger"><i class="bi bi-x-circle me-1"></i> Batalkan</button>
            </form>
        @endif
        @if ($pemesanan->status === 'berjalan')
            <a href="{{ route('pengembalian.create', ['pemesanan_id' => $pemesanan->id]) }}" class="btn btn-primary"><i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian</a>
        @endif
        @if ($kb)
            <a href="{{ route('pengembalian.show', $kb) }}" class="btn btn-outline-primary"><i class="bi bi-receipt me-1"></i> Bukti Pengembalian</a>
        @endif
        <button onclick="window.print()" class="btn btn-gold"><i class="bi bi-printer me-1"></i> Cetak Nota</button>
    </div>
</div>

@if ($pemesanan->status === 'menunggu')
<div class="card mb-3 no-print" style="max-width: 860px; border-color:#9ec5fe">
    <div class="card-header" style="background:#eef5ff"><i class="bi bi-globe2 text-primary me-1"></i> Pesanan online — menunggu konfirmasi</div>
    <div class="card-body">
        <p class="small mb-3">Dipesan oleh pelanggan {{ $pemesanan->created_at->diffForHumans() }}. Hubungi
            <b>{{ $pl->nama }}</b> di <b>{{ $pl->telepon }}</b> bila perlu. Status kendaraan saat ini:
            <span class="badge bg-{{ $k->status_badge }}">{{ $k->status_label }}</span></p>
        <div class="row g-3">
            <div class="col-md-6">
                <form method="POST" action="{{ route('pemesanan.konfirmasi', $pemesanan) }}" class="border rounded-3 p-3 h-100">
                    @csrf @method('PATCH')
                    <div class="fw-semibold mb-2 text-success"><i class="bi bi-check-circle me-1"></i> Konfirmasi</div>
                    <label class="form-label small">Uang muka diterima (Rp)</label>
                    <input type="number" name="uang_muka" min="0" step="1000" value="0" class="form-control form-control-sm mb-2">
                    <label class="form-label small">Catatan untuk pelanggan (opsional)</label>
                    <input type="text" name="catatan_admin" class="form-control form-control-sm mb-3" placeholder="mis. Ambil di kantor jam 08.00">
                    <button class="btn btn-success btn-sm w-100" @disabled($k->status !== 'tersedia')>Konfirmasi & tandai disewa</button>
                </form>
            </div>
            <div class="col-md-6">
                <form method="POST" action="{{ route('pemesanan.tolak', $pemesanan) }}" class="border rounded-3 p-3 h-100" data-confirm="Tolak pesanan ini?">
                    @csrf @method('PATCH')
                    <div class="fw-semibold mb-2 text-danger"><i class="bi bi-x-circle me-1"></i> Tolak</div>
                    <label class="form-label small">Alasan (terlihat oleh pelanggan)</label>
                    <textarea name="catatan_admin" rows="3" class="form-control form-control-sm mb-3" required placeholder="mis. Kendaraan sedang dalam perawatan pada tanggal tersebut"></textarea>
                    <button class="btn btn-outline-danger btn-sm w-100">Tolak pesanan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card" style="max-width: 860px">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h4 class="fw-bold text-teal mb-0">{{ config('rental.nama') }}</h4>
                <div class="small text-muted">{{ config('rental.alamat') }}<br>{{ config('rental.telepon') }} · {{ config('rental.email') }}</div>
            </div>
            <div class="text-end">
                <div class="text-uppercase small text-muted fw-semibold" style="letter-spacing:.12em">Nota Pemesanan</div>
                <div class="fs-5 fw-bold">{{ $pemesanan->kode_pemesanan }}</div>
                <span class="badge bg-{{ $pemesanan->status_badge }}">{{ $pemesanan->terlambat ? 'Terlambat ' . $pemesanan->hari_terlambat_berjalan . ' hari' : $pemesanan->status_label }}</span>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="small text-muted text-uppercase fw-semibold mb-1">Pelanggan</div>
                <div class="fw-bold">{{ $pl->nama }}</div>
                <div class="small">NIK {{ $pl->nik }}<br>{{ $pl->telepon }}<br>{{ $pl->alamat }}</div>
            </div>
            <div class="col-md-6">
                <div class="small text-muted text-uppercase fw-semibold mb-1">Kendaraan</div>
                <div class="fw-bold">{{ $k->nama_lengkap }}</div>
                <div class="small">{{ $k->plat_nomor }} · {{ $k->jenis }} · {{ $k->warna }}<br>{{ $k->kapasitas }} penumpang · {{ $k->transmisi }}</div>
            </div>
        </div>

        <table class="table table-sm">
            <tbody>
                <tr><td class="text-muted">Tanggal sewa</td><td class="text-end fw-semibold">{{ tgl($pemesanan->tanggal_sewa, 'l, d F Y') }}</td></tr>
                <tr><td class="text-muted">Tanggal kembali (rencana)</td><td class="text-end fw-semibold">{{ tgl($pemesanan->tanggal_kembali_rencana, 'l, d F Y') }}</td></tr>
                <tr><td class="text-muted">Lama sewa</td><td class="text-end">{{ $pemesanan->lama_sewa }} hari</td></tr>
                <tr><td class="text-muted">Harga sewa</td><td class="text-end money">{{ rupiah($pemesanan->harga_per_hari) }} × {{ $pemesanan->lama_sewa }} hari</td></tr>
                @if ($pemesanan->dengan_sopir)
                    <tr><td class="text-muted">Biaya sopir</td><td class="text-end money">{{ rupiah($pemesanan->biaya_sopir_per_hari) }} × {{ $pemesanan->lama_sewa }} hari</td></tr>
                @endif
                <tr class="fw-bold"><td>Total biaya sewa</td><td class="text-end money">{{ rupiah($pemesanan->total_biaya) }}</td></tr>
                <tr><td class="text-muted">Uang muka (DP)</td><td class="text-end money">− {{ rupiah($pemesanan->uang_muka) }}</td></tr>
                <tr class="fw-bold" style="background: var(--cw-gold-soft)"><td>Sisa pembayaran sewa</td><td class="text-end money">{{ rupiah($pemesanan->sisa_sewa) }}</td></tr>
            </tbody>
        </table>

        @if ($kb)
            <div class="border rounded-3 p-3 mt-3">
                <div class="fw-semibold mb-2"><i class="bi bi-arrow-return-left me-1"></i> Pengembalian {{ tgl($kb->tanggal_dikembalikan, 'd F Y') }}</div>
                <div class="row small">
                    <div class="col-6 col-md-3">Terlambat<br><b>{{ $kb->hari_terlambat }} hari</b></div>
                    <div class="col-6 col-md-3">Denda telat<br><b class="text-danger">{{ rupiah($kb->denda_keterlambatan) }}</b></div>
                    <div class="col-6 col-md-3">Kerusakan<br><b class="text-danger">{{ rupiah($kb->biaya_kerusakan) }}</b></div>
                    <div class="col-6 col-md-3">Dibayar saat kembali<br><b>{{ rupiah($kb->sisa_pembayaran) }}</b></div>
                </div>
            </div>
        @elseif ($pemesanan->terlambat)
            <div class="alert alert-danger mt-3 mb-0">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Terlambat <b>{{ $pemesanan->hari_terlambat_berjalan }} hari</b>. Estimasi denda per hari ini:
                <b>{{ rupiah($pemesanan->hari_terlambat_berjalan * $pemesanan->denda_per_hari) }}</b>
                ({{ rupiah($pemesanan->denda_per_hari) }}/hari).
            </div>
        @else
            <p class="small text-muted mt-3 mb-0">
                Denda keterlambatan {{ rupiah($pemesanan->denda_per_hari) }} per hari berlaku bila kendaraan dikembalikan setelah
                {{ tgl($pemesanan->tanggal_kembali_rencana, 'd F Y') }}.
            </p>
        @endif

        @if ($pemesanan->catatan)
            <p class="small mt-3 mb-0"><b>Catatan pelanggan:</b> {{ $pemesanan->catatan }}</p>
        @endif
        @if ($pemesanan->catatan_admin)
            <p class="small mt-1 mb-0"><b>Catatan petugas:</b> {{ $pemesanan->catatan_admin }}</p>
        @endif
        <p class="small text-muted mt-1 mb-0">Sumber: {{ $pemesanan->sumber === 'online' ? 'Pesanan online pelanggan' : 'Input petugas' }}</p>

        <div class="row text-center small mt-5 pt-3">
            <div class="col-6">Penyewa<br><br><br><br>( {{ $pl->nama }} )</div>
            <div class="col-6">Petugas<br><br><br><br>( {{ $pemesanan->user->name ?? '..................' }} )</div>
        </div>
    </div>
</div>
@endsection
