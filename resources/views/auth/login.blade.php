<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · {{ config('rental.nama') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; min-height: 100vh; margin: 0;
            display: grid; grid-template-columns: 1.1fr 1fr; background: #f1f6fb; color: #1b2a3a; }
        .hero { background: radial-gradient(circle at 20% 15%, #1a68b5 0%, #104d8f 45%, #0a3463 100%);
            color: #fff; padding: 3.5rem; display: flex; flex-direction: column; justify-content: space-between;
            position: relative; overflow: hidden; }
        .hero::after { content: ""; position: absolute; width: 520px; height: 520px; border-radius: 50%;
            right: -180px; bottom: -200px; border: 70px solid rgba(27,138,216,.28); }
        .mark { width: 54px; height: 54px; border-radius: 14px; background: #1b8ad8; color: #0a3463;
            display: grid; place-items: center; font-size: 1.7rem; }
        .hero h1 { font-weight: 800; font-size: 2.6rem; letter-spacing: -.03em; line-height: 1.05; }
        .hero h1 span { color: #b6e8fc; }
        .hero p { color: #cfe3f5; max-width: 30rem; }
        .panel { display: grid; place-items: center; padding: 2rem; }
        .login-card { width: 100%; max-width: 380px; }
        .form-control { border-radius: 10px; padding: .7rem .9rem; border-color: #d3deea; }
        .form-control:focus { border-color: #104d8f; box-shadow: 0 0 0 .2rem rgba(16,77,143,.15); }
        .btn-teal { background: #104d8f; color: #fff; border-radius: 10px; padding: .7rem; font-weight: 700; }
        .btn-teal:hover { background: #0a3463; color: #fff; }
        @media (max-width: 860px) { body { grid-template-columns: 1fr; } .hero { padding: 2rem; min-height: 220px; } .hero h1 { font-size: 1.9rem; } }
    </style>
</head>
<body>
<section class="hero">
    <div class="position-relative" style="z-index:1">
        <div class="d-inline-block bg-white rounded-4 p-3 shadow-sm">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('rental.nama') }}" style="display:block;height:96px;width:auto">
        </div>
    </div>
    <div class="position-relative" style="z-index:1">
        <h1>Kelola armada,<br>pesanan & denda<br><span>dalam satu tempat.</span></h1>
        <p class="mt-3">{{ config('rental.tagline') }} — sistem administrasi rental untuk staf {{ config('rental.nama') }}.</p>
    </div>
    <small class="text-white-50 position-relative" style="z-index:1">{{ config('rental.alamat') }} · {{ config('rental.telepon') }}</small>
</section>

<section class="panel">
    <div class="login-card">
        <h2 class="fw-bold mb-1">Selamat datang</h2>
        <p class="text-muted mb-4">Masuk untuk melanjutkan ke dashboard.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-teal w-100">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
    </div>
</section>
</body>
</html>
