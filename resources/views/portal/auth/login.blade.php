@extends('layouts.portal')
@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center py-lg-4">
    <div class="col-md-7 col-lg-5">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold mb-1">Masuk</h3>
                <p class="text-muted mb-4">Masuk untuk memesan kendaraan dan melihat pesanan Anda.</p>

                <form method="POST" action="{{ route('portal.login.attempt') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100 py-2 fw-bold">Masuk</button>
                </form>

                <p class="text-center small mt-4 mb-0">Belum punya akun? <a href="{{ route('portal.register') }}" class="fw-semibold">Daftar sekarang</a></p>
            </div>
        </div>
        <p class="text-center small text-muted mt-3">Petugas rental? <a href="{{ route('login') }}">Masuk ke panel admin</a></p>
    </div>
</div>
@endsection
