<?php
declare(strict_types=1);
/**
 * Daily (e.g. 00:10):  10 0 * * * /usr/bin/php /path/to/cron/expire_subscriptions.php
 * Moves active -> grace -> expired and sends the matching notices.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/app/bootstrap.php';

$r = App\Services\SubscriptionService::runStatusUpdates();
App\Core\Logger::info('cron expire_subscriptions', $r);
echo "moved to grace: {$r['grace']}, expired: {$r['expired']}\n";
