<?php

namespace App\Services;

// Compteurs partagés entre les processus PHP via un fichier verrouillé (suffisant pour un lab).
class Metrics
{
    private static function path(): string
    {
        return storage_path('framework/metrics.json');
    }

    public static function add(array $values): void
    {
        $file = fopen(self::path(), 'c+');
        flock($file, LOCK_EX);
        $data = json_decode(stream_get_contents($file), true) ?: [];
        foreach ($values as $key => $value) {
            $data[$key] = ($data[$key] ?? 0) + $value;
        }
        ftruncate($file, 0);
        rewind($file);
        fwrite($file, json_encode($data));
        fclose($file);
    }

    public static function render(): string
    {
        $data = is_file(self::path()) ? json_decode(file_get_contents(self::path()), true) : [];
        $out = '';
        foreach ($data ?: [] as $key => $value) {
            $out .= "$key $value\n";
        }

        return $out;
    }
}
