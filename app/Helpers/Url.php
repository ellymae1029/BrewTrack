<?php

namespace App\Helpers;

class Url
{
    public static function basePath(): string
    {
        return trim($_ENV['APP_BASE_PATH'] ?? 'BrewTrack', '/');
    }

    public static function to(string $path = ''): string
    {
        $base = self::basePath();
        $path = ltrim($path, '/');

        if ($base === '') {
            return $path === '' ? '/' : '/' . $path;
        }

        return $path === '' ? '/' . $base : '/' . $base . '/' . $path;
    }

    public static function asset(string $path): string
    {
        return self::to('public/' . ltrim($path, '/'));
    }
}
