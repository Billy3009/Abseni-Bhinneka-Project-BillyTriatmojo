<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\JadwalPelajaran;
use App\Models\SesiAbsensi;
use Illuminate\Support\Str;

class SesiAbsensiController extends Controller
{
    /**
     * Guru memulai sesi absensi.
     */
    public function mulai(JadwalPelajaran $jadwal)
    {
        $user = auth()->user();

        // Hanya guru yang boleh memulai absensi
        // untuk jadwal miliknya sendiri.
        abort_unless(
            $user->role === 'guru' &&
            (int) $jadwal->guru_id === (int) $user->id,
            403,
            'Kamu tidak berhak membuka sesi ini.'
        );

        // Guru wajib sudah absen kehadiran (selfie + lokasi) hari ini.
        $sudahAbsen = AbsensiGuru::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->exists();

        if (! $sudahAbsen) {
            return redirect()
                ->route('guru.absen-diri')
                ->with('error', 'Absen kehadiran dulu sebelum memulai sesi mengajar.');
        }

        // Tutup sesi aktif sebelumnya untuk jadwal ini.
        SesiAbsensi::where('jadwal_pelajaran_id', $jadwal->id)
            ->where('status', 'aktif')
            ->update(['status' => 'ditutup']);

        SesiAbsensi::create([
            'jadwal_pelajaran_id' => $jadwal->id,
            'token_qr'            => Str::random(64),
            'mulai_at'            => now(),
            'berakhir_at'         => now()->addMinutes(90),
            'status'              => 'aktif',
        ]);

        return redirect()
            ->route('guru.dashboard')
            ->with('success', 'Sesi absensi berhasil dimulai. QR tampil di bagian atas dashboard.');
    }

    /**
     * Guru menutup sesi absensi.
     */
    public function tutup(SesiAbsensi $sesi)
    {
        $user = auth()->user();

        abort_unless(
            $user->role === 'guru' &&
            (int) $sesi->jadwalPelajaran->guru_id === (int) $user->id,
            403,
            'Kamu tidak berhak menutup sesi ini.'
        );

        $sesi->update([
            'status' => 'ditutup',
        ]);

        return redirect()
            ->route('guru.dashboard')
            ->with('success', 'Sesi absensi berhasil ditutup.');
    }

    /**
     * QR sekarang tampil langsung di dashboard guru,
     * jadi link lama diarahkan ke sana.
     */
    public function qr(SesiAbsensi $sesi)
    {
        return redirect()->route('guru.dashboard');
    }
}