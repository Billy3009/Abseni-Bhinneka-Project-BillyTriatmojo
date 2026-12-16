
@extends('guru.layout')

@section('title', 'Kelola Sesi')
@section('heading', 'Kelola Sesi Absensi')

@section('content')
@php
    $jp = $sesi->jadwalPelajaran;
    $warna = [
        'hadir' => 'b-green',
        'izin'  => 'b-blue',
        'sakit' => 'b-yellow',
        'alpa'  => 'b-red'
    ];
@endphp

{{-- Informasi sesi --}}
<div class="panel" style="margin-bottom:16px">
    <div class="panel-heading">
        <div class="panel-icon">◉</div>

        <div>
            <h3>{{ $jp->mataPelajaran->nama_pelajaran ?? 'Mata pelajaran' }}</h3>
            <p>
                {{ $jp->jenjang ?? '-' }} ·
                Kelas {{ $jp->kelas ?? '-' }} ·
                Dimulai
                {{ $sesi->mulai_at
                    ? \Illuminate\Support\Carbon::parse($sesi->mulai_at)->format('H:i')
                    : '-' }}
            </p>
        </div>

        <div class="push" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            @if ($aktif)
                <span class="badge b-green">SESI AKTIF</span>

                <form method="POST"
                    action="{{ route('absensi-guru.tutup', $sesi->id) }}"
                    onsubmit="return confirm('Tutup sesi absensi ini? Siswa tidak bisa scan lagi.')">
                    @csrf
                    <button class="btn btn-danger btn-sm" type="submit">
                        Tutup sesi
                    </button>
                </form>
            @else
                <span class="badge b-gray">SESI DITUTUP</span>
            @endif
        </div>
    </div>
</div>

{{-- Ringkasan absensi --}}
<div id="ringkasan">
    <section class="stats five">
        <article class="stat">
            <div class="stat-icon green">✓</div>
            <div>
                <small>Hadir</small>
                <strong>{{ $ringkasan['hadir'] }}</strong>
            </div>
        </article>

        <article class="stat">
            <div class="stat-icon blue">✉</div>
            <div>
                <small>Izin</small>
                <strong>{{ $ringkasan['izin'] }}</strong>
            </div>
        </article>

        <article class="stat">
            <div class="stat-icon amber">✚</div>
            <div>
                <small>Sakit</small>
                <strong>{{ $ringkasan['sakit'] }}</strong>
            </div>
        </article>

        <article class="stat">
            <div class="stat-icon rose">✕</div>
            <div>
                <small>Alpa</small>
                <strong>{{ $ringkasan['alpa'] }}</strong>
            </div>
        </article>

        <article class="stat">
            <div class="stat-icon gray">…</div>
            <div>
                <small>Belum absen</small>
                <strong>{{ $ringkasan['belum'] }}</strong>
            </div>
        </article>
    </section>
</div>

{{-- Daftar siswa dan QR Code --}}
<section class="content-grid">

    <div class="panel">
        <div class="panel-heading">
            <div class="panel-icon">☰</div>

            <div>
                <h3>Daftar siswa</h3>
                <p>{{ $siswa->count() }} siswa di kelas ini · diperbarui otomatis</p>
            </div>

            <div class="push">
                <input
                    type="search"
                    id="cari"
                    class="input"
                    placeholder="Cari nama siswa…"
                    style="width:190px;padding:7px 11px">
            </div>
        </div>

        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="tabelSiswa">
                    @forelse ($siswa as $i => $s)
                        @php
                            $a = $absen[$s->id] ?? null;
                            $st = $a->status ?? null;
                        @endphp

                        <tr data-name="{{ strtolower($s->name) }}">
                            <td class="muted">{{ $i + 1 }}</td>

                            <td>
                                <strong>{{ $s->name }}</strong>
                            </td>

                            <td>
                                <span class="badge {{ $warna[$st] ?? 'b-gray' }}">
                                    {{ $st ? strtoupper($st) : 'BELUM' }}
                                </span>
                            </td>

                            <td>
                                {{ $a && $a->waktu_absen
                                    ? \Illuminate\Support\Carbon::parse($a->waktu_absen)->format('H:i')
                                    : '-' }}
                            </td>

                            <td class="muted">
                                {{ $a->keterangan ?? '-' }}
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn btn-ghost btn-sm btn-ubah"
                                    data-id="{{ $s->id }}"
                                    data-name="{{ $s->name }}"
                                    data-status="{{ $st ?? 'hadir' }}"
                                    data-keterangan="{{ $a->keterangan ?? '' }}">
                                    Ubah
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <strong>Belum ada siswa di kelas ini</strong>
                                    Pastikan data kelas siswa sudah sesuai.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <form
                method="POST"
                action="{{ route('guru.sesi.alpa', $sesi->id) }}"
                onsubmit="return confirm('Tandai semua siswa yang belum absen sebagai ALPA?')">
                @csrf

                <button class="btn btn-ghost btn-sm" type="submit">
                    Tandai yang belum absen sebagai alpa
                </button>
            </form>

            <span class="muted" style="font-size:11px">
                Setiap perubahan status tersimpan dengan alasan dan nama pengubah.
            </span>
        </div>
    </div>

    {{-- QR Code --}}
    <div class="panel qr-panel">
        <div class="panel-heading">
            <div class="panel-icon">▦</div>

            <div style="text-align:left">
                <h3>QR Code absensi</h3>
                <p>Berganti otomatis tiap {{ $interval }} detik</p>
            </div>
        </div>

        @if ($aktif)
            <div class="qr-frame">
                <div id="qrcode"></div>
            </div>

            <div class="qr-meter" id="qrMeter">
                <span id="qrBar"></span>
            </div>

            <div class="muted" style="font-size:11px" id="qrStatus">
                Memuat QR…
            </div>

            <div class="tip" style="text-align:left">
                <strong>💡 Cara pakai</strong>
                Tampilkan layar ini di proyektor atau HP-mu.
                Jangan kirim foto QR ke grup, karena QR lama otomatis tidak berlaku.
            </div>
        @else
            <div class="empty">
                <strong>Sesi sudah ditutup</strong>
                QR tidak ditampilkan lagi. Kamu masih bisa mengoreksi status siswa.
            </div>
        @endif
    </div>

