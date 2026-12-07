<?php
declare(strict_types=1);
/** Run every 5 minutes via cron. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/app/bootstrap.php';

$cancelled = App\Services\PaymentService::cancelMaturedRefundOrders();
App\Core\Logger::info('cron cancel_refunded_orders', ['cancelled' => $cancelled]);
echo "canceled refunded orders: {$cancelled}\n";
