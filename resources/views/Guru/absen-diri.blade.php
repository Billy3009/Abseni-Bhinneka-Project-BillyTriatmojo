@extends('guru.layout')

@section('title', 'Absen Kehadiran')
@section('heading', 'Absen Kehadiran')

@section('content')
@if ($absenHariIni)
    <div class="grid-2">
        <div class="panel">
            <div class="panel-heading"><div class="panel-icon">✓</div><div><h3>Absen hari ini sudah tercatat</h3><p>{{ now()->translatedFormat('l, d F Y') }}</p></div></div>
            <div class="camera-box"><img class="saved" src="{{ asset('storage/' . $absenHariIni->foto) }}" alt="Selfie absen"></div>
        </div>
        <div class="panel">
            <div class="panel-heading"><div class="panel-icon">◎</div><div><h3>Detail absen</h3><p>Dicatat dengan jam server</p></div></div>
            <table class="tbl">
                <tr><td class="muted">Waktu</td><td><strong>{{ substr((string) $absenHariIni->jam, 0, 5) }}</strong></td></tr>
                <tr><td class="muted">Status</td><td><span class="badge {{ $absenHariIni->terlambat ? 'b-yellow' : 'b-green' }}">{{ $absenHariIni->terlambat ? 'TERLAMBAT' : 'HADIR' }}</span></td></tr>
                <tr><td class="muted">Jarak dari sekolah</td><td>{{ $absenHariIni->jarak_meter }} m</td></tr>
                <tr><td class="muted">Akurasi GPS</td><td>{{ $absenHariIni->akurasi ? round($absenHariIni->akurasi) . ' m' : '-' }}</td></tr>
            </table>
            <p class="muted" style="font-size:11px;line-height:1.6;margin-top:14px">Absen hanya bisa dilakukan satu kali per hari. Jika ada kesalahan, hubungi admin.</p>
        </div>
    </div>
@else
    @unless ($sekolah['siap'])
        <div class="alert alert-warn">Lokasi sekolah belum diatur. Isi <code>SEKOLAH_LAT</code> dan <code>SEKOLAH_LN.</div>
    @endunless

    <div class="grid-2">
        <div class="panel">
            <div class="panel-heading"><div class="panel-icon">◎</div><div><h3>Selfie kehadiran</h3><p>Foto harus diambil langsung dari kamera</p></div></div>
            <div class="camera-box" id="cameraBox">
                <span id="cameraHint">Kamera belum aktif</span>
                <video id="video" autoplay playsinline muted class="hidden"></video>
                <img id="preview" class="hidden" alt="Hasil selfie">
            </div>
            <div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap">
                <button type="button" class="btn btn-ghost" id="btnKamera">Aktifkan kamera</button>
                <button type="button" class="btn btn-primary hidden" id="btnAmbil">Ambil selfie</button>
                <button type="button" class="btn btn-ghost hidden" id="btnUlang">Ulangi</button>
            </div>
            <canvas id="canvas" class="hidden"></canvas>
        </div>

        <div class="panel">
            <div class="panel-heading"><div class="panel-icon">⌖</div><div><h3>Verifikasi lokasi</h3><p>Radius maksimal {{ $sekolah['radius'] }} m dari sekolah</p></div></div>
            <ul class="steps">
                <li id="stLokasi"><span class="dot">1</span><span id="txtLokasi">Mencari lokasimu…</span></li>
                <li id="stJarak"><span class="dot">2</span><span id="txtJarak">Jarak ke sekolah belum diketahui</span></li>
                <li id="stFoto"><span class="dot">3</span><span id="txtFoto">Selfie belum diambil</span></li>
            </ul>

            <form method="POST" action="{{ route('guru.absen-diri.store') }}" id="formAbsen">
                @csrf
                <input type="hidden" name="foto" id="inFoto">
                <input type="hidden" name="latitude" id="inLat">
                <input type="hidden" name="longitude" id="inLng">
                <input type="hidden" name="akurasi" id="inAkurasi">
                <button class="btn btn-primary btn-block" id="btnKirim" disabled>Kirim absen kehadiran</button>
            </form>
            <p class="muted" style="font-size:11px;line-height:1.6;margin-top:12px">Pastikan izin kamera dan lokasi diizinkan di browser. Jarak dan waktu dihitung ulang oleh server saat absen dikirim.</p>
        </div>
    </div>