</section>

{{-- Modal ubah status siswa --}}
<div
    class="modal-backdrop"
    id="modalUbah"
    role="dialog"
    aria-modal="true"
    aria-labelledby="ubahJudul">

    <div class="modal" style="width:min(100%,420px)">

        <h3 id="ubahJudul">Ubah status siswa</h3>

        <p id="ubahNama" style="margin-bottom:16px"></p>

        <form
            method="POST"
            action="{{ route('guru.sesi.koreksi', $sesi->id) }}">

            @csrf

            <input type="hidden" name="user_id" id="ubahId">

            <div class="field">
                <label for="ubahStatus">Status Kehadiran</label>

                <select
                    name="status"
                    id="ubahStatus"
                    class="select"
                    required>

                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpa">Alpa</option>

                </select>
            </div>

            <div class="field">
                <label for="ubahKet">Keterangan / Alasan</label>

                <textarea
                    name="keterangan"
                    id="ubahKet"
                    class="textarea"
                    required
                    maxlength="255"
                    placeholder="Masukkan alasan perubahan status siswa..."
                ></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" id="ubahBatal">
                    Batal
                </button>

                <button type="submit" class="primary">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')

@if ($aktif)
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endif

<script>
    const $ = id => document.getElementById(id);

    /* =====================================
       MODAL UBAH STATUS SISWA
    ===================================== */

    const modal = $('modalUbah');

    document.addEventListener('click', function(e) {
        const b = e.target.closest('.btn-ubah');

        if (!b) return;

        $('ubahId').value = b.dataset.id;
        $('ubahNama').textContent = b.dataset.name;
        $('ubahStatus').value = b.dataset.status;

        // Alasan perubahan harus diisi kembali oleh guru.
        $('ubahKet').value = '';

        modal.classList.add('show');
        $('ubahKet').focus();
    });

    $('ubahBatal').addEventListener('click', function() {
        modal.classList.remove('show');
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.remove('show');
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            modal.classList.remove('show');
        }
    });


    /* =====================================
       PENCARIAN SISWA
    ===================================== */

    function terapkanFilter() {
        const q = $('cari').value.trim().toLowerCase();

        document.querySelectorAll('#tabelSiswa tr[data-name]').forEach(tr => {
            tr.classList.toggle(
                'hidden',
                q !== '' && !tr.dataset.name.includes(q)
            );
        });
    }

    $('cari').addEventListener('input', terapkanFilter);


    /* =====================================
       AUTO REFRESH DAFTAR SISWA
    ===================================== */

    setInterval(async function() {

        if (modal.classList.contains('show') || document.hidden) {
            return;
        }

        try {
            const response = await fetch(location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data siswa');
            }

            const html = await response.text();

            const doc = new DOMParser().parseFromString(
                html,
                'text/html'
            );

            ['tabelSiswa', 'ringkasan'].forEach(id => {
                const baru = doc.getElementById(id);

                if (baru) {
                    $(id).innerHTML = baru.innerHTML;
                }
            });

            terapkanFilter();

        } catch (error) {
            console.error('Auto refresh gagal:', error);
        }

    }, 10000);


    @if ($aktif)

    /* =====================================
       QR CODE OTOMATIS BERGANTI
    ===================================== */

    const tokenUrl = @json(route('guru.sesi.qr-token', $sesi->id));

    let qr = null;
    let berakhirPada = 0;
    let totalDetik = {{ $interval }};
    let memuat = false;

    async function muatQr() {

        if (memuat) return;

        memuat = true;

        try {

            const res = await fetch(tokenUrl, {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            if (res.status === 410) {
                location.reload();
                return;
            }

            if (!res.ok) {
                throw new Error('Gagal mengambil token QR');
            }

            const d = await res.json();

            if (!qr) {

                qr = new QRCode($('qrcode'), {
                    text: d.url,
                    width: 240,
                    height: 240,
                    correctLevel: QRCode.CorrectLevel.M
                });

            } else {

                qr.makeCode(d.url);

            }

            totalDetik = {{ $interval }};

            berakhirPada = Date.now() + (d.expires_in * 1000);

            $('qrStatus').textContent = 'QR aktif';

        } catch (error) {

            console.error('QR Code error:', error);

            $('qrStatus').textContent =
                'Gagal memuat QR, mencoba lagi…';

            berakhirPada = Date.now() + 3000;

        } finally {

            memuat = false;

        }
    }

    setInterval(function() {

        const sisa = Math.max(
            0,
            (berakhirPada - Date.now()) / 1000
        );

        $('qrBar').style.width =
            Math.min(100, (sisa / totalDetik) * 100) + '%';

        $('qrMeter').classList.toggle('low', sisa < 5);

        if (qr) {
            $('qrStatus').textContent =
                'QR berganti dalam ' + Math.ceil(sisa) + ' detik';
        }

        if (sisa <= 0) {
            muatQr();
        }

    }, 250);

    muatQr();

    @endif

</script>

@endpush
