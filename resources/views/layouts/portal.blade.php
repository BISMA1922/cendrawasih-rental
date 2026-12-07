<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sewa Kendaraan') · {{ config('rental.nama') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --cw-teal: #104d8f;
            --cw-teal-dark: #0a3463;
            --cw-gold: #1b8ad8;
            --cw-gold-soft: #e6f2fb;
            --cw-bg: #f1f6fb;
            --bs-body-font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            --bs-body-color: #1b2a3a;
            --bs-link-color: #104d8f;
            --bs-link-color-rgb: 16, 77, 143;
            --bs-primary: #104d8f;
            --bs-primary-rgb: 16, 77, 143;
        }
        body { background: var(--cw-bg); font-size: .95rem; display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; }
        .btn-primary { --bs-btn-bg: var(--cw-teal); --bs-btn-border-color: var(--cw-teal);
            --bs-btn-hover-bg: var(--cw-teal-dark); --bs-btn-hover-border-color: var(--cw-teal-dark);
            --bs-btn-active-bg: var(--cw-teal-dark); }
        .btn-outline-primary { --bs-btn-color: var(--cw-teal); --bs-btn-border-color: var(--cw-teal);
            --bs-btn-hover-bg: var(--cw-teal); --bs-btn-hover-border-color: var(--cw-teal); --bs-btn-active-bg: var(--cw-teal-dark); }
        .btn-gold { background: var(--cw-gold); color: #ffffff; border: 0; font-weight: 700; }
        .btn-gold:hover { background: #1673bd; color: #ffffff; }
        .text-teal { color: var(--cw-teal) !important; }

        .site-nav { background: var(--cw-teal); }
        .site-nav .navbar-brand { color: #fff; font-weight: 800; letter-spacing: -.01em; }
        .site-nav .navbar-brand small { display: block; font-size: .62rem; letter-spacing: .16em; color: var(--cw-gold); font-weight: 600; }
        .site-nav .nav-link { color: #cfe3f5; font-weight: 500; }
        .site-nav .nav-link:hover, .site-nav .nav-link.active { color: #fff; }
        .site-nav .nav-link.active { box-shadow: inset 0 -2px 0 #b6e8fc; }
        .brand-mark { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center;
            background: var(--cw-gold); color: var(--cw-teal-dark); font-size: 1.2rem; }

        .card { border: 1px solid #dde6ef; border-radius: 16px; box-shadow: 0 1px 2px rgba(16,40,80,.05); }
        .card-header { background: #fff; border-bottom: 1px solid #e6edf5; font-weight: 700; padding: .9rem 1.2rem;
            border-radius: 16px 16px 0 0 !important; }
        .form-label { font-weight: 600; font-size: .86rem; }
        .form-control, .form-select { border-radius: 10px; border-color: #d3deea; padding: .6rem .85rem; }
        .form-control:focus, .form-select:focus { border-color: var(--cw-teal); box-shadow: 0 0 0 .2rem rgba(16,77,143,.15); }
        .table thead th { font-size: .74rem; text-transform: uppercase; letter-spacing: .06em; color: #64748b;
            font-weight: 700; background: #f4f8fc; white-space: nowrap; }
        .table td { vertical-align: middle; }
        .money { font-variant-numeric: tabular-nums; white-space: nowrap; }
        .page-link { color: var(--cw-teal); }
        .active > .page-link { background: var(--cw-teal); border-color: var(--cw-teal); }

        .site-foot { background: var(--cw-teal-dark); color: #b9cfe6; font-size: .85rem; }
        .site-foot a { color: #b6e8fc; text-decoration: none; }

        @media print {
            .site-nav, .site-foot, .no-print, .alert { display: none !important; }
            body { background: #fff; }
            .card { border: 0; box-shadow: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg site-nav navbar-dark py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('beranda') }}">
            <span class="d-inline-block bg-white rounded-3 px-2 py-1">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('rental.nama') }}" style="display:block;height:42px;width:auto">
            </span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPortal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPortal">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Armada</a></li>
                @auth('pelanggan')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('portal.dashboard', 'portal.pesanan.*') ? 'active' : '' }}" href="{{ route('portal.dashboard') }}">Pesanan Saya</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('portal.profil') ? 'active' : '' }}" href="{{ route('portal.profil') }}">Profil</a></li>
                    <li class="nav-item"><a class="btn btn-gold btn-sm px-3 ms-lg-2 my-2 my-lg-0" href="{{ route('portal.pesan') }}"><i class="bi bi-calendar-plus me-1"></i> Pesan</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('portal.logout') }}">
                            @csrf
                            <button class="btn btn-link nav-link"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('portal.login') ? 'active' : '' }}" href="{{ route('portal.login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-gold btn-sm px-3 ms-lg-2 my-2 my-lg-0" href="{{ route('portal.register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @hasSection('hero')
        @yield('hero')
    @endif
    <div class="container py-4">
        @include('partials.alerts')
        @yield('content')
    </div>
</main>

<footer class="site-foot py-4 mt-4">
    <div class="container d-flex flex-wrap justify-content-between gap-3">
        <div>
            <div class="fw-bold text-white">{{ config('rental.nama') }}</div>
            <div>{{ config('rental.alamat') }}</div>
        </div>
        <div class="text-md-end">
            <div><i class="bi bi-telephone me-1"></i> {{ config('rental.telepon') }}</div>
            <div><i class="bi bi-envelope me-1"></i> {{ config('rental.email') }}</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('form[data-confirm]').forEach(f => {
        f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
    });
    const rupiah = n => 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
</script>
@stack('scripts')
</body>
</html>