@endif
@endsection

@unless ($absenHariIni)
@push('scripts')
<script>
    const SEKOLAH = @json($sekolah);
    const $ = id => document.getElementById(id);
    let posisi = null, stream = null, fotoSiap = false;

    function setStep(id, cls, teks, txtId) {
        const el = $(id); el.className = cls || ''; $(txtId).textContent = teks;
    }
    function hitungJarak(lat1, lng1, lat2, lng2) {
        const R = 6371000, rad = d => d * Math.PI / 180;
        const a = Math.sin(rad(lat2 - lat1) / 2) ** 2 + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lng2 - lng1) / 2) ** 2;
        return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }
    function perbarui() {
        let dalamRadius = false;
        if (posisi) {
            setStep('stLokasi', 'ok', 'Lokasi ditemukan (akurasi ±' + Math.round(posisi.accuracy) + ' m)', 'txtLokasi');
            if (SEKOLAH.siap) {
                const j = hitungJarak(posisi.latitude, posisi.longitude, parseFloat(SEKOLAH.lat), parseFloat(SEKOLAH.lng));
                dalamRadius = j <= SEKOLAH.radius;
                setStep('stJarak', dalamRadius ? 'ok' : 'bad',
                    dalamRadius ? 'Kamu ' + j + ' m dari sekolah, dalam radius' : 'Kamu ' + j + ' m dari sekolah, di luar radius ' + SEKOLAH.radius + ' m', 'txtJarak');
            }
        }
        $('btnKirim').disabled = !(posisi && fotoSiap && dalamRadius && SEKOLAH.siap);
    }

    // ---- Lokasi ----
    if (!navigator.geolocation) {
        setStep('stLokasi', 'bad', 'Browser tidak mendukung lokasi', 'txtLokasi');
    } else {
        navigator.geolocation.watchPosition(
            p => { posisi = p.coords; perbarui(); },
            err => setStep('stLokasi', 'bad', err.code === 1 ? 'Izin lokasi ditolak. Aktifkan lokasi di pengaturan browser.' : 'Lokasi tidak bisa didapat. Coba pindah ke area terbuka.', 'txtLokasi'),
            { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 }
        );
    }

    // ---- Kamera ----
    $('btnKamera').addEventListener('click', async () => {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 } }, audio: false });
            $('video').srcObject = stream;
            $('video').classList.remove('hidden'); $('cameraHint').classList.add('hidden');
            $('btnKamera').classList.add('hidden'); $('btnAmbil').classList.remove('hidden');
        } catch (e) {
            $('cameraHint').textContent = 'Kamera tidak bisa diakses. Izinkan kamera, dan gunakan localhost atau HTTPS.';
        }
    });
    $('btnAmbil').addEventListener('click', () => {
        const v = $('video'), c = $('canvas');
        const w = 480, h = Math.round(w * (v.videoHeight || 360) / (v.videoWidth || 480));
        c.width = w; c.height = h;
        c.getContext('2d').drawImage(v, 0, 0, w, h);
        const data = c.toDataURL('image/jpeg', 0.7);
        $('inFoto').value = data;
        $('preview').src = data; $('preview').classList.remove('hidden'); $('preview').classList.add('saved');
        $('preview').style.transform = 'none';
        v.classList.add('hidden');
        stream && stream.getTracks().forEach(t => t.stop());
        $('btnAmbil').classList.add('hidden'); $('btnUlang').classList.remove('hidden');
        fotoSiap = true; setStep('stFoto', 'ok', 'Selfie sudah diambil', 'txtFoto'); perbarui();
    });
    $('btnUlang').addEventListener('click', () => {
        fotoSiap = false; $('inFoto').value = ''; $('preview').classList.add('hidden');
        $('btnUlang').classList.add('hidden'); $('btnKamera').classList.remove('hidden');
        setStep('stFoto', '', 'Selfie belum diambil', 'txtFoto'); perbarui();
    });

    // ---- Kirim ----
    $('formAbsen').addEventListener('submit', e => {
        if (!posisi || !fotoSiap) { e.preventDefault(); return; }
        $('inLat').value = posisi.latitude; $('inLng').value = posisi.longitude; $('inAkurasi').value = posisi.accuracy;
        $('btnKirim').disabled = true; $('btnKirim').textContent = 'Mengirim…';
    });
</script>
@endpush
@endunless