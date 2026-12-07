@extends('layouts.app')
@section('title', 'Pengembalian & Denda')

@section('content')
@if ($belumKembali > 0)
    <div class="alert alert-info d-flex align-items-center gap-2">
        <i class="bi bi-info-circle-fill"></i>
        Ada <b>{{ $belumKembali }}</b> kendaraan yang belum dikembalikan.
        <a href="{{ route('pengembalian.create') }}" class="ms-auto btn btn-sm btn-primary">Proses pengembalian</a>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <form class="d-flex flex-wrap gap-2 flex-grow-1" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width:280px" placeholder="Cari kode atau pelanggan…">
            <select name="filter" class="form-select" style="max-width:190px" onchange="this.form.submit()">
                <option value="">Semua pengembalian</option>
                <option value="terlambat" @selected(request('filter') === 'terlambat')>Hanya yang terlambat</option>
            </select>
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('pengembalian.create') }}" class="btn btn-gold"><i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Rencana</th><th>Dikembalikan</th><th class="text-center">Telat</th><th>Kondisi</th><th class="text-end">Total Denda</th><th></th></tr></thead>
            <tbody>
            @forelse ($pengembalian as $kb)
                @php $p = $kb->pemesanan; @endphp
                <tr>
                    <td class="fw-semibold">{{ $p->kode_pemesanan }}</td>
                    <td>{{ $p->pelanggan->nama }}</td>
                    <td>{{ $p->kendaraan->nama_lengkap }}<div class="small text-muted">{{ $p->kendaraan->plat_nomor }}</div></td>
                    <td class="small">{{ tgl($p->tanggal_kembali_rencana) }}</td>
                    <td class="small">{{ tgl($kb->tanggal_dikembalikan) }}</td>
                    <td class="text-center">
                        @if ($kb->hari_terlambat > 0)
                            <span class="badge bg-danger">{{ $kb->hari_terlambat }} hari</span>
                        @else
                            <span class="badge bg-success-subtle text-success-emphasis">Tepat waktu</span>
                        @endif
                    </td>
                    <td><span class="badge bg-{{ $kb->kondisi_badge }}">{{ $kb->kondisi_label }}</span></td>
                    <td class="text-end money {{ $kb->total_denda > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">{{ rupiah($kb->total_denda) }}</td>
                    <td class="text-end"><a href="{{ route('pengembalian.show', $kb) }}" class="btn btn-sm btn-light"><i class="bi bi-receipt"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-5">Belum ada pengembalian.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($pengembalian->hasPages())
        <div class="card-footer bg-white">{{ $pengembalian->links() }}</div>
    @endif
</div>
@endsection
