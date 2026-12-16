<?php

namespace App\Models;

class QrToken
{
    // Lama satu QR berlaku (detik). Bisa diubah lewat config('absensi.qr_interval')
    public static function interval(): int
    {
        return max(15, (int) config('absensi.qr_interval', 60));
    }

    // Dipakai GuruController: buat token untuk satu sesi di interval saat ini
    public static function make(int $sesiId): string
    {
        $window  = intdiv(time(), self::interval());
        $payload = $sesiId . '.' . $window;

        return rtrim(strtr(base64_encode($payload), '+/', '-_'), '=') . '.' . self::sign($payload);
    }

    // Dipakai sisi siswa: kembalikan id sesi kalau token sah, selain itu null.
    // Token sah untuk interval saat ini dan satu interval sebelumnya (toleransi delay scan).
    public static function resolve(string $token): ?int
    {
        $bagian = explode('.', $token);
        if (count($bagian) !== 2) {
            return null;
        }

        $payload = base64_decode(strtr($bagian[0], '-_', '+/'), true);
        if ($payload === false || ! preg_match('/^(\d+)\.(\d+)$/', $payload, $m)) {
            return null;
        }

        if (! hash_equals(self::sign($payload), $bagian[1])) {
            return null;
        }

        $sekarang = intdiv(time(), self::interval());
        $window   = (int) $m[2];

        if ($window > $sekarang || $window < $sekarang - 1) {
            return null;
        }

        return (int) $m[1];
    }

    private static function sign(string $payload): string
    {
        return substr(hash_hmac('sha256', $payload, (string) config('app.key')), 0, 20);
    }
}