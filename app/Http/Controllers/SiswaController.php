<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\SesiAbsensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    private const HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    // Aturan kelas sama dengan daftar siswa di GuruController:
    // kelas harus sama, dan jenjang sama (atau jadwal tidak mewajibkan jenjang)
    private function filterKelas($query, $siswa)
    {
        return $query
            ->where('kelas', $siswa->kelas)
            ->where(fn ($w) => $w->whereNull('jenjang')->orWhere('jenjang', $siswa->jenjang));
    }

    private function ringkasan(int $userId): array
    {
        $hitung = DB::table('absensi_murids')
            ->where('siswa_id', $userId)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'hadir' => (int) ($hitung['hadir'] ?? 0),
            'izin'  => (int) ($hitung['izin'] ?? 0),
            'sakit' => (int) ($hitung['sakit'] ?? 0),
            'alpa'  => (int) ($hitung['alpa'] ?? 0),
        ];
    }

    // Data sesi (mapel, kelas) untuk daftar absen, dicari lewat Eloquent supaya tidak bergantung nama tabel
    private function sesiMap(array $rows)
    {
        $ids = collect($rows)->pluck('sesi_absensi_id')->unique()->values();

        return SesiAbsensi::with('jadwalPelajaran.mataPelajaran')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');
    }

    public function dashboard()
    {
        $siswa   = Auth::user();
        $hariIni = self::HARI[now()->dayOfWeekIso];

        $jadwalHariIni = collect();
        $sesiAktif     = collect();
        $sudahAbsen    = collect();

        if ($siswa->kelas) {
            $jadwalHariIni = $this->filterKelas(JadwalPelajaran::with('mataPelajaran'), $siswa)
                ->whereRaw('LOWER(hari) = ?', [strtolower($hariIni)])
                ->orderBy('jam_mulai')
                ->get();

            $sesiAktif = SesiAbsensi::with('jadwalPelajaran.mataPelajaran')
                ->where('status', 'aktif')
                ->where('berakhir_at', '>', now())
                ->whereHas('jadwalPelajaran', fn ($q) => $this->filterKelas($q, $siswa))
                ->orderByDesc('mulai_at')
                ->get();

            $sudahAbsen = DB::table('absensi_murids')
                ->where('siswa_id', $siswa->id)
                ->whereIn('sesi_absensi_id', $sesiAktif->pluck('id'))
                ->pluck('status', 'sesi_absensi_id');
        }

        $ringkasan = $this->ringkasan($siswa->id);

        $terakhir = DB::table('absensi_murids')
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $sesiMap = $this->sesiMap($terakhir->all());

        return view('siswa.dashboard', compact(
            'siswa', 'hariIni', 'jadwalHariIni', 'sesiAktif', 'sudahAbsen', 'ringkasan', 'terakhir', 'sesiMap'
        ));
    }

    
public function riwayat()
{
    $siswa = Auth::user();

    $absen = DB::table('absensi_murids')
        ->where('siswa_id', $siswa->id)
        ->orderByRaw('COALESCE(waktu_absen, created_at) DESC')
        ->paginate(15);

    $sesiMap = $this->sesiMap($absen->items());
    $ringkasan = $this->ringkasan($siswa->id);

    return view('siswa.riwayat', compact(
        'siswa',
        'absen',
        'sesiMap',
        'ringkasan'
    ));
}


    public function scan()
    {
        return view('siswa.scan');
    }
}