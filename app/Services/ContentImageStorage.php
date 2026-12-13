<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ContentImageStorage
{
    public function store(UploadedFile $file, string $directory): string
    {
        $path = Storage::disk($this->disk())->putFile($directory, $file);

        if (! is_string($path)) {
            throw new RuntimeException('Gambar gagal disimpan. Periksa konfigurasi disk penyimpanan.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk($this->disk())->delete($path);
        }
    }

    private function disk(): string
    {
        return (string) config('filesystems.content_disk');
    }
}
