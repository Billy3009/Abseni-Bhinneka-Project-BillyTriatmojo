@extends('siswa.layout')

@section('title', 'Riwayat')

@section('content')
@php
    use Illuminate\Support\Carbon;
    $warna = ['hadir' => 'b-green', 'izin' => 'b-blue', 'sakit' => 'b-yellow', 'alpa' => 'b-red'];
    $pa = $absen->withQueryString();
@endphp

<h2 class="judul" style="margin-top:4px">Riwayat absensi</h2>

<section class="stats" style="margin-top:0">
    <div class="stat"><strong>{{ $ringkasan['hadir'] }}</strong><small>HADIR</small></div>
    <div class="stat"><strong>{{ $ringkasan['izin'] }}</strong><small>IZIN</small></div>
    <div class="stat"><strong>{{ $ringkasan['sakit'] }}</strong><small>SAKIT</small></div>
    <div class="stat"><strong>{{ $ringkasan['alpa'] }}</strong><small>ALPA</small></div>
</section>

<div style="margin-top:16px">
@forelse ($absen as $a)
    @php $sesi = $sesiMap->get($a->sesi_absensi_id); @endphp
    <div class="card">
        <div class="item">
            <div>
                <strong>{{ $sesi->jadwalPelajaran->mataPelajaran->nama_pelajaran ?? 'Mata pelajaran' }}</strong>
                <p style="margin-top:8px; font-size:13px; color:#64748b;">
    <strong>Keterangan:</strong>
    {{ $a->keterangan ?: 'Tidak ada keterangan.' }}
</p>
            </div>
            <span class="badge {{ $warna[$a->status] ?? 'b-gray' }}">{{ strtoupper((string) $a->status) }}</span>
        </div>
    </div>
@empty
    <div class="empty"><strong>Belum ada riwayat absen</strong>Absen yang kamu lakukan lewat scan QR akan tercatat di sini.</div>
@endforelse
</div>

@if ($pa->hasPages())
    <div class="pager">
        <span>Halaman {{ $pa->currentPage() }} dari {{ $pa->lastPage() }}</span>
        <span style="display:flex;gap:8px">
            @if ($pa->previousPageUrl())<a class="btn btn-light" href="{{ $pa->previousPageUrl() }}">‹ Sebelumnya</a>@endif
            @if ($pa->nextPageUrl())<a class="btn btn-light" href="{{ $pa->nextPageUrl() }}">Berikutnya ›</a>@endif
        </span>
    </div>
@endif
@endsection