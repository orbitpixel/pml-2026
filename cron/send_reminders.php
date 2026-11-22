<?php
declare(strict_types=1);
/** Daily (e.g. 09:00):  0 9 * * * /usr/bin/php /path/to/cron/send_reminders.php */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/app/bootstrap.php';

$r = App\Services\NotificationService::runReminders();
App\Core\Logger::info('cron send_reminders', $r);
echo "7-day: {$r['7d']}, 1-day: {$r['1d']}, grace ending: {$r['grace_end']}\n";
