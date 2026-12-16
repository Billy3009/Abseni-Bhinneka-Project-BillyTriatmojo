<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\JadwalPelajaran;
use App\Models\SesiAbsensi;
use App\Models\User;
use App\Models\QrToken;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    private const HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    // Sesi aktif = status 'aktif' dan belum melewati berakhir_at (sama seperti AdminController)
    private function sesiAktifQuery(int $guruId)
    {
        return SesiAbsensi::with('jadwalPelajaran.mataPelajaran')
            ->where('status', 'aktif')
            ->where('berakhir_at', '>', now())
            ->whereHas('jadwalPelajaran', fn ($q) => $q->where('guru_id', $guruId));
    }

    private function sesiMasihAktif(SesiAbsensi $sesi): bool
    {
        return $sesi->status === 'aktif'
            && $sesi->berakhir_at
            && Carbon::parse($sesi->berakhir_at)->isFuture();
    }

    private function milikku(SesiAbsensi $sesi): SesiAbsensi
    {
        $sesi->loadMissing('jadwalPelajaran.mataPelajaran');
        abort_unless($sesi->jadwalPelajaran && (int) $sesi->jadwalPelajaran->guru_id === (int) Auth::id(), 403);

        return $sesi;
    }

    private function daftarSiswa(SesiAbsensi $sesi)
    {
        $jp = $sesi->jadwalPelajaran;

        return User::where('role', 'siswa')
            ->where('status', 'aktif')
            ->where('kelas', $jp->kelas)
            ->when($jp->jenjang, fn ($q, $jenjang) => $q->where('jenjang', $jenjang))
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function jarakMeter(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $r = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return (int) round($r * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    /* ======================= DASHBOARD ======================= */
    public function dashboard()
    {
        $guru = Auth::user();
        $hariIni = self::HARI[now()->dayOfWeekIso];

        $jadwalList = JadwalPelajaran::with('mataPelajaran')
            ->where('guru_id', $guru->id)
            ->orderBy('jam_mulai')
            ->get();

        $jadwalHariIni = $jadwalList
            ->filter(fn ($j) => strtolower((string) $j->hari) === strtolower($hariIni))
            ->values();

        $sesiAktif = $this->sesiAktifQuery($guru->id)->orderByDesc('mulai_at')->get();
        $sesiPerJadwal = $sesiAktif->keyBy('jadwal_pelajaran_id');

        $absenHariIni = AbsensiGuru::where('user_id', $guru->id)
            ->whereDate('tanggal', today())
            ->first();

        return view('guru.dashboard', compact(
            'hariIni', 'jadwalList', 'jadwalHariIni', 'sesiAktif', 'sesiPerJadwal', 'absenHariIni'
        ));
    }

    /* ================== ABSEN KEHADIRAN GURU ================== */
    public function absenDiri()
    {
        $absenHariIni = AbsensiGuru::where('user_id', Auth::id())->whereDate('tanggal', today())->first();

        $sekolah = [
            'lat'    => config('absensi.sekolah_lat'),
            'lng'    => config('absensi.sekolah_lng'),
            'radius' => config('absensi.radius_meter'),
            'siap'   => config('absensi.sekolah_lat') !== null && config('absensi.sekolah_lng') !== null,
        ];

        return view('guru.absen-diri', compact('absenHariIni', 'sekolah'));
    }

    public function simpanAbsenDiri(Request $request)
    {
        $data = $request->validate([
            'foto'      => 'required|string',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'akurasi'   => 'nullable|numeric|min:0',
        ]);

        $guruId = Auth::id();

        if (AbsensiGuru::where('user_id', $guruId)->whereDate('tanggal', today())->exists()) {
            return back()->with('error', 'Kamu sudah absen hari ini.');
        }

        $latSekolah = config('absensi.sekolah_lat');
        $lngSekolah = config('absensi.sekolah_lng');
        if ($latSekolah === null || $lngSekolah === null) {
            return back()->with('error', 'Lokasi sekolah belum diatur. Hubungi admin.');
        }

        // Validasi jarak di SERVER (jangan percaya hitungan dari browser)
        $jarak = $this->jarakMeter((float) $data['latitude'], (float) $data['longitude'], (float) $latSekolah, (float) $lngSekolah);
        $radius = (int) config('absensi.radius_meter');

        if ($jarak > $radius) {
            return back()->with('error', "Kamu berada {$jarak} m dari sekolah. Absen hanya bisa dilakukan dalam radius {$radius} m.");
        }

        // Validasi foto: wajib JPEG base64 dari kamera, maksimal 2 MB
        $prefix = 'data:image/jpeg;base64,';
        if (!str_starts_with($data['foto'], $prefix)) {
            return back()->with('error', 'Format foto tidak valid. Ambil selfie langsung dari kamera.');
        }
        $biner = base64_decode(substr($data['foto'], strlen($prefix)), true);
        if ($biner === false || strlen($biner) > 2 * 1024 * 1024 || @getimagesizefromstring($biner) === false) {
            return back()->with('error', 'Foto tidak valid atau terlalu besar. Silakan ulangi selfie.');
        }

        $path = 'absensi-guru/' . $guruId . '-' . now()->format('Ymd-His') . '.jpg';
        Storage::disk('public')->put($path, $biner);

        // Waktu memakai jam SERVER, bukan jam HP
        $terlambat = now()->format('H:i') > config('absensi.jam_masuk_guru', '07:30');

        // Status tetap 'hadir' supaya rekap admin menghitungnya dengan benar.
        // Keterlambatan disimpan di kolom terpisah.
        $payload = [
            'user_id'     => $guruId,
            'nama_guru'   => Auth::user()->name,
            'tanggal'     => today()->toDateString(),
            'waktu'       => now()->format('H:i:s'),   // jam SERVER
            'status'      => 'hadir',                  // tetap 'hadir' supaya rekap admin menghitungnya
            'foto'        => $path,
            'latitude'    => $data['latitude'],
            'longitude'   => $data['longitude'],
            'akurasi'     => $data['akurasi'] ?? null,
            'jarak_meter' => $jarak,
            'terlambat'   => $terlambat,
            'created_at'  => now(),
            'updated_at'  => now(),
        ];
        
        DB::table((new AbsensiGuru)->getTable())->insert($payload);

        return redirect()->route('guru.absen-diri')->with('success', 'Absen kehadiran berhasil dicatat.');
    }

    /* ================== KELOLA SESI (QR + SISWA) ================== */
    public function sesiShow(SesiAbsensi $sesi)
    {
        $sesi = $this->milikku($sesi);
        $siswa = $this->daftarSiswa($sesi);

        $absen = DB::table('absensi_murids')
        ->where('sesi_absensi_id', $sesi->id)
        ->get()
        ->keyBy('siswa_id');

        $ringkasan = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'belum' => 0];
        foreach ($siswa as $s) {
            $st = $absen[$s->id]->status ?? null;
            $ringkasan[$st && isset($ringkasan[$st]) ? $st : 'belum']++;
        }

        $aktif = $this->sesiMasihAktif($sesi);
        $interval = QrToken::interval();

        return view('guru.sesi-show', compact('sesi', 'siswa', 'absen', 'ringkasan', 'aktif', 'interval'));
    }

    public function qrToken(SesiAbsensi $sesi)
    {
        $this->milikku($sesi);

        if (!$this->sesiMasihAktif($sesi)) {
            return response()->json(['message' => 'Sesi sudah ditutup'], 410);
        }

        $iv = QrToken::interval();

        return response()
            ->json([
                'url'        => route('absensi.scan', ['token' => QrToken::make($sesi->id)]),
                'expires_in' => $iv - (time() % $iv),
            ])
            ->header('Cache-Control', 'no-store');
    }

    
public function koreksi(Request $request, SesiAbsensi $sesi)
{
    $sesi = $this->milikku($sesi);

    $data = $request->validate([
        'user_id' => 'required|integer',
        'status' => 'required|in:hadir,izin,sakit,alpa',
        'keterangan' => 'required|string|max:255',
    ]);


    abort_unless(
        $this->daftarSiswa($sesi)->contains('id', (int) $data['user_id']),
        422,
        'Siswa bukan dari kelas ini.'
    );

    $kondisi = [
        'sesi_absensi_id' => $sesi->id,
        'siswa_id' => (int) $data['user_id'],
    ];

    $sudahAda = DB::table('absensi_murids')
        ->where($kondisi)
        ->exists();

    $payload = [
        'status' => $data['status'],
        'keterangan' => $data['keterangan'],
        'waktu_absen' => now(),
        'updated_at' => now(),
    ];

    if (!$sudahAda) {
        $payload['created_at'] = now();
    }

    DB::table('absensi_murids')->updateOrInsert(
        $kondisi,
        $payload
    );

    return back()->with(
        'success',
        'Status dan keterangan absensi siswa berhasil diperbarui.'
    );
}


    public function tandaiAlpa(SesiAbsensi $sesi)
{
    $sesi = $this->milikku($sesi);

    $sudah = DB::table('absensi_murids')
        ->where('sesi_absensi_id', $sesi->id)
        ->pluck('siswa_id')
        ->all();

    $belum = $this->daftarSiswa($sesi)
        ->reject(fn ($s) => in_array($s->id, $sudah));

    foreach ($belum as $s) {
        DB::table('absensi_murids')->insert([
            'sesi_absensi_id' => $sesi->id,
            'siswa_id' => $s->id,
            'status' => 'alpa',
            'waktu_absen' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return back()->with(
        'success',
        $belum->count() . ' siswa yang belum absen ditandai alpa.'
    );
}

    /* ======================= RIWAYAT ======================= */
    public function riwayat()
    {
        $guruId = Auth::id();

        $absenSaya = AbsensiGuru::where('user_id', $guruId)
            ->orderByDesc('tanggal')
            ->paginate(10, ['*'], 'absen_page');

        $sesi = SesiAbsensi::with('jadwalPelajaran.mataPelajaran')
            ->whereHas('jadwalPelajaran', fn ($q) => $q->where('guru_id', $guruId))
            ->orderByDesc('mulai_at')
            ->paginate(10, ['*'], 'sesi_page');

        $hitung = DB::table('absensi_murids')
            ->whereIn('sesi_absensi_id', $sesi->pluck('id'))
            ->select('sesi_absensi_id', 'status', DB::raw('COUNT(*) as total'))
            ->groupBy('sesi_absensi_id', 'status')
            ->get()
            ->groupBy('sesi_absensi_id')
            ->map(fn ($rows) => $rows->pluck('total', 'status'));

        return view('guru.riwayat', compact('absenSaya', 'sesi', 'hitung'));
    }
}