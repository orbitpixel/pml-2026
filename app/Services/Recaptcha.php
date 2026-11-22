<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\{Config, Logger};
use App\Services\SettingsService;

final class Recaptcha
{
    public static function enabled(): bool
    {
        return SettingsService::bool('recaptcha_enabled', true);
    }

    public static function verify(mixed $token): bool
    {
        if (!self::enabled()) {
            return true;
        }
        if (!is_string($token) || $token === '' || strlen($token) > 4096) {
            return false;
        }
        $siteKey = trim((string) Config::get('app.recaptcha_site_key', ''));
        $secret = trim((string) Config::get('app.recaptcha_secret_key', ''));
        if ($siteKey === '' || $secret === '') {
            Logger::error('reCAPTCHA verification is not configured');
            return false;
        }

        $curl = curl_init('https://www.google.com/recaptcha/api/siteverify');
        if ($curl === false) {
            Logger::error('could not initialize reCAPTCHA verification request');
            return false;
        }
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['secret' => $secret, 'response' => $token], '', '&', PHP_QUERY_RFC3986),
        ];
        if (!curl_setopt_array($curl, $options)) {
            curl_close($curl);
            Logger::error('could not configure reCAPTCHA verification request');
            return false;
        }

        $body = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);
        curl_close($curl);
        if (!is_string($body) || $status !== 200) {
            Logger::error('reCAPTCHA verification request failed', ['http_status' => $status, 'error' => $error]);
            return false;
        }

        $result = json_decode($body, true);
        if (!is_array($result) || ($result['success'] ?? false) !== true) {
            return false;
        }
        $expectedHost = strtolower((string) parse_url((string) Config::get('app.url'), PHP_URL_HOST));
        $actualHost = strtolower((string) ($result['hostname'] ?? ''));
        return $expectedHost !== ''
            && $actualHost !== ''
            && hash_equals($expectedHost, $actualHost);
    }

    public static function errorMessage(): string
    {
        if (!self::enabled()) {
            return '';
        }
        if (trim((string) Config::get('app.recaptcha_site_key', '')) === ''
            || trim((string) Config::get('app.recaptcha_secret_key', '')) === '') {
            return 'Human verification is not configured. Please contact support.';
        }
        return 'Please complete the reCAPTCHA check and try again.';
    }
}
