@extends('siswa.layout')

@section('title', 'Beranda')

@section('content')
@php
    use Illuminate\Support\Carbon;
    $warna = ['hadir' => 'b-green', 'izin' => 'b-blue', 'sakit' => 'b-yellow', 'alpa' => 'b-red'];
@endphp

<section class="hero">
    <h1>Halo, {{ $siswa->name }}! 👋</h1>
    <p>
        @if ($siswa->kelas)
            Kelas {{ $siswa->jenjang ? $siswa->jenjang . ' · ' : '' }}{{ $siswa->kelas }}<br>
        @endif
        {{ $hariIni }}, {{ now()->locale('id')->translatedFormat('d F Y') }}
    </p>
</section>

@unless ($siswa->kelas)
    <div class="alert"><strong>Data kelasmu belum diisi.</strong> Hubungi admin supaya jadwal dan absensi kelasmu bisa tampil.</div>
@endunless

<section class="stats">
    <div class="stat"><strong>{{ $ringkasan['hadir'] }}</strong><small>HADIR</small></div>
    <div class="stat"><strong>{{ $ringkasan['izin'] }}</strong><small>IZIN</small></div>
    <div class="stat"><strong>{{ $ringkasan['sakit'] }}</strong><small>SAKIT</small></div>
    <div class="stat"><strong>{{ $ringkasan['alpa'] }}</strong><small>ALPA</small></div>
</section>

{{-- ============ SESI YANG SEDANG BERLANGSUNG ============ --}}
<h2 class="judul">Sesi absensi berlangsung</h2>
@forelse ($sesiAktif as $s)
    @php $status = $sudahAbsen[$s->id] ?? null; @endphp
    <div class="card live-card">
        
<div class="item">
    <div>
        <strong>
            {{ $sesiMap->get($a->sesi_absensi_id)?->jadwalPelajaran?->mataPelajaran?->nama_pelajaran ?? 'Mata pelajaran' }}
        </strong>

        <p>
            {{ Carbon::parse($a->waktu_absen ?? $a->created_at)->locale('id')->translatedFormat('l, d F Y · H:i') }}
        </p>

        @if ($a->keterangan)
            <p style="margin-top:5px; font-size:13px;">
                Keterangan: {{ $a->keterangan }}
            </p>
        @endif
    </div>

    <span class="badge {{ $warna[$a->status] ?? 'b-gray' }}">
        {{ strtoupper((string) $a->status) }}
    </span>
</div>
    </div>
@empty
    <div class="empty"><strong>Belum ada sesi yang berlangsung</strong>Saat guru memulai absensi, tombol scan akan muncul di sini.</div>
@endforelse

{{-- ============ JADWAL HARI INI ============ --}}
<h2 class="judul">Jadwal hari ini ({{ $hariIni }})</h2>
@forelse ($jadwalHariIni as $j)
    <div class="card">
        <div class="item">
            <div>
                <strong>{{ $j->mataPelajaran->nama_pelajaran ?? 'Mata pelajaran' }}</strong>
                <p>{{ substr((string) $j->jam_mulai, 0, 5) }} – {{ substr((string) $j->jam_selesai, 0, 5) }}</p>
            </div>
        </div>
    </div>
@empty
    <div class="empty"><strong>Tidak ada jadwal hari ini</strong>Selamat beristirahat!</div>
@endforelse

{{-- ============ ABSEN TERAKHIR ============ --}}
<h2 class="judul">Absen terakhir</h2>
@forelse ($terakhir as $a)
    @php $sesi = $sesiMap->get($a->sesi_absensi_id); @endphp
    <div class="card">
        <div class="item">
            <div>
                <strong>{{ $sesi->jadwalPelajaran->mataPelajaran->nama_pelajaran ?? 'Mata pelajaran' }}</strong>
                <p>{{ Carbon::parse($a->waktu_absen ?? $a->created_at)->locale('id')->translatedFormat('l, d F Y · H:i') }}</p>
            </div>
            <span class="badge {{ $warna[$a->status] ?? 'b-gray' }}">{{ strtoupper((string) $a->status) }}</span>
        </div>
    </div>
@empty
    <div class="empty"><strong>Belum ada riwayat absen</strong>Absenmu akan tercatat di sini.</div>
@endforelse

@if ($terakhir->count())
    <p style="text-align:center;margin-top:12px"><a class="btn btn-light" href="{{ route('siswa.riwayat') }}">Lihat semua riwayat</a></p>
@endif
@endsection