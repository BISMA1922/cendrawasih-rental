@extends('layouts.app')
@section('title', 'Pemesanan')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <form class="d-flex flex-wrap gap-2 flex-grow-1" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width:280px" placeholder="Cari kode, pelanggan, plat…">
            <select name="status" class="form-select" style="max-width:170px" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach (\App\Models\Pemesanan::STATUS as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
                <option value="terlambat" @selected(request('status') === 'terlambat')>⚠ Terlambat</option>
            </select>
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('pemesanan.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i> Pemesanan Baru</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th class="text-center">Hari</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($pemesanan as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->kode_pemesanan }}
                        @if ($p->sumber === 'online') <i class="bi bi-globe2 text-primary" title="Dipesan online oleh pelanggan"></i> @endif
                    </td>
                    <td>{{ $p->pelanggan->nama }}</td>
                    <td>{{ $p->kendaraan->nama_lengkap }}<div class="small text-muted">{{ $p->kendaraan->plat_nomor }}</div></td>
                    <td class="small">{{ tgl($p->tanggal_sewa) }}</td>
                    <td class="small {{ $p->terlambat ? 'text-danger fw-semibold' : '' }}">{{ tgl($p->tanggal_kembali_rencana) }}</td>
                    <td class="text-center">{{ $p->lama_sewa }}</td>
                    <td class="text-end money">{{ rupiah($p->total_biaya) }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status_badge }}">{{ $p->terlambat ? 'Terlambat ' . $p->hari_terlambat_berjalan . ' hr' : $p->status_label }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                        @if ($p->status === 'berjalan')
                            <a href="{{ route('pengembalian.create', ['pemesanan_id' => $p->id]) }}" class="btn btn-sm btn-outline-primary" title="Proses pengembalian"><i class="bi bi-arrow-return-left"></i></a>
                        @elseif ($p->status === 'menunggu')
                            <a href="{{ route('pemesanan.show', $p) }}" class="btn btn-sm btn-primary">Tinjau</a>
                        @endif
                        <a href="{{ route('pemesanan.show', $p) }}" class="btn btn-sm btn-light" title="Detail"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-5">Belum ada pemesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($pemesanan->hasPages())
        <div class="card-footer bg-white">{{ $pemesanan->links() }}</div>
    @endif
</div>
@endsection
