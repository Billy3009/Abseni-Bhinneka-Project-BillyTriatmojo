<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memeriksa Lokasi | Absensi Bhinneka</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f7fb;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#17233c;padding:20px}
        .card{width:100%;max-width:400px;background:#fff;border:1px solid #e7edf5;border-radius:22px;padding:30px 24px;text-align:center;box-shadow:0 10px 30px #17345b0d}
        .spin{width:54px;height:54px;margin:0 auto 18px;border-radius:50%;border:5px solid #dbeafe;border-top-color:#2563eb;animation:putar 1s linear infinite}
        @keyframes putar{to{transform:rotate(360deg)}}
        h1{font-size:20px;margin:0 0 8px}
        p{font-size:14px;line-height:1.6;color:#4a5b78;margin:0}
        p.bad{color:#be123c}
        .info{margin:20px 0 4px;padding:14px;background:#f7faff;border-radius:14px;text-align:left;font-size:13px;line-height:1.8}
        .info span{color:#718096;display:inline-block;min-width:78px}
        .actions{display:flex;flex-direction:column;gap:10px;margin-top:20px}
        .btn{display:block;padding:13px;border:0;border-radius:12px;font:inherit;font-size:14px;font-weight:750;text-decoration:none;cursor:pointer;text-align:center}
        .btn-primary{background:linear-gradient(100deg,#2563eb,#0891b2);color:#fff}
        .btn-light{background:#eef4fb;color:#334968}
        [hidden]{display:none !important}
    </style>
</head>
<body>
<main class="card">
    <div class="spin" id="spin"></div>
    <h1 id="judul">Memeriksa lokasimu…</h1>
    <p id="teks">Izinkan akses lokasi saat browser menanyakannya. Absensi hanya bisa dilakukan di area sekolah.</p>

    @if ($sesi && $sesi->jadwalPelajaran)
        <div class="info">
            <div><span>Pelajaran</span><strong>{{ $sesi->jadwalPelajaran->mataPelajaran->nama_pelajaran ?? '-' }}</strong></div>
            <div><span>Kelas</span>{{ $sesi->jadwalPelajaran->jenjang ?? '-' }} · {{ $sesi->jadwalPelajaran->kelas ?? '-' }}</div>
        </div>
    @endif

    <form id="form" method="POST" action="{{ route('absensi.scan.store', $token) }}">
        @csrf
        <input type="hidden" name="latitude" id="lat">
        <input type="hidden" name="longitude" id="lng">
        <input type="hidden" name="akurasi" id="akurasi">
    </form>

    <div class="actions" id="aksi" hidden>
        <button type="button" class="btn btn-primary" onclick="location.reload()">Coba lagi</button>
        <a class="btn btn-light" href="{{ route('siswa.dashboard') }}">Kembali ke dashboard</a>
    </div>
</main>

<script>
    const $ = id => document.getElementById(id);

    function gagal(pesan) {
        $('spin').hidden = true;
        $('judul').textContent = 'Lokasi belum terbaca';
        $('teks').textContent = pesan;
        $('teks').className = 'bad';
        $('aksi').hidden = false;
    }

    if (!window.isSecureContext) {
        gagal('Halaman ini harus dibuka lewat HTTPS agar lokasi bisa dibaca. Hubungi admin sekolah.');
    } else if (!navigator.geolocation) {
        gagal('Browser ini tidak mendukung lokasi. Gunakan Chrome atau Safari terbaru.');
    } else {
        navigator.geolocation.getCurrentPosition(
            p => {
                $('lat').value = p.coords.latitude;
                $('lng').value = p.coords.longitude;
                $('akurasi').value = p.coords.accuracy;
                $('judul').textContent = 'Mencatat absensi…';
                $('teks').textContent = 'Mohon tunggu sebentar.';
                $('form').submit();
            },
            err => gagal(err.code === 1
                ? 'Izin lokasi ditolak. Aktifkan izin lokasi untuk situs ini di pengaturan browser, lalu coba lagi.'
                : 'Lokasi tidak bisa didapat. Pindah ke area terbuka atau dekat jendela, lalu coba lagi.'),
            { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 }
        );
    }
</script>
</body>
</html>