<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Core\Paths;
use RuntimeException;

/** Selectable article image storage for local development or production R2. */
final class ArticleImageStorage
{
    /** @return array{key:string,url:string} */
    public static function upload(string $filePath, string $contentType, string $extension): array
    {
        if (Config::string('articles.image_storage', 'r2') !== 'local') {
            return CloudflareR2::upload($filePath, $contentType, $extension);
        }

        $directory = Paths::public() . '/uploads/articles';
        if (!Paths::ensureWritable($directory)) {
            throw new RuntimeException('Local article image folder is not writable.');
        }

        $name = bin2hex(random_bytes(18)) . '.' . $extension;
        if (!@copy($filePath, $directory . '/' . $name)) {
            throw new RuntimeException('The image could not be saved to local storage.');
        }

        $key = 'local/articles/' . $name;
        $baseUrl = rtrim(Config::string('app.url'), '/');
        return ['key' => $key, 'url' => $baseUrl . '/uploads/articles/' . rawurlencode($name)];
    }

    public static function delete(string $key): void
    {
        if ($key === '') {
            return;
        }

        if (str_starts_with($key, 'local/articles/')) {
            $name = substr($key, strlen('local/articles/'));
            if ($name === '' || basename($name) !== $name || !preg_match('/^[a-f0-9]{36}\.(jpg|png|webp|gif)$/', $name)) {
                return;
            }
            $path = Paths::public() . '/uploads/articles/' . $name;
            if (is_file($path)) {
                @unlink($path);
            }
            return;
        }

        CloudflareR2::delete($key);
    }
}
