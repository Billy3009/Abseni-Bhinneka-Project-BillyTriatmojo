<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Absensi Bhinneka</title>
    <style>
        :root{--navy:#102a56;--blue:#2563eb;--cyan:#06b6d4;--ink:#17233c;--muted:#718096;--line:#e7edf5;--bg:#f4f7fb}
        *{box-sizing:border-box}
        body{margin:0;background:var(--bg);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);padding-bottom:100px}
        a{color:inherit}
        .top{position:sticky;top:0;z-index:5;background:linear-gradient(100deg,#102a56,#123e73);color:#fff;padding:13px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px}
        .brand{display:flex;align-items:center;gap:10px}
        .brand-logo{width:36px;height:36px;border-radius:12px;background:linear-gradient(135deg,#22d3ee,#3b82f6);display:grid;place-items:center;font-weight:900}
        .brand strong{display:block;font-size:14px;letter-spacing:.3px}
        .brand small{color:#b9d4f5;font-size:10px}
        .logout{border:1px solid #ffffff30;background:#ffffff14;color:#fff;border-radius:10px;padding:8px 12px;font:inherit;font-size:12px;font-weight:700;cursor:pointer}
        .wrap{max-width:720px;margin:0 auto;padding:18px}
        h2.judul{font-size:16px;margin:22px 0 10px}
        .hero{background:linear-gradient(115deg,#1d4ed8,#087fbd 58%,#06b6d4);color:#fff;border-radius:20px;padding:22px;box-shadow:0 12px 26px #1d4ed824}
        .hero h1{font-size:21px;margin:0 0 6px}
        .hero p{margin:0;font-size:13px;color:#e2f6ff;line-height:1.6}
        .card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px;margin-bottom:10px}
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-top:14px}
        .stat{background:#fff;border:1px solid var(--line);border-radius:14px;padding:12px 6px;text-align:center}
        .stat strong{display:block;font-size:20px}
        .stat small{font-size:10px;color:var(--muted);font-weight:700;letter-spacing:.4px}
        .item{display:flex;align-items:center;justify-content:space-between;gap:12px}
        .item strong{display:block;font-size:14px}
        .item p{margin:3px 0 0;font-size:12px;color:var(--muted);line-height:1.5}
        .badge{display:inline-block;font-size:10px;font-weight:800;padding:5px 9px;border-radius:999px;white-space:nowrap}
        .b-green{background:#dcfce7;color:#15803d}
        .b-blue{background:#dbeafe;color:#1d4ed8}
        .b-yellow{background:#fef3c7;color:#b45309}
        .b-red{background:#ffe4e6;color:#be123c}
        .b-gray{background:#eef2f7;color:#64748b}
        .btn{display:inline-block;border:0;border-radius:11px;padding:11px 15px;font:inherit;font-size:13px;font-weight:750;text-decoration:none;cursor:pointer;text-align:center}
        .btn-primary{background:linear-gradient(100deg,#2563eb,#0891b2);color:#fff}
        .btn-light{background:#eef4fb;color:#334968}
        .live-card{border-left:4px solid #06b6d4}
        .empty{background:#fff;border:1px dashed #cbd5e1;border-radius:16px;text-align:center;padding:24px 16px;color:var(--muted);font-size:13px}
        .empty strong{display:block;color:#31415d;margin-bottom:4px}
        .alert{background:#fffbeb;border:1px solid #fde68a;color:#92400e;border-radius:14px;padding:13px 15px;font-size:13px;line-height:1.6;margin-top:14px}
        .pager{display:flex;justify-content:space-between;align-items:center;margin-top:14px;font-size:12px;color:var(--muted)}
        .bottom{position:fixed;left:0;right:0;bottom:0;z-index:6;background:#fff;border-top:1px solid var(--line);display:flex;justify-content:space-around;align-items:flex-end;padding:8px 10px calc(8px + env(safe-area-inset-bottom,0px))}
        .nav{flex:1;text-align:center;text-decoration:none;font-size:11px;font-weight:700;color:#8a98ad;padding:6px 0}
        .nav span{display:block;font-size:20px;margin-bottom:2px}
        .nav.active{color:var(--blue)}
        .nav-scan{flex:0 0 auto;margin:-26px 10px 0;width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#06b6d4);color:#fff;display:grid;place-items:center;text-decoration:none;font-size:26px;box-shadow:0 8px 18px #2563eb55;border:4px solid #fff}
    </style>
</head>
<body>
<header class="top">
    <div class="brand">
        <div class="brand-logo">B</div>
        <div><strong>BHINNEKA</strong><small>Absensi Siswa</small></div>
    </div>
    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin logout?')">
        @csrf
        <button class="logout" type="submit">Logout</button>
    </form>
</header>

<main class="wrap">
    @yield('content')
</main>

<nav class="bottom">
    <a class="nav {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}" href="{{ route('siswa.dashboard') }}"><span>▦</span>Beranda</a>
    <a class="nav-scan" href="{{ route('siswa.scan') }}" aria-label="Scan QR absensi">▣</a>
    <a class="nav {{ request()->routeIs('siswa.riwayat') ? 'active' : '' }}" href="{{ route('siswa.riwayat') }}"><span>☰</span>Riwayat</a>
</nav>

@stack('scripts')
</body>
</html>