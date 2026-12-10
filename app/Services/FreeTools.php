<?php
declare(strict_types=1);
namespace App\Services;

final class FreeTools
{
    public const PAGES = [
        'dns-lookup' => ['DNS Lookup Tool', 'Look up public DNS records including A, AAAA, MX, TXT and CNAME using a public DNS resolver.'],
        'ssl-checker' => ['SSL Certificate Checker', 'Check the validity and expiry of a public HTTPS certificate.'],
        'meta-tag-checker' => ['SEO Meta Tag Checker', 'Paste HTML source to inspect the title, description, canonical URL and robots directives locally.'],
        'json-formatter' => ['JSON Formatter', 'Format and validate JSON directly in your browser without uploading your data.'],
    ];
    public static function certificate(string $host): array
    {
        $host = strtolower(trim($host));
        if (strlen($host) > 253 || !preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/D', $host)) {
            return ['error' => 'Enter a public domain name without a URL or port.'];
        }
        // Resolve once and connect only to a validated public IPv4 address.
        $ip = gethostbyname($host);
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) {
            return ['error' => 'No supported public IPv4 address found.'];
        }
        $context = stream_context_create(['ssl' => ['peer_name' => $host, 'SNI_enabled' => true, 'verify_peer' => true, 'verify_peer_name' => true, 'capture_peer_cert' => true]]);
        $socket = @stream_socket_client('tls://' . $ip . ':443', $errno, $error, 4, STREAM_CLIENT_CONNECT, $context);
        if (!$socket) return ['error' => 'Unable to establish a trusted TLS connection. The certificate may be invalid or the server unavailable.'];
        $cert = stream_context_get_params($socket)['options']['ssl']['peer_certificate'] ?? null;
        fclose($socket);
        $info = $cert ? openssl_x509_parse($cert) : false;
        if (!$info) return ['error' => 'Certificate details unavailable.'];
        return ['domain' => $host, 'valid_from_utc' => gmdate('Y-m-d H:i:s', $info['validFrom_time_t']), 'expires_utc' => gmdate('Y-m-d H:i:s', $info['validTo_time_t']), 'issuer' => $info['issuer']['CN'] ?? 'Unknown', 'trusted' => true];
    }
}
