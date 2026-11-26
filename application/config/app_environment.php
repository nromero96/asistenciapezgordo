<?php

function asistencia_env(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value !== false) {
        return $value;
    }

    static $settings;
    if ($settings === null) {
        $file = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
        $settings = is_file($file) ? (@parse_ini_file($file, false, INI_SCANNER_RAW) ?: []) : [];
    }

    return $settings[$key] ?? $default;
}
