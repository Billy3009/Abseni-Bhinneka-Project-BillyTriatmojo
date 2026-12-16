@extends('guru.layout')

@section('title', 'Riwayat')
@section('heading', 'Riwayat')

@section('content')
@php use Illuminate\Support\Carbon; @endphp

{{-- ============ RIWAYAT ABSEN KEHADIRAN ============ --}}
<div class="panel">
    <div class="panel-heading">
        <div class="panel-icon">◎</div>
        <div><h3>Riwayat absen kehadiran</h3><p>Absen harianmu dengan selfie dan lokasi</p></div>
    </div>

    @if ($absenSaya->count())
        <div style="overflow-x:auto">
            <table class="tbl" style="width:100%">
                <thead>
                    <tr class="muted" style="text-align:left;font-size:12px">
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Jarak</th>
                        <th>Selfie</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($absenSaya as $a)
                    <tr>
                        <td><strong>{{ Carbon::parse($a->tanggal)->translatedFormat('l, d F Y') }}</strong></td>
                        <td>{{ substr((string) ($a->waktu ?? ''), 0, 5) ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $a->terlambat ? 'b-yellow' : 'b-green' }}">
                                {{ $a->terlambat ? 'TERLAMBAT' : strtoupper($a->status ?? 'HADIR') }}
                            </span>
                        </td>
                        <td>{{ $a->jarak_meter !== null ? $a->jarak_meter . ' m' : '-' }}</td>
                        <td>
                            @if ($a->foto)
                                <a href="{{ asset('storage/' . $a->foto) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/' . $a->foto) }}" alt="Selfie absen"
                                         style="width:44px;height:44px;object-fit:cover;border-radius:10px;border:1px solid #e7edf5">
                                </a>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if ($absenSaya->hasPages())
            @php $pa = $absenSaya->withQueryString(); @endphp
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;font-size:12px">
                <span class="muted">Halaman {{ $pa->currentPage() }} dari {{ $pa->lastPage() }}</span>
                <span style="display:flex;gap:8px">
                    @if ($pa->previousPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $pa->previousPageUrl() }}">‹ Sebelumnya</a>@endif
                    @if ($pa->nextPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $pa->nextPageUrl() }}">Berikutnya ›</a>@endif
                </span>
            </div>
        @endif
    @else
        <div class="empty"><strong>Belum ada riwayat absen</strong>Absen kehadiranmu akan tercatat di sini.</div>
    @endif
</div>

{{-- ============ RIWAYAT SESI MENGAJAR ============ --}}
<div class="panel">
    <div class="panel-heading">
        <div class="panel-icon">▤</div>
        <div><h3>Riwayat sesi mengajar</h3><p>Rekap kehadiran siswa pada tiap sesi</p></div>
    </div>

    @if ($sesi->count())
        <div style="overflow-x:auto">
            <table class="tbl" style="width:100%">
                <thead>
                    <tr class="muted" style="text-align:left;font-size:12px">
                        <th>Mata pelajaran</th>
                        <th>Kelas</th>
                        <th>Waktu</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpa</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($sesi as $s)
                    @php $h = $hitung->get($s->id); @endphp
                    <tr>
                        <td><strong>{{ $s->jadwalPelajaran->mataPelajaran->nama_pelajaran ?? 'Mata pelajaran' }}</strong></td>
                        <td>{{ $s->jadwalPelajaran->jenjang ?? '-' }} · {{ $s->jadwalPelajaran->kelas ?? '-' }}</td>
                        <td>
                            {{ $s->mulai_at ? Carbon::parse($s->mulai_at)->translatedFormat('d M Y, H:i') : '-' }}
                        </td>
                        <td>{{ $h['hadir'] ?? 0 }}</td>
                        <td>{{ $h['izin'] ?? 0 }}</td>
                        <td>{{ $h['sakit'] ?? 0 }}</td>
                        <td>{{ $h['alpa'] ?? 0 }}</td>
                        <td><a class="btn btn-ghost btn-sm" href="{{ route('guru.sesi.show', $s->id) }}">Detail</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if ($sesi->hasPages())
            @php $ps = $sesi->withQueryString(); @endphp
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;font-size:12px">
                <span class="muted">Halaman {{ $ps->currentPage() }} dari {{ $ps->lastPage() }}</span>
                <span style="display:flex;gap:8px">
                    @if ($ps->previousPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $ps->previousPageUrl() }}">‹ Sebelumnya</a>@endif
                    @if ($ps->nextPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $ps->nextPageUrl() }}">Berikutnya ›</a>@endif
                </span>
            </div>
        @endif
    @else
        <div class="empty"><strong>Belum ada sesi mengajar</strong>Sesi yang kamu mulai akan tercatat di sini.</div>
    @endif
</div>
@endsection