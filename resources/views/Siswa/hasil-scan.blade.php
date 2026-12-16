<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Absensi | Absensi Bhinneka</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f7fb;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#17233c;padding:20px}
        .card{width:100%;max-width:400px;background:#fff;border:1px solid #e7edf5;border-radius:22px;padding:30px 24px;text-align:center;box-shadow:0 10px 30px #17345b0d}
        .icon{width:68px;height:68px;border-radius:22px;display:grid;place-items:center;margin:0 auto 16px;font-size:32px;font-weight:800}
        .icon.ok{background:#dcfce7;color:#16a34a}
        .icon.bad{background:#ffe4e6;color:#be123c}
        h1{font-size:22px;margin:0 0 8px}
        p{font-size:14px;line-height:1.6;color:#4a5b78;margin:0}
        .info{margin:20px 0 4px;padding:14px;background:#f7faff;border-radius:14px;text-align:left;font-size:13px;line-height:1.8}
        .info span{color:#718096;display:inline-block;min-width:78px}
        .actions{display:flex;flex-direction:column;gap:10px;margin-top:22px}
        .btn{display:block;padding:13px;border-radius:12px;font-size:14px;font-weight:750;text-decoration:none}
        .btn-primary{background:linear-gradient(100deg,#2563eb,#0891b2);color:#fff}
        .btn-light{background:#eef4fb;color:#334968}
    </style>
</head>
<body>
<main class="card">
    <div class="icon {{ $ok ? 'ok' : 'bad' }}">{{ $ok ? '✓' : '!' }}</div>
    <h1>{{ $ok ? 'Berhasil' : 'Belum berhasil' }}</h1>
    <p>{{ $pesan }}</p>

    @if ($sesi && $sesi->jadwalPelajaran)
        <div class="info">
            <div><span>Pelajaran</span><strong>{{ $sesi->jadwalPelajaran->mataPelajaran->nama_pelajaran ?? '-' }}</strong></div>
            <div><span>Kelas</span>{{ $sesi->jadwalPelajaran->jenjang ?? '-' }} · {{ $sesi->jadwalPelajaran->kelas ?? '-' }}</div>
            <div><span>Waktu</span>{{ now()->format('H:i') }}</div>
        </div>
    @endif

    <div class="actions">
        @unless ($ok)
            @if (!empty($ulangUrl))
                <a class="btn btn-primary" href="{{ $ulangUrl }}">Coba lagi</a>
                <a class="btn btn-light" href="{{ route('siswa.scan') }}">Scan ulang</a>
            @else
                <a class="btn btn-primary" href="{{ route('siswa.scan') }}">Scan ulang</a>
            @endif
        @endunless
        <a class="btn btn-light" href="{{ route('siswa.dashboard') }}">Kembali ke dashboard</a>
    </div>
</main>
</body>
</html>