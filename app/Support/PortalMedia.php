<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PortalMedia
{
    private const UPLOAD_PREFIX = 'maritime-courses/';

    public const NEWS_PREFIX = 'news/';

    public const FACILITY_PREFIX = 'facilities/';

    public const RECTOR_PREFIX = 'rector/';

    private const LEGACY_PREFIX = 'images/';

    public static function disk(): string
    {
        $default = (string) config('filesystems.default');

        return $default === 'local' ? 'public' : $default;
    }

    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, self::LEGACY_PREFIX)) {
            return asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }

    public static function storeImage(UploadedFile $file, string $prefix = self::UPLOAD_PREFIX): string
    {
        $path = $file->store($prefix, self::disk());

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan gambar.');
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path !== null && Str::startsWith($path, [self::UPLOAD_PREFIX, self::NEWS_PREFIX, self::FACILITY_PREFIX, self::RECTOR_PREFIX])) {
            Storage::disk(self::disk())->delete($path);
        }
    }
}
