@extends('layouts.portal')
@section('title', 'Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <h3 class="fw-bold mb-3">Profil Saya</h3>
        <form method="POST" action="{{ route('portal.profil.update') }}">
            @csrf @method('PUT')
            <div class="card mb-3">
                <div class="card-header">Data Diri</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" value="{{ $pelanggan->nik }}" disabled>
                            <div class="form-text">Untuk mengubah NIK, hubungi petugas.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon / WhatsApp</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $pelanggan->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. SIM</label>
                            <input type="text" name="no_sim" value="{{ old('no_sim', $pelanggan->no_sim) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Ganti Password <span class="fw-normal text-muted small">(kosongkan bila tidak diganti)</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Password lama</label>
                            <input type="password" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror">
                            @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Password baru</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ulangi password baru</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
