@extends('layouts.app')
@section('title', 'Data Kendaraan')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <form class="d-flex flex-wrap gap-2 flex-grow-1" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width:260px" placeholder="Cari merk, model, plat…">
            <select name="jenis" class="form-select" style="max-width:150px">
                <option value="">Semua jenis</option>
                @foreach (config('rental.jenis_kendaraan') as $j)
                    <option value="{{ $j }}" @selected(request('jenis') === $j)>{{ $j }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select" style="max-width:150px">
                <option value="">Semua status</option>
                @foreach (\App\Models\Kendaraan::STATUS as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
        </form>
        <a href="{{ route('kendaraan.export') }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
        <a href="{{ route('kendaraan.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i> Tambah Kendaraan</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
            <tr>
                <th>Kode</th><th>Kendaraan</th><th>Jenis</th><th>Plat</th><th>Kapasitas</th>
                <th class="text-end">Sewa / Hari</th><th class="text-end">Denda / Hari</th><th>Status</th><th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($kendaraan as $k)
                <tr>
                    <td class="fw-semibold">{{ $k->kode_kendaraan }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if ($k->foto)
                                <img src="{{ asset('storage/' . $k->foto) }}" class="rounded" style="width:48px;height:36px;object-fit:cover" alt="">
                            @else
                                <div class="rounded bg-light d-grid text-muted" style="width:48px;height:36px;place-items:center"><i class="bi bi-car-front"></i></div>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $k->nama_lengkap }}</div>
                                <div class="small text-muted">{{ $k->tahun }} · {{ $k->warna }} · {{ $k->transmisi }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $k->jenis }}</td>
                    <td><span class="badge text-bg-light border">{{ $k->plat_nomor }}</span></td>
                    <td>{{ $k->kapasitas }} org</td>
                    <td class="text-end money">{{ rupiah($k->harga_sewa_per_hari) }}</td>
                    <td class="text-end money text-danger">{{ rupiah($k->denda_per_hari) }}</td>
                    <td><span class="badge bg-{{ $k->status_badge }}">{{ $k->status_label }}</span></td>
                    <td class="text-end text-nowrap">
                        @if ($k->status === 'tersedia')
                            <a href="{{ route('pemesanan.create', ['kendaraan_id' => $k->id]) }}" class="btn btn-sm btn-outline-primary" title="Sewakan"><i class="bi bi-calendar-plus"></i></a>
                        @endif
                        <a href="{{ route('kendaraan.show', $k) }}" class="btn btn-sm btn-light" title="Detail"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('kendaraan.edit', $k) }}" class="btn btn-sm btn-light" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('kendaraan.destroy', $k) }}" method="POST" class="d-inline" data-confirm="Hapus kendaraan {{ $k->nama_lengkap }}?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-5">Belum ada data kendaraan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($kendaraan->hasPages())
        <div class="card-footer bg-white">{{ $kendaraan->links() }}</div>
    @endif
</div>
@endsection
