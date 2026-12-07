<?php
declare(strict_types=1);
/** Hourly:  5 * * * * /usr/bin/php /path/to/cron/cancel_pending_orders.php */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/app/bootstrap.php';

$n = App\Services\SubscriptionService::cancelStaleOrders();
App\Core\Logger::info('cron cancel_pending_orders', ['cancelled' => $n]);
echo "cancelled pending orders: {$n}\n";
