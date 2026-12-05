<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageStorageService
{
    public function resolveImageUrl(?string $value, string $directory = 'uploads'): ?string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            return null;
        }

        if (! str_starts_with($trimmed, 'data:image/')) {
            return $trimmed;
        }

        if (! preg_match('/^data:image\/(png|jpeg|jpg|webp|gif);base64,(.+)$/i', $trimmed, $matches)) {
            return null;
        }

        $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $binary = base64_decode($matches[2], true);

        if ($binary === false || strlen($binary) > 5 * 1024 * 1024) {
            return null;
        }

        $filename = trim($directory, '/') . '/' . Str::uuid()->toString() . '.' . $ext;
        Storage::disk('public')->put($filename, $binary);

        return Storage::url($filename);
    }
}
