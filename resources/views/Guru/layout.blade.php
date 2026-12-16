<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Absensi Bhinneka</title>
    <style>
        :root{--navy:#102a56;--blue:#2563eb;--cyan:#06b6d4;--ink:#17233c;--muted:#718096;--line:#e7edf5;--bg:#f4f7fb;--white:#fff}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink)}
        a{color:var(--blue)}
        .layout{min-height:100vh;display:flex}.sidebar{width:250px;background:linear-gradient(180deg,#102a56,#123e73);color:#fff;padding:28px 18px;display:flex;flex-direction:column;flex-shrink:0}
        .brand{display:flex;align-items:center;gap:12px;padding:0 10px 32px}.brand-logo{width:43px;height:43px;border-radius:14px;background:linear-gradient(135deg,#22d3ee,#3b82f6);display:grid;place-items:center;font-size:20px;font-weight:900;color:white;box-shadow:0 8px 20px #0002}.brand strong{display:block;font-size:16px;letter-spacing:.2px}.brand small{color:#b9d4f5;font-size:11px}
        .nav-label{font-size:10px;font-weight:800;letter-spacing:1.6px;color:#91b3dc;padding:0 12px;margin:5px 0 12px}.nav-link{display:flex;align-items:center;gap:12px;color:#d7e6fa;text-decoration:none;padding:12px 14px;border-radius:12px;font-size:13px;margin-bottom:5px;transition:.2s}.nav-link.active,.nav-link:hover{background:#ffffff1c;color:#fff;transform:translateX(2px)}.nav-icon{width:20px;text-align:center;font-size:17px}.sidebar-bottom{margin-top:auto;border-top:1px solid #ffffff20;padding:20px 10px 0;color:#c6d9f1;font-size:12px;line-height:1.7}
        .logout-form{margin-top:15px}.btn-logout{display:flex;width:100%;align-items:center;justify-content:center;gap:8px;background:#ffffff12;color:#fff;border:1px solid #ffffff30;border-radius:12px;padding:11px 14px;font:inherit;font-size:12px;font-weight:800;cursor:pointer;transition:.2s}.btn-logout:hover{background:#be123c;border-color:#be123c;transform:translateY(-1px)}
        .main{flex:1;min-width:0;padding:28px 34px 40px}.topbar{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:25px}.eyebrow{font-size:11px;color:var(--muted);font-weight:800;letter-spacing:1.5px;text-transform:uppercase}.topbar h1{font-size:25px;margin:5px 0 0;color:#14294b}.topbar-right{display:flex;align-items:center;gap:10px}.user-chip{display:flex;align-items:center;gap:11px;background:#fff;border:1px solid var(--line);padding:9px 14px;border-radius:15px}.avatar{width:39px;height:39px;border-radius:13px;background:linear-gradient(135deg,#cffafe,#bfdbfe);color:#1d4ed8;display:grid;place-items:center;font-weight:800}.user-chip strong{display:block;font-size:13px}.user-chip small{color:var(--muted);font-size:11px}
        .hero{position:relative;overflow:hidden;background:linear-gradient(115deg,#1d4ed8,#087fbd 58%,#06b6d4);color:#fff;padding:29px 30px;border-radius:23px;box-shadow:0 15px 32px #1d4ed826;margin-bottom:22px}.hero:after{content:"";position:absolute;width:220px;height:220px;border:32px solid #ffffff16;border-radius:50%;right:-55px;top:-105px}.hero:before{content:"";position:absolute;width:100px;height:100px;background:#ffffff0d;border-radius:28px;right:120px;bottom:-65px;transform:rotate(35deg)}.hero-content{position:relative;z-index:1;max-width:690px}.tag{display:inline-flex;background:#ffffff20;border:1px solid #ffffff2e;border-radius:999px;padding:6px 11px;font-size:10px;font-weight:800;letter-spacing:.7px}.hero h2{font-size:27px;margin:15px 0 8px;letter-spacing:-.6px}.hero p{font-size:13px;line-height:1.7;color:#e2f6ff;margin:0;max-width:570px}.hero-bottom{display:flex;align-items:center;gap:8px;margin-top:18px;font-size:12px;color:#e0f2fe}.live-dot{width:8px;height:8px;background:#86efac;border-radius:50%;box-shadow:0 0 0 4px #86efac30}
        .section-title{font-size:16px;font-weight:850;margin:25px 0 13px}.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px}.stats.four{grid-template-columns:repeat(4,minmax(0,1fr))}.stats.five{grid-template-columns:repeat(5,minmax(0,1fr))}.stat{background:#fff;border:1px solid var(--line);border-radius:18px;padding:19px;display:flex;align-items:center;gap:13px;box-shadow:0 4px 12px #17345b05;transition:.2s}.stat:hover{transform:translateY(-3px);box-shadow:0 12px 25px #17345b0d}.stat-icon{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:21px;flex-shrink:0}.blue{background:#dbeafe;color:#2563eb}.cyan{background:#cffafe;color:#0891b2}.green{background:#dcfce7;color:#16a34a}.amber{background:#fef3c7;color:#b45309}.rose{background:#ffe4e6;color:#be123c}.gray{background:#eef2f7;color:#64748b}.stat small{font-size:11px;color:var(--muted);font-weight:700}.stat strong{display:block;font-size:26px;margin-top:3px;color:#182a48}.stat strong.sm{font-size:16px;margin-top:6px}
        .content-grid{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(260px,.75fr);gap:16px;margin-top:18px}.panel{background:#fff;border:1px solid var(--line);border-radius:18px;padding:21px;min-width:0;box-shadow:0 4px 12px #17345b05}.panel+.panel{margin-top:16px}.content-grid .panel+.panel{margin-top:0}.panel-heading{display:flex;align-items:center;gap:10px;margin-bottom:15px}.panel-icon{width:38px;height:38px;border-radius:12px;background:#eff6ff;color:#2563eb;display:grid;place-items:center;font-size:18px;flex-shrink:0}.panel-heading h3{font-size:14px;margin:0 0 3px}.panel-heading p{font-size:11px;color:var(--muted);margin:0}.panel-heading .push{margin-left:auto}.activity{display:flex;align-items:center;gap:12px;padding:13px 0;border-top:1px solid #edf1f7}.activity:first-of-type{border-top:0}.activity-mark{width:32px;height:32px;border-radius:10px;display:grid;place-items:center;background:#ecfeff;color:#0891b2;flex-shrink:0}.activity strong{font-size:12px;display:block;margin:1px 0 4px}.activity p{font-size:11px;color:var(--muted);line-height:1.6;margin:0}.activity .act-right{margin-left:auto;flex-shrink:0}.status{font-size:10px;font-weight:800;color:#15803d;background:#dcfce7;border-radius:999px;padding:5px 8px;white-space:nowrap;margin-left:auto}.empty{padding:17px 12px;text-align:center;color:var(--muted);font-size:12px;line-height:1.6;background:#f8fafc;border-radius:12px}.empty strong{display:block;color:#334155;margin-bottom:4px}
        .quick-actions{display:grid;gap:10px}.quick-link{display:flex;align-items:center;gap:12px;padding:13px;border:1px solid var(--line);border-radius:13px;text-decoration:none;color:var(--ink);transition:.2s}.quick-link:hover{border-color:#93c5fd;background:#f8fbff;transform:translateY(-1px)}.quick-link-icon{width:38px;height:38px;display:grid;place-items:center;background:#eff6ff;color:#2563eb;border-radius:11px;font-size:18px}.quick-link strong{font-size:12px;display:block}.quick-link small{font-size:10px;color:var(--muted);display:block;margin-top:4px}.arrow{margin-left:auto;color:#94a3b8;font-size:18px}.tip{margin-top:13px;padding:14px;border-radius:13px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;font-size:11px;line-height:1.6}.tip strong{display:block;margin-bottom:3px}.footer-note{font-size:11px;color:#8a98ad;text-align:center;margin-top:27px}

        /* ===== komponen tambahan ===== */
        .alert{padding:13px 16px;border-radius:13px;font-size:12px;line-height:1.6;margin-bottom:18px;border:1px solid}.alert-success{background:#f0fdf4;border-color:#bbf7d0;color:#166534}.alert-error{background:#fff1f2;border-color:#fecdd3;color:#9f1239}.alert-warn{background:#fffbeb;border-color:#fde68a;color:#92400e}
        .banner{display:flex;align-items:center;gap:14px;padding:15px 18px;border-radius:16px;margin-bottom:18px;border:1px solid;font-size:12px;line-height:1.6}.banner strong{display:block;font-size:13px}.banner .btn{margin-left:auto;flex-shrink:0}.banner-warn{background:#fffbeb;border-color:#fde68a;color:#92400e}.banner-ok{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;border-radius:11px;padding:10px 16px;border:1px solid transparent;font:inherit;font-size:12px;font-weight:800;cursor:pointer;text-decoration:none;transition:.2s;white-space:nowrap}.btn:disabled{opacity:.5;cursor:not-allowed}.btn-primary{background:var(--blue);color:#fff}.btn-primary:hover:not(:disabled){background:#1d4ed8}.btn-ghost{background:#fff;border-color:#dbe3ee;color:#334155}.btn-ghost:hover:not(:disabled){background:#f8fafc;border-color:#93c5fd}.btn-danger{background:#e11d48;color:#fff}.btn-danger:hover:not(:disabled){background:#be123c}.btn-sm{padding:6px 11px;font-size:11px;border-radius:9px}.btn-block{width:100%}
        .badge{display:inline-block;font-size:10px;font-weight:800;border-radius:999px;padding:5px 9px;white-space:nowrap}.b-green{background:#dcfce7;color:#15803d}.b-red{background:#ffe4e6;color:#be123c}.b-yellow{background:#fef3c7;color:#b45309}.b-blue{background:#dbeafe;color:#1d4ed8}.b-gray{background:#eef2f7;color:#64748b}
        .tbl-wrap{overflow-x:auto}.tbl{width:100%;border-collapse:collapse;font-size:12px}.tbl th{text-align:left;font-size:10px;letter-spacing:.8px;text-transform:uppercase;color:var(--muted);padding:10px 12px;border-bottom:1px solid var(--line);white-space:nowrap}.tbl td{padding:12px;border-bottom:1px solid #f0f4f9;vertical-align:middle}.tbl tr:last-child td{border-bottom:0}.muted{color:var(--muted)}
        .field{margin-bottom:14px}.field label{display:block;font-size:11px;font-weight:800;margin-bottom:6px;color:#334155}.input,.select,.textarea{width:100%;border:1px solid #dbe3ee;border-radius:11px;padding:10px 12px;font:inherit;font-size:13px;background:#fff;color:var(--ink)}.input:focus,.select:focus,.textarea:focus{outline:2px solid #93c5fd;outline-offset:0;border-color:#93c5fd}.textarea{min-height:80px;resize:vertical}
        .grid-2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
        .pager{display:flex;gap:8px;justify-content:flex-end;margin-top:14px;font-size:11px;align-items:center;color:var(--muted)}
        .steps{display:grid;gap:10px;margin:0 0 16px;padding:0;list-style:none}.steps li{display:flex;gap:10px;align-items:center;font-size:12px;padding:10px 12px;border-radius:12px;background:#f8fafc;border:1px solid var(--line)}.steps li.ok{background:#f0fdf4;border-color:#bbf7d0;color:#166534}.steps li.bad{background:#fff1f2;border-color:#fecdd3;color:#9f1239}.steps .dot{width:22px;height:22px;border-radius:50%;background:#e2e8f0;display:grid;place-items:center;font-size:11px;font-weight:800;flex-shrink:0}.steps li.ok .dot{background:#22c55e;color:#fff}.steps li.bad .dot{background:#e11d48;color:#fff}
        .camera-box{position:relative;border-radius:16px;overflow:hidden;background:#0f172a;aspect-ratio:4/3;display:grid;place-items:center;color:#94a3b8;font-size:12px;text-align:center}.camera-box video,.camera-box img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;transform:scaleX(-1)}.camera-box img.saved{transform:none}.hidden{display:none!important}
        .qr-panel{text-align:center}.qr-frame{display:inline-grid;place-items:center;padding:14px;background:#fff;border:1px solid var(--line);border-radius:18px;min-width:268px;min-height:268px}.qr-frame img,.qr-frame canvas{display:block}.qr-meter{height:6px;border-radius:99px;background:#e8eef6;margin:14px auto 6px;max-width:268px;overflow:hidden}.qr-meter span{display:block;height:100%;background:var(--blue);width:100%;transition:width .25s linear}.qr-meter.low span{background:#e11d48}
        .modal-backdrop{position:fixed;inset:0;background:#0f172a99;display:none;align-items:center;justify-content:center;padding:20px;z-index:50;backdrop-filter:blur(4px)}.modal-backdrop.show{display:flex;animation:fade .18s ease}.modal{width:min(100%,390px);background:#fff;border-radius:22px;padding:25px;box-shadow:0 24px 70px #0003;animation:pop .2s ease}.modal-symbol{width:48px;height:48px;border-radius:15px;background:#fff1f2;color:#be123c;display:grid;place-items:center;font-size:23px;margin-bottom:15px}.modal h3{margin:0 0 7px;font-size:19px}.modal p{margin:0;color:#64748b;font-size:13px;line-height:1.6}.modal-actions{display:flex;gap:10px;margin-top:22px}.modal-actions button{flex:1;border-radius:11px;padding:11px;border:1px solid #e2e8f0;background:#fff;font:inherit;font-size:12px;font-weight:800;cursor:pointer}.modal-actions .confirm{background:#e11d48;border-color:#e11d48;color:#fff}.modal-actions .confirm:hover{background:#be123c}.modal-actions .primary{background:var(--blue);border-color:var(--blue);color:#fff}@keyframes fade{from{opacity:0}to{opacity:1}}@keyframes pop{from{opacity:0;transform:translateY(8px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
        .mobile-logout{display:none}
        @media(max-width:1100px){.stats.five{grid-template-columns:repeat(3,minmax(0,1fr))}.stats.four{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:900px){.sidebar{width:220px}.main{padding:23px}.content-grid,.grid-2{grid-template-columns:1fr}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.stats .stat:last-child:nth-child(odd){grid-column:1/-1}}
        @media(max-width:620px){.layout{display:block}.sidebar{width:100%;padding:14px 16px;display:block}.brand{padding:0 4px 4px}.sidebar nav{display:flex;overflow-x:auto;gap:6px;margin-top:12px;padding-bottom:4px}.sidebar nav .nav-link{white-space:nowrap;margin:0;padding:9px 13px}.nav-label,.sidebar-bottom{display:none}.mobile-logout{display:inline-flex}.main{padding:20px 15px 30px}.topbar{align-items:flex-start}.topbar h1{font-size:21px}.user-chip{padding:6px 8px;gap:7px}.avatar{width:34px;height:34px}.user-chip small{display:none}.hero{padding:23px 20px;border-radius:19px}.hero h2{font-size:23px}.stats,.stats.four,.stats.five{grid-template-columns:1fr;gap:10px}.stat{padding:15px}.content-grid{gap:12px}.panel{padding:16px}.modal-actions{flex-direction:column}.banner{flex-direction:column;align-items:flex-start}.banner .btn{margin-left:0}}
        @media(prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}
    </style>
    @stack('head')
</head>
<body>
@php $guruUser = auth()->user(); @endphp
<div class="layout">
    <aside class="sidebar">
        <div class="brand"><div class="brand-logo">B</div><div><strong>BHINNEKA</strong><small>Sistem Informasi Absensi</small></div></div>
        <div class="nav-label">MENU UTAMA</div>
        <nav>
            <a class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}" href="{{ route('guru.dashboard') }}"><span class="nav-icon">▦</span>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('guru.absen-diri*') ? 'active' : '' }}" href="{{ route('guru.absen-diri') }}"><span class="nav-icon">◎</span>Absen Kehadiran</a>
            <a class="nav-link {{ request()->routeIs('guru.jadwal') ? 'active' : '' }}" href="{{ route('guru.jadwal') }}"><span class="nav-icon">▤</span>Jadwal Mengajar</a>
            <a class="nav-link {{ request()->routeIs('guru.sesi*') ? 'active' : '' }}" href="{{ route('guru.sesi') }}"><span class="nav-icon">◉</span>Sesi Absensi</a>
            <a class="nav-link {{ request()->routeIs('guru.riwayat') ? 'active' : '' }}" href="{{ route('guru.riwayat') }}"><span class="nav-icon">☰</span>Riwayat</a>
        </nav>
        <div class="sidebar-bottom">Masuk sebagai <strong>{{ $guruUser->name }}</strong><br>Kelola aktivitas mengajar dengan mudah.
            <form class="logout-form" id="sidebarLogoutForm" method="POST" action="{{ route('logout') }}">@csrf<button class="btn-logout" type="button" data-logout-open>↪ &nbsp; Logout</button></form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div><div class="eyebrow">Area Guru</div><h1>@yield('heading', 'Dashboard')</h1></div>
            <div class="topbar-right">
                <button type="button" class="btn btn-ghost btn-sm mobile-logout" data-logout-open>Logout</button>
                <div class="user-chip"><div class="avatar">{{ strtoupper(substr($guruUser->name ?? 'G', 0, 1)) }}</div><div><strong>{{ $guruUser->name }}</strong><small>Guru Pengajar</small></div></div>
            </div>
        </header>

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

        @yield('content')

        <div class="footer-note">© {{ date('Y') }} Absensi Bhinneka · Panel Guru</div>
    </main>
</div>

<div class="modal-backdrop" id="logoutModal" role="dialog" aria-modal="true" aria-labelledby="logoutTitle">
    <div class="modal"><div class="modal-symbol">↪</div><h3 id="logoutTitle">Yakin ingin logout?</h3><p>Kamu akan keluar dari akun guru dan kembali ke halaman login.</p><div class="modal-actions"><button type="button" id="cancelLogout">Batal</button><button type="button" class="confirm" id="confirmLogout">Ya, logout</button></div></div>
</div>
<script>
    const logoutModal = document.getElementById('logoutModal');
    const logoutForm = document.getElementById('sidebarLogoutForm');
    document.querySelectorAll('[data-logout-open]').forEach(b => b.addEventListener('click', () => logoutModal.classList.add('show')));
    document.getElementById('cancelLogout').addEventListener('click', () => logoutModal.classList.remove('show'));
    document.getElementById('confirmLogout').addEventListener('click', () => logoutForm.submit());
    logoutModal.addEventListener('click', e => { if (e.target === logoutModal) logoutModal.classList.remove('show'); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') logoutModal.classList.remove('show'); });
</script>
@stack('scripts')
</body>
</html>