<?php

namespace App\Http\Controllers;

use App\Models\SesiAbsensi;
use App\Support\QrToken;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AbsensiMuridController extends Controller
{
    private function sesiAktif(?SesiAbsensi $sesi): bool
    {
        return $sesi
            && $sesi->status === 'aktif'
            && $sesi->berakhir_at
            && Carbon::parse($sesi->berakhir_at)->isFuture();
    }

    private function jarakMeter(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $r = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return (int) round($r * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    /**
     * GET: halaman perantara. Tidak mencatat apa pun.
     * Halaman ini mengambil lokasi siswa lalu mengirim POST otomatis.
     */
    public function konfirmasi(string $token)
    {
        $sesiId = QrToken::resolve($token);
        if (! $sesiId) {
            return $this->hasil(false, 'QR sudah kedaluwarsa atau tidak valid. Scan ulang QR terbaru yang tampil di layar guru.');
        }

        $sesi = SesiAbsensi::with('jadwalPelajaran.mataPelajaran')->find($sesiId);
        if (! $this->sesiAktif($sesi)) {
            return $this->hasil(false, 'Sesi absensi ini sudah ditutup.', $sesi);
        }

        return view('siswa.konfirmasi-scan', compact('token', 'sesi'));
    }

    /**
     * POST: validasi lengkap lalu catat absen.
     */
    public function scan(Request $request, string $token)
    {
        // 1. Token harus sah (tanda tangan benar dan belum kedaluwarsa)
        $sesiId = QrToken::resolve($token);
        if (! $sesiId) {
            return $this->hasil(false, 'QR sudah kedaluwarsa atau tidak valid. Scan ulang QR terbaru yang tampil di layar guru.');
        }

        // 2. Sesi harus masih aktif
        $sesi = SesiAbsensi::with('jadwalPelajaran.mataPelajaran')->find($sesiId);
        if (! $this->sesiAktif($sesi)) {
            return $this->hasil(false, 'Sesi absensi ini sudah ditutup.', $sesi);
        }

        // 3. Siswa harus anggota kelas yang sesuai (aturan sama dengan daftar siswa di GuruController)
        $siswa = Auth::user();
        $jp    = $sesi->jadwalPelajaran;

        $anggotaKelas = $siswa->role === 'siswa'
            && $siswa->status === 'aktif'
            && (string) $siswa->kelas === (string) $jp->kelas
            && (! $jp->jenjang || (string) $siswa->jenjang === (string) $jp->jenjang);

        if (! $anggotaKelas) {
            return $this->hasil(false, 'Kamu bukan anggota kelas ini, jadi tidak bisa absen di sesi ini.', $sesi);
        }

        // 4. Cegah absen ganda
        $kunci = ['sesi_absensi_id' => $sesi->id, 'siswa_id' => $siswa->id];
        $sudah = DB::table('absensi_murids')->where($kunci)->first();

        if ($sudah) {
            return $this->hasil(true, 'Kamu sudah tercatat di sesi ini dengan status ' . strtoupper((string) $sudah->status) . '.', $sesi);
        }

        // 5. Lokasi wajib terbaca
        $cek = Validator::make($request->all(), [
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'akurasi'   => 'required|numeric|min:0',
        ]);

        if ($cek->fails()) {
            return $this->hasil(false, 'Lokasimu tidak terbaca. Izinkan akses lokasi di browser, lalu coba lagi.', $sesi, $token);
        }

        $latSekolah = config('absensi.sekolah_lat');
        $lngSekolah = config('absensi.sekolah_lng');

        if ($latSekolah === null || $lngSekolah === null) {
            return $this->hasil(false, 'Lokasi sekolah belum diatur oleh admin. Hubungi admin atau guru.', $sesi);
        }

        // 6. Akurasi GPS harus cukup baik, supaya hitungan jarak bisa dipercaya
        $akurasi    = (float) $request->akurasi;
        $akurasiMax = (float) config('absensi.akurasi_maks', 50);

        if ($akurasi > $akurasiMax) {
            return $this->hasil(false, 'Sinyal GPS kurang akurat (±' . round($akurasi) . ' m). Pindah ke dekat jendela atau area terbuka, lalu coba lagi.', $sesi, $token);
        }

        // 7. Jarak dihitung di SERVER, jangan percaya hitungan dari browser
        $jarak  = $this->jarakMeter((float) $request->latitude, (float) $request->longitude, (float) $latSekolah, (float) $lngSekolah);
        $radius = (int) config('absensi.siswa_radius_meter', 100);

        if ($jarak > $radius) {
            return $this->hasil(false, "Kamu berada {$jarak} m dari sekolah. Absen hanya bisa dilakukan di area sekolah (radius {$radius} m).", $sesi, $token);
        }

        // 8. Catat hadir (jam memakai waktu server) beserta bukti lokasi
        try {
            DB::table('absensi_murids')->insert($kunci + [
                'status'      => 'hadir',
                'waktu_absen' => now(),
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
                'akurasi'     => $akurasi,
                'jarak_meter' => $jarak,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        } catch (QueryException $e) {
            // Hanya anggap "sudah tercatat" kalau memang bentrok data ganda (kode 1062)
            if (($e->errorInfo[1] ?? null) === 1062) {
                return $this->hasil(true, 'Kamu sudah tercatat di sesi ini.', $sesi);
            }
            throw $e;
        }

        return $this->hasil(true, 'Absensi berhasil! Kamu tercatat hadir.', $sesi);
    }

    private function hasil(bool $ok, string $pesan, ?SesiAbsensi $sesi = null, ?string $token = null)
    {
        $ulangUrl = $token ? route('absensi.scan', $token) : null;

        return response()->view('siswa.hasil-scan', compact('ok', 'pesan', 'sesi', 'ulangUrl'));
    }
}