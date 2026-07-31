<?php

namespace App\Support;

class CityLocalizer
{
    public static function localize(?string $city, ?string $locale = null): string
    {
        if (blank($city)) {
            return '';
        }

        $city = trim($city);

        if (preg_match('/[\x{0400}-\x{04FF}]/u', $city)) {
            return $city;
        }

        $locale = $locale ?? app()->getLocale();
        $key = self::key($city);
        $translated = trans("cities.{$key}", [], $locale);

        return $translated !== "cities.{$key}" ? $translated : $city;
    }

    private static function key(string $city): string
    {
        return strtolower(str_replace([' ', '-'], '_', $city));
    }
}
