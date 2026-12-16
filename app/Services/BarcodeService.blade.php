<?php

namespace App\Services;

class BarcodeService
{
    public const WINDOW = 60; // detik

    public static function token(int $sesiId, int $offset = 0): string
    {
        $window = intdiv(time(), self::WINDOW) + $offset;

        return substr(hash_hmac('sha256', $sesiId . '|' . $window, config('app.key')), 0, 16);
    }

    // valid untuk menit ini atau menit sebelumnya (toleransi delay scan)
    public static function valid(int $sesiId, string $token): bool
    {
        return hash_equals(self::token($sesiId), $token)
            || hash_equals(self::token($sesiId, -1), $token);
    }

    public static function sisaDetik(): int
    {
        return self::WINDOW - (time() % self::WINDOW);
    }
}