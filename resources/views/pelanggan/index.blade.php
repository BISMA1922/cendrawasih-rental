@extends('layouts.app')
@section('title', 'Data Pelanggan')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <form class="d-flex gap-2 flex-grow-1" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width:300px" placeholder="Cari nama, NIK, telepon…">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-gold"><i class="bi bi-person-plus me-1"></i> Tambah Pelanggan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nama</th><th>NIK</th><th>Telepon</th><th>Alamat</th><th>No. SIM</th><th class="text-center">Transaksi</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($pelanggan as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->nama }} <span class="text-muted small">({{ $p->jenis_kelamin }})</span>
                        @if ($p->punya_akun) <span class="badge bg-primary-subtle text-primary-emphasis ms-1" title="{{ $p->email }}"><i class="bi bi-globe2"></i> Akun online</span> @endif
                    </td>
                    <td class="small">{{ $p->nik }}</td>
                    <td>{{ $p->telepon }}</td>
                    <td class="small text-muted">{{ \Illuminate\Support\Str::limit($p->alamat, 40) }}</td>
                    <td class="small">{{ $p->no_sim ?: '-' }}</td>
                    <td class="text-center"><span class="badge text-bg-light border">{{ $p->pemesanan_count }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pemesanan.create', ['pelanggan_id' => $p->id]) }}" class="btn btn-sm btn-outline-primary" title="Buat pemesanan"><i class="bi bi-calendar-plus"></i></a>
                        <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-sm btn-light" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('pelanggan.destroy', $p) }}" method="POST" class="d-inline" data-confirm="Hapus pelanggan {{ $p->nama }}?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">Belum ada data pelanggan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($pelanggan->hasPages())
        <div class="card-footer bg-white">{{ $pelanggan->links() }}</div>
    @endif
</div>
@endsection
