<?php
declare(strict_types=1);

// Konfigurasi nama & tahun aplikasi
define('APP_NAME', 'ACHIEVO');
define('APP_TAGLINE', 'Find Your Next Achievement.');
define('APP_YEAR', '2026');
function app_base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = str_replace('\\', '/', dirname($scriptName));
    if (str_ends_with($dir, '/pages')) {
        $dir = str_replace('\\', '/', dirname($dir));
    }

    $dir = rtrim($dir, '/');
    $base = ($dir === '' || $dir === '.') ? '' : $dir;
    return $base;
}
function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    $base = app_base_url();
    if ($clean === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . '/' . $clean;
}

function asset(string $path): string
{
    if (str_starts_with($path, 'data:') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return url('assets/' . ltrim($path, '/'));
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_deadline(string $dateStr): string
{
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return $dateStr;
    }
    return date('d M Y', $ts);
}
