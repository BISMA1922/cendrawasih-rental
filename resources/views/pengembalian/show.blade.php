@extends('layouts.app')
@section('title', 'Bukti Pengembalian')

@section('content')
@php $p = $pengembalian->pemesanan; $kb = $pengembalian; @endphp

<div class="d-flex gap-2 mb-3 no-print">
    <a href="{{ route('pengembalian.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
    <a href="{{ route('pemesanan.show', $p) }}" class="btn btn-outline-primary ms-auto">Lihat Pemesanan</a>
    <button onclick="window.print()" class="btn btn-gold"><i class="bi bi-printer me-1"></i> Cetak</button>
</div>

<div class="card" style="max-width: 760px">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h4 class="fw-bold text-teal mb-0">{{ config('rental.nama') }}</h4>
                <div class="small text-muted">{{ config('rental.alamat') }} · {{ config('rental.telepon') }}</div>
            </div>
            <div class="text-end">
                <div class="text-uppercase small text-muted fw-semibold" style="letter-spacing:.12em">Bukti Pengembalian</div>
                <div class="fs-5 fw-bold">{{ $p->kode_pemesanan }}</div>
            </div>
        </div>

        <div class="row g-3 small mb-4">
            <div class="col-6"><span class="text-muted">Pelanggan</span><div class="fw-semibold">{{ $p->pelanggan->nama }}</div></div>
            <div class="col-6"><span class="text-muted">Kendaraan</span><div class="fw-semibold">{{ $p->kendaraan->nama_lengkap }} · {{ $p->kendaraan->plat_nomor }}</div></div>
            <div class="col-4"><span class="text-muted">Tanggal sewa</span><div class="fw-semibold">{{ tgl($p->tanggal_sewa) }}</div></div>
            <div class="col-4"><span class="text-muted">Harus kembali</span><div class="fw-semibold">{{ tgl($p->tanggal_kembali_rencana) }}</div></div>
            <div class="col-4"><span class="text-muted">Dikembalikan</span><div class="fw-semibold {{ $kb->hari_terlambat ? 'text-danger' : '' }}">{{ tgl($kb->tanggal_dikembalikan) }}</div></div>
            <div class="col-4"><span class="text-muted">Kondisi</span><div><span class="badge bg-{{ $kb->kondisi_badge }}">{{ $kb->kondisi_label }}</span></div></div>
            <div class="col-4"><span class="text-muted">Keterlambatan</span><div class="fw-semibold">{{ $kb->hari_terlambat }} hari</div></div>
            <div class="col-4"><span class="text-muted">Petugas</span><div class="fw-semibold">{{ $kb->user->name ?? '-' }}</div></div>
        </div>

        <table class="table table-sm">
            <tbody>
                <tr><td class="text-muted">Total biaya sewa</td><td class="text-end money">{{ rupiah($p->total_biaya) }}</td></tr>
                <tr><td class="text-muted">Uang muka (DP)</td><td class="text-end money">− {{ rupiah($p->uang_muka) }}</td></tr>
                <tr><td>Sisa sewa</td><td class="text-end money fw-semibold">{{ rupiah($p->sisa_sewa) }}</td></tr>
                <tr><td class="text-muted">Denda keterlambatan <span class="small">({{ $kb->hari_terlambat }} hari × {{ rupiah($p->denda_per_hari) }})</span></td>
                    <td class="text-end money text-danger">{{ rupiah($kb->denda_keterlambatan) }}</td></tr>
                <tr><td class="text-muted">Biaya kerusakan</td><td class="text-end money text-danger">{{ rupiah($kb->biaya_kerusakan) }}</td></tr>
                <tr><td>Total denda</td><td class="text-end money fw-semibold text-danger">{{ rupiah($kb->total_denda) }}</td></tr>
                <tr class="fw-bold fs-5" style="background: var(--cw-gold-soft)"><td>Total dibayar saat pengembalian</td><td class="text-end money">{{ rupiah($kb->sisa_pembayaran) }}</td></tr>
            </tbody>
        </table>

        @if ($kb->catatan)
            <p class="small mb-0"><b>Catatan:</b> {{ $kb->catatan }}</p>
        @endif

        <div class="row text-center small mt-5 pt-3">
            <div class="col-6">Penyewa<br><br><br><br>( {{ $p->pelanggan->nama }} )</div>
            <div class="col-6">Petugas<br><br><br><br>( {{ $kb->user->name ?? '..................' }} )</div>
        </div>
    </div>
</div>
@endsection
