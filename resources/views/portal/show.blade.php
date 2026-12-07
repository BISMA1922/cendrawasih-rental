@extends('layouts.portal')
@section('title', 'Pesanan ' . $pemesanan->kode_pemesanan)

@section('content')
@php $k = $pemesanan->kendaraan; $kb = $pemesanan->pengembalian; @endphp

<div class="d-flex flex-wrap gap-2 mb-3 no-print">
    <a href="{{ route('portal.dashboard') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Pesanan Saya</a>
    <div class="ms-auto d-flex gap-2">
        @if ($pemesanan->status === 'menunggu')
            <form method="POST" action="{{ route('portal.pesanan.batal', $pemesanan) }}" data-confirm="Batalkan pesanan ini?">
                @csrf @method('PATCH')
                <button class="btn btn-outline-danger"><i class="bi bi-x-circle me-1"></i> Batalkan Pesanan</button>
            </form>
        @endif
        <button onclick="window.print()" class="btn btn-gold"><i class="bi bi-printer me-1"></i> Cetak</button>
    </div>
</div>

{{-- Status --}}
@php
    $info = match (true) {
        $pemesanan->terlambat => ['danger', 'bi-exclamation-triangle-fill', 'Sudah melewati tanggal kembali ' . $pemesanan->hari_terlambat_berjalan . ' hari. Denda berjalan ' . rupiah($pemesanan->hari_terlambat_berjalan * $pemesanan->denda_per_hari) . ' per hari ini. Segera kembalikan kendaraan.'],
        $pemesanan->status === 'menunggu' => ['info', 'bi-hourglass-split', 'Pesanan Anda sedang menunggu konfirmasi petugas. Kami akan menghubungi Anda di ' . auth('pelanggan')->user()->telepon . '.'],
        $pemesanan->status === 'berjalan' => ['primary', 'bi-key-fill', 'Pesanan dikonfirmasi. Harap kembalikan kendaraan paling lambat ' . tgl($pemesanan->tanggal_kembali_rencana, 'l, d F Y') . '.'],
        $pemesanan->status === 'selesai' => ['success', 'bi-check-circle-fill', 'Sewa selesai. Terima kasih telah menggunakan layanan kami!'],
        $pemesanan->status === 'ditolak' => ['dark', 'bi-x-octagon-fill', 'Maaf, pesanan tidak dapat kami proses.'],
        default => ['secondary', 'bi-slash-circle', 'Pesanan dibatalkan.'],
    };
@endphp
<div class="alert alert-{{ $info[0] }} d-flex gap-2 align-items-start" style="max-width: 860px">
    <i class="bi {{ $info[1] }} mt-1"></i>
    <div>
        <div>{{ $info[2] }}</div>
        @if ($pemesanan->catatan_admin)
            <div class="small mt-1"><b>Catatan petugas:</b> {{ $pemesanan->catatan_admin }}</div>
        @endif
    </div>
</div>

<div class="card" style="max-width: 860px">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h4 class="fw-bold text-teal mb-0">{{ config('rental.nama') }}</h4>
                <div class="small text-muted">{{ config('rental.alamat') }} · {{ config('rental.telepon') }}</div>
            </div>
            <div class="text-end">
                <div class="text-uppercase small text-muted fw-semibold" style="letter-spacing:.12em">Pesanan</div>
                <div class="fs-5 fw-bold">{{ $pemesanan->kode_pemesanan }}</div>
                <span class="badge bg-{{ $pemesanan->status_badge }}">{{ $pemesanan->terlambat ? 'Terlambat' : $pemesanan->status_label }}</span>
            </div>
        </div>

        <div class="d-flex gap-3 align-items-center mb-4">
            @if ($k->foto)
                <img src="{{ asset('storage/' . $k->foto) }}" class="rounded-3" style="width:110px;height:76px;object-fit:cover" alt="">
            @endif
            <div>
                <div class="fw-bold fs-5">{{ $k->nama_lengkap }}</div>
                <div class="small text-muted">{{ $k->jenis }} · {{ $k->kapasitas }} penumpang · {{ $k->transmisi }}
                    @if (in_array($pemesanan->status, ['berjalan', 'selesai'])) · {{ $k->plat_nomor }} @endif
                </div>
            </div>
        </div>

        <table class="table table-sm">
            <tbody>
                <tr><td class="text-muted">Tanggal ambil</td><td class="text-end fw-semibold">{{ tgl($pemesanan->tanggal_sewa, 'l, d F Y') }}</td></tr>
                <tr><td class="text-muted">Tanggal kembali</td><td class="text-end fw-semibold">{{ tgl($pemesanan->tanggal_kembali_rencana, 'l, d F Y') }}</td></tr>
                <tr><td class="text-muted">Sewa</td><td class="text-end money">{{ rupiah($pemesanan->harga_per_hari) }} × {{ $pemesanan->lama_sewa }} hari</td></tr>
                @if ($pemesanan->dengan_sopir)
                    <tr><td class="text-muted">Sopir</td><td class="text-end money">{{ rupiah($pemesanan->biaya_sopir_per_hari) }} × {{ $pemesanan->lama_sewa }} hari</td></tr>
                @endif
                <tr class="fw-bold"><td>Total biaya sewa</td><td class="text-end money">{{ rupiah($pemesanan->total_biaya) }}</td></tr>
                @if ($pemesanan->uang_muka > 0)
                    <tr><td class="text-muted">Uang muka dibayar</td><td class="text-end money">− {{ rupiah($pemesanan->uang_muka) }}</td></tr>
                    <tr><td>Sisa sewa</td><td class="text-end money fw-semibold">{{ rupiah($pemesanan->sisa_sewa) }}</td></tr>
                @endif
                @if ($kb)
                    <tr><td class="text-muted">Dikembalikan</td><td class="text-end">{{ tgl($kb->tanggal_dikembalikan, 'd F Y') }} ({{ $kb->hari_terlambat }} hari terlambat)</td></tr>
                    <tr><td class="text-muted">Denda keterlambatan</td><td class="text-end money text-danger">{{ rupiah($kb->denda_keterlambatan) }}</td></tr>
                    <tr><td class="text-muted">Biaya kerusakan</td><td class="text-end money text-danger">{{ rupiah($kb->biaya_kerusakan) }}</td></tr>
                    <tr class="fw-bold" style="background: var(--cw-gold-soft)"><td>Dibayar saat pengembalian</td><td class="text-end money">{{ rupiah($kb->sisa_pembayaran) }}</td></tr>
                @endif
            </tbody>
        </table>

        <p class="small text-muted mb-0">Denda keterlambatan {{ rupiah($pemesanan->denda_per_hari) }} per hari berlaku bila kendaraan
            dikembalikan setelah tanggal kembali.</p>

        @if ($pemesanan->catatan)
            <p class="small mt-2 mb-0"><b>Catatan Anda:</b> {{ $pemesanan->catatan }}</p>
        @endif
    </div>
</div>
@endsection
