@extends('layouts.portal')
@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold mb-1">Buat Akun Pelanggan</h3>
                <p class="text-muted mb-4">Data identitas dipakai untuk perjanjian sewa. Pernah menyewa di tempat kami?
                    Gunakan NIK dan nomor telepon yang sama agar riwayat sewa Anda tersambung.</p>

                <form method="POST" action="{{ route('portal.register.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label">Nama Lengkap (sesuai KTP)</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK (16 digit)</label>
                            <input type="text" name="nik" maxlength="16" inputmode="numeric" value="{{ old('nik') }}" class="form-control @error('nik') is-invalid @enderror" required>
                            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. SIM <span class="text-muted fw-normal">(wajib bila lepas kunci)</span></label>
                            <input type="text" name="no_sim" value="{{ old('no_sim') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon / WhatsApp</label>
                            <input type="text" name="telepon" value="{{ old('telepon') }}" class="form-control @error('telepon') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password <span class="text-muted fw-normal">(min. 8 karakter)</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ulangi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input @error('setuju') is-invalid @enderror" type="checkbox" name="setuju" value="1" id="setuju" @checked(old('setuju'))>
                                <label class="form-check-label small" for="setuju">
                                    Saya menyetujui syarat sewa, termasuk denda keterlambatan per hari sesuai tarif kendaraan
                                    dan biaya kerusakan bila terjadi.
                                </label>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 py-2 fw-bold mt-4">Daftar</button>
                </form>
                <p class="text-center small mt-4 mb-0">Sudah punya akun? <a href="{{ route('portal.login') }}" class="fw-semibold">Masuk</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
