<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Storage;

class JsonRepository
{
    private string $disk = 'local';

    public function getAll(string $file): array
    {
        $path = "data/{$file}";
        if (!Storage::disk($this->disk)->exists($path)) {
            return [];
        }

        $fullPath = Storage::disk($this->disk)->path($path);
        $content = '';

        $handle = fopen($fullPath, 'r');
        if (flock($handle, LOCK_SH)) {
            $content = stream_get_contents($handle);
            flock($handle, LOCK_UN);
        }
        fclose($handle);

        return json_decode($content, true) ?: [];
    }

    public function save(string $file, array $data): void
    {
        $path = "data/{$file}";
        $directory = dirname($path);

        Storage::disk($this->disk)->makeDirectory($directory);
        $fullPath = Storage::disk($this->disk)->path($path);

        $handle = fopen($fullPath, 'c');
        if (flock($handle, LOCK_EX)) {
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, json_encode($data, JSON_PRETTY_PRINT));
            flock($handle, LOCK_UN);
        }
        fclose($handle);
    }
}