<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\{Database as DB, Request};

final class ActivityLog
{
    public static function log(?int $userId, string $action): void
    {
        try {
            DB::run('INSERT INTO activity_logs (user_id, action, ip_address) VALUES (?, ?, ?)', [$userId, mb_substr($action, 0, 255), Request::ip()]);
        } catch (\Throwable $e) { \App\Core\Logger::error('activity log failed: ' . $e->getMessage()); }
    }
}
