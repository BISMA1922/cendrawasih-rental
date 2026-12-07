@csrf
<input type="hidden" name="kembali" value="{{ request('kembali') }}">
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $pelanggan->nama) }}" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">NIK (16 digit)</label>
        <input type="text" name="nik" maxlength="16" inputmode="numeric" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $pelanggan->nik) }}" required>
        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select">
            <option value="L" @selected(old('jenis_kelamin', $pelanggan->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $pelanggan->jenis_kelamin) === 'P')>Perempuan</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Telepon / WhatsApp</label>
        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $pelanggan->telepon) }}" required>
        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Email <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pelanggan->email) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">No. SIM <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="text" name="no_sim" class="form-control" value="{{ old('no_sim', $pelanggan->no_sim) }}">
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
    <a href="{{ request('kembali') === 'pemesanan' ? route('pemesanan.create') : route('pelanggan.index') }}" class="btn btn-light">Batal</a>
</div>
