<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\{Database as DB, Logger, View};

final class InvoiceService
{
    /** Next sequential number per Indian financial year (Apr-Mar), e.g. INV-2627-00001. Call inside a transaction. */
    public static function nextNumber(?\DateTimeImmutable $now = null): string
    {
        $now ??= new \DateTimeImmutable();
        $y = (int) $now->format('Y'); $m = (int) $now->format('n');
        $start = $m >= 4 ? $y : $y - 1;
        $fy = sprintf('%02d%02d', $start % 100, ($start + 1) % 100);
        $key = 'invoice_seq_' . $fy;
        DB::run('INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)', [$key, '0']);
        $seq = (int) DB::value('SELECT setting_value FROM settings WHERE setting_key = ? FOR UPDATE', [$key]) + 1;
        DB::run('UPDATE settings SET setting_value = ? WHERE setting_key = ?', [(string) $seq, $key]);
        return sprintf('INV-%s-%05d', $fy, $seq);
    }

    /** Creates the invoice row from the order's frozen snapshot (FR-SET-03). Call inside the payment transaction. */
    public static function createForOrder(array $order, ?string $paymentRef): int
    {
        $existing = DB::value('SELECT id FROM invoices WHERE order_id = ?', [$order['id']]);
        if ($existing) { return (int) $existing; }

        $s = json_decode((string) $order['snapshot'], true) ?: [];
        $c = $s['customer'] ?? [];
        $addr = implode(', ', array_filter([$c['address'] ?? null, $c['city'] ?? null, $c['state_name'] ?? null, $c['postal_code'] ?? null]));
        return DB::insert(
            'INSERT INTO invoices (invoice_no, order_id, user_id, business_name, business_address, business_gst_no, sac_code,
                customer_name, customer_address, customer_gst_no, place_of_supply, gst_type, plan_name, subtotal,
                cgst_rate, cgst_amount, sgst_rate, sgst_amount, igst_rate, igst_amount, tax_amount, total, payment_ref)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [self::nextNumber(), $order['id'], $order['user_id'], $s['business_name'] ?? 'Business', $s['business_address'] ?? null,
             $s['business_gst_no'] ?? null, $s['sac_code'] ?? null, $c['name'] ?? null, $addr ?: null, $c['gst_no'] ?? null,
             $order['place_of_supply'], $order['gst_type'], $s['plan_name'] ?? null, $order['subtotal'],
             $order['cgst_rate'], $order['cgst_amount'], $order['sgst_rate'], $order['sgst_amount'], $order['igst_rate'], $order['igst_amount'],
             $order['tax_amount'], $order['amount'], $paymentRef]
        );
    }

    public static function find(int $id): ?array { return DB::one('SELECT * FROM invoices WHERE id = ?', [$id]); }

    public static function findForUser(int $id, int $userId): ?array { return DB::one('SELECT * FROM invoices WHERE id = ? AND user_id = ?', [$id, $userId]); }

    public static function html(array $inv): string
    {
        $place = DB::one('SELECT * FROM states WHERE state_code = ?', [$inv['place_of_supply']]);
        $bizState = DB::one('SELECT name FROM states WHERE state_code = ?', [substr((string) $inv['business_gst_no'], 0, 2)]);
        $order = DB::one('SELECT snapshot FROM orders WHERE id = ?', [$inv['order_id']]);
        $snapshot = json_decode((string) ($order['snapshot'] ?? ''), true);
        $customer = is_array($snapshot) && is_array($snapshot['customer'] ?? null) ? $snapshot['customer'] : [];
        $logo = null;
        $logoFile = SettingsService::get('business_logo');
        if ($logoFile && is_file(BASE_PATH . '/public/uploads/' . basename($logoFile))) {
            $p = BASE_PATH . '/public/uploads/' . basename($logoFile);
            $mime = function_exists('mime_content_type') ? mime_content_type($p) : 'image/png';
            $logo = 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($p));
        }
        return View::capture('invoice/document', [
            'inv' => $inv, 'placeName' => $place['name'] ?? null, 'sgstLabel' => !empty($place['is_ut_no_legislature']) ? 'UTGST' : 'SGST',
            'logo' => $logo, 'bizStateName' => $bizState['name'] ?? null, 'customerDetails' => $customer,
            'coupon' => is_array($snapshot['coupon'] ?? null) ? $snapshot['coupon'] : null,
            'originalPrice' => $snapshot['original_price'] ?? $inv['subtotal'],
        ]);
    }

    /** Creates a private temporary HTML invoice attachment. */
    public static function createTemporaryHtmlAttachment(array $inv): string
    {
        $directory = BASE_PATH . '/storage/tmp/invoices';
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new \RuntimeException('Could not create the private invoice attachment directory.');
        }
        if (!is_writable($directory)) {
            throw new \RuntimeException('The private invoice attachment directory is not writable.');
        }

        $realDirectory = realpath($directory);
        $temporaryPath = tempnam($directory, 'invoice-');
        if ($temporaryPath === false || $realDirectory === false || realpath(dirname($temporaryPath)) !== $realDirectory) {
            if (is_string($temporaryPath) && is_file($temporaryPath)) { @unlink($temporaryPath); }
            throw new \RuntimeException('Could not create a private invoice attachment.');
        }

        $attachmentPath = $temporaryPath . '.html';
        if (!@rename($temporaryPath, $attachmentPath)) {
            @unlink($temporaryPath);
            throw new \RuntimeException('Could not prepare the HTML invoice attachment.');
        }

        try {
            $html = self::html($inv);
            if (@file_put_contents($attachmentPath, $html, LOCK_EX) === false) {
                throw new \RuntimeException('Could not write the HTML invoice attachment.');
            }
            return $attachmentPath;
        } catch (\Throwable $e) {
            if (is_file($attachmentPath) && !@unlink($attachmentPath)) {
                Logger::error('temporary HTML invoice could not be removed after generation failure');
            }
            throw $e;
        }
    }

    public static function removeTemporaryHtmlAttachment(string $path): void
    {
        $directory = realpath(BASE_PATH . '/storage/tmp/invoices');
        $resolvedPath = realpath($path);
        if ($directory === false || $resolvedPath === false
            || !str_starts_with($resolvedPath, $directory . DIRECTORY_SEPARATOR)
            || strtolower(pathinfo($resolvedPath, PATHINFO_EXTENSION)) !== 'html') {
            Logger::error('temporary HTML invoice cleanup received an invalid path');
            return;
        }
        if (!@unlink($resolvedPath)) {
            Logger::error('temporary HTML invoice could not be removed after email attempt');
        }
    }

    /** Streams the invoice as a downloadable HTML file. */
    public static function stream(array $inv): never
    {
        $html = self::html($inv);
        $base = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($inv['invoice_no'] ?? 'invoice'));
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . ($base !== '' ? $base : 'invoice') . '.html"');
        header('Content-Length: ' . strlen($html));
        header('X-Content-Type-Options: nosniff');
        echo $html;
        exit;
    }
}
