<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\{Config, Database as DB, Logger, View};

final class EmailService
{
    public static function isTransportConfigured(): bool
    {
        return SettingsService::get('mail_driver', 'log') === 'php_mail' && function_exists('mail');
    }

    /** Wrap body HTML in the shared email layout. */
    public static function compose(string $heading, string $bodyHtml, ?array $button = null): string
    {
        return View::capture('emails/layout', [
            'heading' => $heading, 'body' => $bodyHtml, 'button' => $button,
            'business' => SettingsService::get('business_name', Config::get('app.name')),
            'supportEmail' => SettingsService::get('support_email'), 'supportPhone' => SettingsService::get('support_phone'),
        ]);
    }

    /**
     * Send one email. When $refKey is given it is claimed in email_logs first,
     * so the same notification is never sent twice (FR-NOT-06).
     * @param array<int,string> $attachments absolute file paths
     */
    public static function send(?int $userId, string $to, string $type, string $subject, string $html, ?string $refKey = null, array $attachments = [], ?string $driver = null, ?string $replyTo = null, ?string $plainTextBody = null): bool
    {
        return self::sendToMany($userId, [$to], $type, $subject, $html, $refKey, $attachments, $driver, $replyTo, $plainTextBody);
    }

    /** @param array<int,string> $recipients */
    public static function sendToMany(?int $userId, array $recipients, string $type, string $subject, string $html, ?string $refKey = null, array $attachments = [], ?string $driver = null, ?string $replyTo = null, ?string $plainTextBody = null): bool
    {
        if ($recipients === []) {
            throw new \InvalidArgumentException('At least one email recipient is required.');
        }
        foreach ($recipients as $recipient) {
            if (!is_string($recipient) || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
                throw new \InvalidArgumentException('An email recipient address is invalid.');
            }
        }
        if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('The reply-to email address is invalid.');
        }
        $recipients = array_values(array_unique($recipients));

        $logId = null;
        try {
            $logId = DB::insert('INSERT INTO email_logs (user_id, type, ref_key, subject, status) VALUES (?,?,?,?,?)', [$userId, $type, $refKey, mb_substr($subject, 0, 255), 'sent']);
        } catch (\PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) { return false; } // already sent
            Logger::error('email log insert failed: ' . $e->getMessage());
        }

        $ok = false; $err = null;
        try { $ok = self::deliver($recipients, $subject, $html, $attachments, $driver, $replyTo, $plainTextBody); }
        catch (\Throwable $e) { $err = $e->getMessage(); Logger::error('email delivery failed', ['recipients' => $recipients, 'error' => $err]); }

        if (!$ok && $logId) {
            // Release the dedupe key so the next cron run can retry.
            DB::run("UPDATE email_logs SET status='failed', error=?, ref_key=NULL WHERE id=?", [mb_substr((string) $err, 0, 255), $logId]);
        }
        return $ok;
    }

    private static function deliver(array $recipients, string $subject, string $html, array $attachments, ?string $driver = null, ?string $replyTo = null, ?string $plainTextBody = null): bool
    {
        $driver ??= SettingsService::get('mail_driver', 'log');
        if ($driver === 'log') {
            preg_match_all('/href="([^"]+)"/i', $html, $links);
            $line = '[' . date('Y-m-d H:i:s') . '] TO: ' . implode(', ', $recipients) . " | SUBJECT: {$subject} | ATTACH: " . implode(',', array_map('basename', $attachments)) . "\n"
                . trim(strip_tags(preg_replace('/<(br|\/p|\/h\d|\/tr)>/i', "\n", $html) ?? $html)) . "\nLINKS: " . implode(' ', array_map('html_entity_decode', $links[1])) . "\n" . str_repeat('-', 60) . "\n";
            file_put_contents(BASE_PATH . '/storage/logs/mail.log', $line, FILE_APPEND | LOCK_EX);
            return true;
        }
        if ($driver !== 'php_mail') {
            throw new \RuntimeException('The configured email delivery method is not supported.');
        }
        if (!function_exists('mail')) {
            throw new \RuntimeException('PHP mail() is unavailable on this server.');
        }

        $from = SettingsService::get('mail_from', 'no-reply@example.com');
        if (filter_var($from, FILTER_VALIDATE_EMAIL) === false) {
            throw new \RuntimeException('The configured sender email address is invalid.');
        }
        $fromName = str_replace(["\r", "\n"], ' ', SettingsService::get('mail_from_name', 'Subscription Store'));
        $subject = str_replace(["\r", "\n"], ' ', $subject);
        $boundaryMixed = '=_sms_mixed_' . bin2hex(random_bytes(16));
        $boundaryAlternative = '=_sms_alt_' . bin2hex(random_bytes(16));
        $plainText = $plainTextBody === null
            ? trim(strip_tags(preg_replace('/<(br|\/p|\/h\d|\/tr)>/i', "\n", $html) ?? $html))
            : trim($plainTextBody);
        $body = "--{$boundaryAlternative}\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($plainText))
            . "--{$boundaryAlternative}\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($html))
            . "--{$boundaryAlternative}--\r\n";

        $headers = [
            'MIME-Version: 1.0',
            'From: ' . mb_encode_mimeheader($fromName, 'UTF-8', 'B', "\r\n") . ' <' . $from . '>',
        ];
        if ($replyTo !== null) {
            $headers[] = 'Reply-To: ' . $replyTo;
        }
        if ($attachments === []) {
            $headers[] = 'Content-Type: multipart/alternative; boundary="' . $boundaryAlternative . '"';
        } else {
            $mixedBody = "--{$boundaryMixed}\r\n"
                . "Content-Type: multipart/alternative; boundary=\"{$boundaryAlternative}\"\r\n\r\n"
                . $body;
            foreach ($attachments as $path) {
                if (!is_file($path)) { throw new \RuntimeException('An email attachment is missing.'); }
                $contents = file_get_contents($path);
                if (!is_string($contents)) { throw new \RuntimeException('Could not read an email attachment.'); }
                $name = str_replace(["\r", "\n", '"'], '', basename($path));
                $mime = function_exists('mime_content_type') ? mime_content_type($path) : false;
                $mixedBody .= "--{$boundaryMixed}\r\n"
                    . 'Content-Type: ' . (is_string($mime) ? $mime : 'application/octet-stream') . '; name="' . $name . "\"\r\n"
                    . 'Content-Disposition: attachment; filename="' . $name . "\"\r\n"
                    . "Content-Transfer-Encoding: base64\r\n\r\n"
                    . chunk_split(base64_encode($contents));
            }
            $body = $mixedBody . "--{$boundaryMixed}--\r\n";
            $headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundaryMixed . '"';
        }
        $sent = mail(implode(', ', $recipients), mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n"), $body, implode("\r\n", $headers));
        if (!$sent) {
            throw new \RuntimeException('PHP mail() did not accept the message for delivery.');
        }
        return true;
    }
}
