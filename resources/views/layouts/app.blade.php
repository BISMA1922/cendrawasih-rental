<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('rental.nama') }}</title>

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
            --cw-ink: #1b2a3a;
            --bs-primary: #104d8f;
            --bs-primary-rgb: 16, 77, 143;
            --bs-body-font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            --bs-body-color: #1b2a3a;
            --bs-link-color: #104d8f;
            --bs-link-color-rgb: 16, 77, 143;
        }
        body { background: var(--cw-bg); font-size: .925rem; }
        .btn-primary { --bs-btn-bg: var(--cw-teal); --bs-btn-border-color: var(--cw-teal);
            --bs-btn-hover-bg: var(--cw-teal-dark); --bs-btn-hover-border-color: var(--cw-teal-dark);
            --bs-btn-active-bg: var(--cw-teal-dark); }
        .btn-gold { background: var(--cw-gold); color: #ffffff; border: 0; font-weight: 600; }
        .btn-gold:hover { background: #1673bd; color: #ffffff; }
        .text-teal { color: var(--cw-teal) !important; }

        /* ---------- Sidebar ---------- */
        .sidebar {
            position: fixed; inset: 0 auto 0 0; width: 250px; z-index: 1040;
            background: linear-gradient(180deg, var(--cw-teal) 0%, var(--cw-teal-dark) 100%);
            color: #d6e6f5; display: flex; flex-direction: column; transition: transform .25s ease;
        }
        .brand { padding: 1.1rem 1rem; border-bottom: 1px solid rgba(255,255,255,.1); }
        .brand-logo-wrap { display: block; background: #fff; border-radius: 14px; padding: .55rem .7rem; }
        .brand-logo { display: block; width: 100%; height: auto; }
        .brand-mark {
            width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center;
            background: var(--cw-gold); color: var(--cw-teal-dark); font-size: 1.35rem; flex-shrink: 0;
        }
        .brand-name { font-weight: 800; color: #fff; line-height: 1.1; font-size: 1.02rem; letter-spacing: -.01em; }
        .brand-sub { font-size: .7rem; color: var(--cw-gold); letter-spacing: .14em; text-transform: uppercase; font-weight: 600; }
        .nav-section { font-size: .68rem; letter-spacing: .14em; text-transform: uppercase; color: rgba(255,255,255,.45);
            padding: 1.1rem 1.4rem .4rem; font-weight: 600; }
        .sidebar .nav-link {
            color: #cfe3f5; padding: .62rem 1rem; margin: .1rem .75rem; border-radius: 10px;
            display: flex; align-items: center; gap: .75rem; font-weight: 500;
        }
        .sidebar .nav-link i { font-size: 1.05rem; opacity: .85; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .sidebar .nav-link.active { background: var(--cw-gold); color: #fff; font-weight: 700; }
        .sidebar .nav-link.active i { opacity: 1; }
        .sidebar-foot { margin-top: auto; padding: 1rem 1.25rem; font-size: .75rem; color: rgba(255,255,255,.5);
            border-top: 1px solid rgba(255,255,255,.08); }

        /* ---------- Content ---------- */
        .content { margin-left: 250px; min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #dde6ef; padding: .85rem 1.75rem;
            display: flex; align-items: center; gap: 1rem; position: sticky; top: 0; z-index: 1030; }
        .topbar h1 { font-size: 1.15rem; font-weight: 700; margin: 0; }
        .page { padding: 1.75rem; }

        .card { border: 1px solid #dde6ef; border-radius: 14px; box-shadow: 0 1px 2px rgba(16,40,80,.05); }
        .card-header { background: #fff; border-bottom: 1px solid #e6edf5; font-weight: 700; padding: .9rem 1.2rem;
            border-radius: 14px 14px 0 0 !important; }
        .table { --bs-table-bg: transparent; }
        .table thead th { font-size: .74rem; text-transform: uppercase; letter-spacing: .06em; color: #64748b;
            font-weight: 700; background: #f4f8fc; border-bottom-width: 1px; white-space: nowrap; }
        .table td { vertical-align: middle; }
        .form-label { font-weight: 600; font-size: .85rem; }
        .form-control, .form-select { border-radius: 10px; border-color: #d3deea; }
        .form-control:focus, .form-select:focus { border-color: var(--cw-teal); box-shadow: 0 0 0 .2rem rgba(16,77,143,.15); }
        .badge { font-weight: 600; letter-spacing: .01em; }
        .stat-card { padding: 1.15rem 1.25rem; }
        .stat-icon { width: 46px; height: 46px; border-radius: 12px; display: grid; place-items: center; font-size: 1.3rem; }
        .stat-value { font-size: 1.55rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.1; }
        .stat-label { color: #64748b; font-size: .8rem; font-weight: 500; }
        .money { font-variant-numeric: tabular-nums; white-space: nowrap; }
        .page-link { color: var(--cw-teal); }
        .active > .page-link { background: var(--cw-teal); border-color: var(--cw-teal); }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: none; box-shadow: 0 0 40px rgba(0,0,0,.3); }
            .content { margin-left: 0; }
            .page { padding: 1rem; }
            .topbar { padding: .75rem 1rem; }
        }

        @media print {
            .sidebar, .topbar, .no-print, .alert { display: none !important; }
            .content { margin: 0; }
            .page { padding: 0; }
            body { background: #fff; }
            .card { border: 0; box-shadow: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <a href="{{ route('dashboard') }}" class="brand-logo-wrap">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('rental.nama') }}" class="brand-logo">
        </a>
    </div>

    <nav class="nav flex-column pb-3">
        <div class="nav-section">Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard</a>

        <div class="nav-section">Master Data</div>
        <a href="{{ route('kendaraan.index') }}" class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}">
            <i class="bi bi-car-front"></i> Data Kendaraan</a>
        <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Data Pelanggan</a>

        <div class="nav-section">Transaksi</div>
        @php $jumlahMenunggu = \App\Models\Pemesanan::menunggu()->count(); @endphp
        <a href="{{ route('pemesanan.index') }}" class="nav-link {{ request()->routeIs('pemesanan.*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-check"></i> Pemesanan
            @if ($jumlahMenunggu > 0)
                <span class="badge rounded-pill bg-danger ms-auto" title="Pesanan online menunggu konfirmasi">{{ $jumlahMenunggu }}</span>
            @endif
        </a>
        <a href="{{ route('pengembalian.index') }}" class="nav-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-return-left"></i> Pengembalian & Denda</a>

        <div class="nav-section">Laporan</div>
        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-spreadsheet"></i> Laporan</a>
    </nav>

    <div class="sidebar-foot">
        &copy; {{ date('Y') }} {{ config('rental.nama') }}
    </div>
</aside>

<main class="content">
    <header class="topbar">
        <button class="btn btn-light d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
        <h1>@yield('title', 'Dashboard')</h1>
        <a href="{{ route('beranda') }}" target="_blank" class="btn btn-sm btn-light ms-3 d-none d-md-inline-flex align-items-center gap-1">
            <i class="bi bi-globe2"></i> Lihat Situs Pelanggan</a>

        <div class="ms-auto dropdown">
            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle text-teal fs-5"></i>
                <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <div class="page">
        @include('partials.alerts')
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Konfirmasi untuk form berbahaya: <form data-confirm="Yakin?">
    document.querySelectorAll('form[data-confirm]').forEach(f => {
        f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
    });
    const rupiah = n => 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
</script>
@stack('scripts')
</body>
</html>
