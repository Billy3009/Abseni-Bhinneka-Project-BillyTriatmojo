@extends('guru.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@php
    // Data sesi aktif untuk panel QR (dipakai JavaScript di bawah)
    $sesiQr = $sesiAktif->map(fn ($s) => [
        'judul'  => $s->jadwalPelajaran->mataPelajaran->nama_pelajaran ?? 'Mata pelajaran',
        'meta'   => ($s->jadwalPelajaran->jenjang ?? '-') . ' · Kelas ' . ($s->jadwalPelajaran->kelas ?? '-'),
        'token'  => route('guru.sesi.qr-token', $s->id),
        'kelola' => route('guru.sesi.show', $s->id),
    ])->values();
@endphp

<style>
    #qrWrap:fullscreen{background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center}
    #qrWrap:fullscreen #qr{transform:scale(1.6);margin:80px 0}
</style>

<section class="hero">
    <div class="hero-content">
        <span class="tag">✦ &nbsp; RINGKASAN AKTIVITAS</span>
        <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
        <p>Selamat datang di pusat informasi mengajarmu. Pantau jadwal, mulai sesi absensi, dan kelola kehadiran siswa dari satu tempat.</p>
        <div class="hero-bottom"><span class="live-dot"></span><span>{{ $hariIni }}, {{ now()->translatedFormat('d F Y') }}</span><span>·</span><span id="liveClock">{{ now()->format('H:i') }}</span></div>
    </div>
</section>

@if (session('success'))
    <div class="banner banner-ok"><div><strong>{{ session('success') }}</strong></div></div>
@endif
@if (session('error'))
    <div class="alert alert-warn">{{ session('error') }}</div>
@endif


{{-- Status absen kehadiran guru --}}
@if ($absenHariIni)
    <div class="banner banner-ok">
        <div><strong>Kehadiranmu hari ini sudah tercatat</strong>
            Pukul {{ substr((string) $absenHariIni->jam, 0, 5) }} · {{ $absenHariIni->jarak_meter }} m dari sekolah
            @if ($absenHariIni->terlambat) · terlambat @endif
        </div>
        <a class="btn btn-ghost btn-sm" href="{{ route('guru.absen-diri') }}">Lihat detail</a>
    </div>
@else
    <div class="banner banner-warn">
        <div><strong>Kamu belum absen kehadiran hari ini</strong>Absen dengan selfie dari area sekolah sebelum memulai sesi mengajar.</div>
        <a class="btn btn-primary" href="{{ route('guru.absen-diri') }}">Absen sekarang</a>
    </div>
@endif

<div class="section-title">Ringkasan hari ini</div>
<section class="stats four">
    <article class="stat"><div class="stat-icon blue">▤</div><div><small>Jadwal Hari Ini</small><strong>{{ $jadwalHariIni->count() }}</strong></div></article>
    <article class="stat"><div class="stat-icon cyan">◷</div><div><small>Sesi Absensi Aktif</small><strong>{{ $sesiAktif->count() }}</strong></div></article>
    <article class="stat"><div class="stat-icon green">✓</div><div><small>Total Jadwal Mengajar</small><strong>{{ $jadwalList->count() }}</strong></div></article>
    <article class="stat">
        <div class="stat-icon {{ $absenHariIni ? ($absenHariIni->terlambat ? 'amber' : 'green') : 'gray' }}">◎</div>
        <div><small>Kehadiranmu</small><strong class="sm">{{ $absenHariIni ? ($absenHariIni->terlambat ? 'Terlambat' : 'Hadir') : 'Belum absen' }}</strong></div>
    </article>
</section>

<section class="content-grid">
    <div>
        {{-- ============ QR ABSENSI SISWA ============ --}}
        <div class="panel" id="panelQr">
            <div class="panel-heading">
                <div class="panel-icon">▦</div>
                <div><h3>QR absensi siswa</h3><p>Tampilkan ke kelas, QR berganti otomatis tiap menit</p></div>
            </div>

            @if ($sesiAktif->isNotEmpty())
                @if ($sesiAktif->count() > 1)
                    <select id="pilihSesi" style="width:100%;border:1px solid #dfe7f1;border-radius:11px;padding:10px 12px;font:inherit;font-size:13px;margin-bottom:14px;background:#fff">
                        @foreach ($sesiQr as $i => $s)
                            <option value="{{ $i }}">{{ $s['judul'] }} · {{ $s['meta'] }}</option>
                        @endforeach
                    </select>
                @endif

                <div id="qrWrap" style="text-align:center">
                    <div id="qrJudul" style="font-weight:800;font-size:16px"></div>
                    <div class="muted" id="qrMeta" style="font-size:12px;margin:3px 0 14px"></div>
                    <div id="qr" style="display:inline-block;min-width:290px;min-height:290px;padding:14px;background:#fff;border:1px solid #e7edf5;border-radius:16px"></div>
                    <div style="margin-top:12px;font-size:13px"><strong id="qrSisa">--</strong> detik lagi QR berganti</div>
                    <div class="muted" id="qrPesan" style="font-size:12px;min-height:18px;margin-top:4px"></div>
                    <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:12px">
                        <button type="button" class="btn btn-ghost btn-sm" id="qrFull">Layar penuh</button>
                        <a class="btn btn-primary btn-sm" id="qrKelola" href="#">Kelola sesi &amp; siswa</a>
                    </div>
                </div>
            @else
                <div class="empty"><strong>Belum ada sesi aktif</strong>Mulai absensi dari jadwal di bawah, QR akan langsung muncul di sini.</div>
            @endif
        </div>

        {{-- ============ JADWAL HARI INI ============ --}}
        <div class="panel">
            <div class="panel-heading"><div class="panel-icon">▤</div><div><h3>Jadwal mengajar hari ini</h3><p>{{ $hariIni }} · mulai sesi absensi langsung dari sini</p></div></div>
            @forelse ($jadwalHariIni as $j)
                @php $sesiJadwal = $sesiPerJadwal->get($j->id); @endphp
                <div class="activity">
                    <div class="activity-mark">▦</div>
                    <div style="min-width:0;flex:1">
                        <strong>{{ $j->mataPelajaran->nama_pelajaran ?? 'Mata pelajaran' }}</strong>
                        <p>{{ $j->jenjang ?? '-' }} · Kelas {{ $j->kelas ?? '-' }}<br>{{ substr((string) $j->jam_mulai, 0, 5) }} – {{ substr((string) $j->jam_selesai, 0, 5) }}</p>
                    </div>
                    <div class="act-right">
                        @if ($sesiJadwal)
                            <a class="btn btn-primary btn-sm" href="{{ route('guru.sesi.show', $sesiJadwal->id) }}">Kelola sesi</a>
                        @elseif (!$absenHariIni)
                            <button class="btn btn-ghost btn-sm" disabled title="Absen kehadiran dulu">Mulai absensi</button>
                        @else
                            <form method="POST" action="{{ route('absensi-guru.mulai', $j->id) }}">@csrf
                                <button class="btn btn-primary btn-sm">Mulai absensi</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty"><strong>Tidak ada jadwal mengajar hari ini</strong>Jadwal di hari lain bisa kamu lihat di menu Jadwal Mengajar.</div>
            @endforelse
        </div>
    </div>

    {{-- ============ AKSES CEPAT ============ --}}
    <div class="panel">
        <div class="panel-heading"><div class="panel-icon">⚡</div><div><h3>Akses cepat</h3><p>Pilih halaman sesuai kebutuhanmu</p></div></div>
        <div class="quick-actions">
            <a class="quick-link" href="{{ route('guru.absen-diri') }}"><span class="quick-link-icon">◎</span><span><strong>Absen Kehadiran</strong><small>Selfie dan lokasi di area sekolah</small></span><span class="arrow">›</span></a>
            <a class="quick-link" href="{{ route('guru.jadwal') }}"><span class="quick-link-icon">▤</span><span><strong>Jadwal Mengajar</strong><small>Lihat seluruh jadwal mengajar</small></span><span class="arrow">›</span></a>
            <a class="quick-link" href="{{ route('guru.sesi') }}"><span class="quick-link-icon">◉</span><span><strong>Sesi Absensi</strong><small>Kelola sesi dan buka QR Code</small></span><span class="arrow">›</span></a>
            <a class="quick-link" href="{{ route('guru.riwayat') }}"><span class="quick-link-icon">☰</span><span><strong>Riwayat</strong><small>Kehadiranmu dan rekap sesi mengajar</small></span><span class="arrow">›</span></a>
        </div>
        <div class="tip"><strong>💡 Pengingat</strong>Tutup sesi setelah pelajaran selesai, lalu tandai siswa yang belum scan sebagai alpa atau ubah statusnya jika izin/sakit.</div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const clock = document.getElementById('liveClock');
    function updateClock(){ if(clock) clock.textContent = new Intl.DateTimeFormat('id-ID',{hour:'2-digit',minute:'2-digit',hour12:false}).format(new Date()); }
    updateClock(); setInterval(updateClock, 30000);
</script>

@if ($sesiAktif->isNotEmpty())
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const DAFTAR_SESI = @json($sesiQr);
    const el = id => document.getElementById(id);
    let idx = 0, sisa = 0, memuat = false;

    function tampilInfo() {
        const s = DAFTAR_SESI[idx];
        el('qrJudul').textContent = s.judul;
        el('qrMeta').textContent = s.meta;
        el('qrKelola').href = s.kelola;
    }

    // gambar ulang dari nol tiap kali token baru datang
    function gambarQr(teks) {
        const wadah = el('qr');
        wadah.innerHTML = '';
        new QRCode(wadah, { text: teks, width: 260, height: 260, correctLevel: QRCode.CorrectLevel.M });
    }

    async function muatToken() {
        if (memuat) return;
        memuat = true;
        try {
            if (typeof QRCode === 'undefined') {
                throw new Error('library QR gagal dimuat, cek koneksi internet');
            }
            const r = await fetch(DAFTAR_SESI[idx].token, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            if (r.status === 410) {
                sisa = 9999;
                el('qrPesan').textContent = 'Sesi sudah ditutup. Memuat ulang…';
                setTimeout(() => location.reload(), 1500);
                return;
            }
            if (!r.ok) throw new Error('server menjawab ' + r.status);
            const d = await r.json();
            gambarQr(d.url);
            sisa = d.expires_in;
            el('qrPesan').textContent = '';
        } catch (e) {
            el('qrPesan').textContent = 'QR gagal dimuat: ' + e.message + '. Mencoba lagi…';
            sisa = 5;
        } finally {
            memuat = false;
        }
    }

    // hitung mundur; saat habis, ambil QR baru dari server
    setInterval(() => {
        sisa--;
        el('qrSisa').textContent = Math.max(sisa, 0);
        if (sisa <= 0) muatToken();
    }, 1000);

    // kembali ke tab ini -> langsung segarkan QR
    document.addEventListener('visibilitychange', () => { if (!document.hidden) muatToken(); });

    const pilih = el('pilihSesi');
    if (pilih) pilih.addEventListener('change', () => { idx = parseInt(pilih.value, 10); tampilInfo(); sisa = 0; muatToken(); });

    el('qrFull').addEventListener('click', () => { const w = el('qrWrap'); if (w.requestFullscreen) w.requestFullscreen(); });

    tampilInfo();
    muatToken();
</script>
@endif
@endpush