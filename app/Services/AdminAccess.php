<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Core\Exceptions\HttpException;
use App\Core\Request;

final class AdminAccess
{
    public static function assertLocal(Request $request): void
    {
        if (!Config::bool('admin.local_only', true)) return;
        $host = strtolower(trim((string) $request->server('HTTP_HOST', '')));
        $host = (string) preg_replace('/:\\d+$/', '', $host);
        if (!in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {
            throw new HttpException(404, 'Page not found.');
        }
    }
}
