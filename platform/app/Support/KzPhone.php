<?php

namespace App\Support;

final class KzPhone
{
    public static function digitsOnly(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }

    /**
     * Normalize to 11 digits starting with 7 (KZ/RU mobile), or empty if too short.
     */
    public static function normalizeDigits(string $value): string
    {
        $digits = self::digitsOnly($value);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '8')) {
            $digits = '7'.substr($digits, 1);
        }

        if (! str_starts_with($digits, '7')) {
            $digits = '7'.$digits;
        }

        return substr($digits, 0, 11);
    }

    public static function isComplete(string $value): bool
    {
        return strlen(self::normalizeDigits($value)) === 11;
    }

    public static function format(string $value): string
    {
        $digits = self::normalizeDigits($value);

        if (strlen($digits) < 4) {
            return '+7 ('.substr($digits, 1);
        }

        $local = substr($digits, 1);

        return sprintf(
            '+7 (%s) %s-%s-%s',
            substr($local, 0, 3),
            substr($local, 3, 3),
            substr($local, 5, 2),
            substr($local, 7, 2)
        );
    }
}
