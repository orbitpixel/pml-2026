<?php
declare(strict_types=1);
namespace App\Gateways;

use App\Core\{Config, Logger};
use App\Services\TaxService;

final class CashfreeGateway implements PaymentGatewayInterface
{
    private array $cfg;

    public function __construct(?array $config = null)
    {
        $this->cfg = $config ?? Config::get('gateway.cashfree');
        if (!in_array($this->cfg['environment'] ?? '', ['sandbox', 'production'], true)) {
            throw new \InvalidArgumentException('CASHFREE_ENV must be sandbox or production.');
        }
    }

    public function name(): string { return 'cashfree'; }

    public function isMock(): bool
    {
        return !empty($this->cfg['mock']) && Config::get('app.env') !== 'production';
    }

    public function isConfigured(): bool
    {
        return $this->isMock() || (($this->cfg['client_id'] ?? '') !== '' && ($this->cfg['client_secret'] ?? '') !== '');
    }

    public function createOrder(array $order, array $user): array
    {
        if ($this->isMock()) { return ['gateway_order_id' => 'order_mock_' . bin2hex(random_bytes(6))]; }
        $this->requireCredentials();

        $orderNo = (string) $order['order_no'];
        $cashfreeOrderId = 'sms_' . bin2hex(random_bytes(16));
        $snapshot = json_decode((string) ($order['snapshot'] ?? ''), true);
        $customer = is_array($snapshot) && is_array($snapshot['customer'] ?? null) ? $snapshot['customer'] : [];
        $phone = preg_replace('/\D+/', '', (string) ($customer['phone'] ?? $user['phone'])) ?? '';
        if (strlen($phone) === 12 && str_starts_with($phone, '91')) { $phone = substr($phone, 2); }
        if (!preg_match('/\A[0-9]{10}\z/', $phone)) {
            throw new \RuntimeException('Cashfree requires a valid 10-digit Indian mobile number.');
        }
        $payload = [
            'order_id' => $cashfreeOrderId,
            'order_amount' => (float) $order['amount'],
            'order_currency' => 'INR',
            'customer_details' => [
                'customer_id' => 'user_' . (string) $order['user_id'],
                'customer_name' => (string) ($customer['name'] ?? $user['name']),
                'customer_email' => (string) ($customer['email'] ?? $user['email']),
                'customer_phone' => $phone,
            ],
            'order_meta' => [
                'return_url' => url('/payment/callback/cashfree?order_id={order_id}'),
                'notify_url' => url('/webhook/cashfree'),
            ],
        ];
        $response = $this->apiRequest('POST', '/orders', $payload, hash('sha256', $orderNo));
        if (($response['order_id'] ?? null) !== $cashfreeOrderId || empty($response['payment_session_id'])) {
            Logger::error('Cashfree create order returned an incomplete response', ['http' => 200]);
            throw new \RuntimeException('Could not start the payment. Please try again.');
        }
        return ['gateway_order_id' => $cashfreeOrderId, 'gateway_session_id' => (string) $response['payment_session_id']];
    }

    public function checkoutData(array $order, array $user): array
    {
        return [
            'payment_session_id' => (string) ($order['gateway_session_id'] ?? ''),
            'mode' => $this->cfg['environment'],
            'mock' => $this->isMock(),
        ];
    }

    public function resultAccessToken(string $orderNo): string
    {
        $this->requireCredentials();
        return hash_hmac('sha256', 'payment-result:' . $orderNo, $this->cfg['client_secret']);
    }

    public function verifyResultAccess(string $orderNo, string $token): bool
    {
        return ($this->cfg['client_secret'] ?? '') !== ''
            && preg_match('/\A[a-f0-9]{64}\z/', $token) === 1
            && hash_equals($this->resultAccessToken($orderNo), $token);
    }

    public function verifyPayment(array $payload): array
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        if ($orderId === '' || !preg_match('/\A[A-Za-z0-9_-]{3,45}\z/', $orderId)) {
            return $this->result(false, 'ignored', null, null, null, [], 'Missing Cashfree order ID');
        }
        if ($this->isMock()) {
            return $this->result(false, 'ignored', $orderId, null, null, [], 'Mock orders do not use the Cashfree return endpoint');
        }
        $this->requireCredentials();

        $providerOrder = $this->apiRequest('GET', '/orders/' . rawurlencode($orderId));
        if (($providerOrder['order_id'] ?? null) !== $orderId) {
            return $this->result(false, 'ignored', $orderId, null, null, [], 'Cashfree order ID mismatch');
        }

        $payments = $this->apiRequest('GET', '/orders/' . rawurlencode($orderId) . '/payments');
        if (isset($payments['payments']) && is_array($payments['payments'])) { $payments = $payments['payments']; }
        elseif (isset($payments['data']) && is_array($payments['data'])) { $payments = $payments['data']; }
        elseif (isset($payments['payment_status'])) { $payments = [$payments]; }
        if (!array_is_list($payments)) {
            throw new \RuntimeException('Cashfree returned an unexpected payment status response.');
        }
        foreach ($payments as $payment) {
            if (!is_array($payment) || ($payment['payment_status'] ?? '') !== 'SUCCESS' || empty($payment['cf_payment_id'])) { continue; }
            return $this->result(true, 'success', $orderId, (string) ($payment['cf_payment_id'] ?? ''),
                isset($payment['payment_amount']) ? TaxService::paise((string) $payment['payment_amount']) : null,
                ['order' => $providerOrder, 'payment' => $payment, 'source' => 'return'], 'Payment verified');
        }
        foreach ($payments as $payment) {
            if (!is_array($payment) || ($payment['payment_status'] ?? '') !== 'FAILED') { continue; }
            return $this->result(true, 'failed', $orderId, isset($payment['cf_payment_id']) ? (string) $payment['cf_payment_id'] : null,
                isset($payment['payment_amount']) ? TaxService::paise((string) $payment['payment_amount']) : null,
                ['order' => $providerOrder, 'payment' => $payment, 'source' => 'return'], 'Payment failed');
        }
        return $this->result(true, 'ignored', $orderId, null, null, ['order' => $providerOrder, 'source' => 'return'], 'Payment is not complete yet');
    }

    public function handleWebhook(string $rawBody, array $headers): array
    {
        $secret = (string) ($this->cfg['client_secret'] ?? '');
        $timestamp = (string) ($headers['x-webhook-timestamp'] ?? '');
        $signature = (string) ($headers['x-webhook-signature'] ?? '');
        if ($secret === '' || $timestamp === '' || $signature === '') {
            return $this->result(false, 'ignored', null, null, null, [], 'Missing Cashfree webhook signature');
        }
        $expected = base64_encode(hash_hmac('sha256', $timestamp . $rawBody, $secret, true));
        if (!hash_equals($expected, $signature)) {
            return $this->result(false, 'ignored', null, null, null, [], 'Invalid Cashfree webhook signature');
        }

        $event = json_decode($rawBody, true);
        if (!is_array($event)) {
            return $this->result(false, 'ignored', null, null, null, [], 'Malformed Cashfree webhook body');
        }
        $data = is_array($event['data'] ?? null) ? $event['data'] : [];
        $payment = is_array($data['payment'] ?? null) ? $data['payment'] : [];
        $order = is_array($data['order'] ?? null) ? $data['order'] : [];
        $orderId = isset($order['order_id']) ? (string) $order['order_id'] : null;
        $txnId = isset($payment['cf_payment_id']) ? (string) $payment['cf_payment_id'] : null;
        $amount = isset($payment['payment_amount']) ? TaxService::paise((string) $payment['payment_amount']) : null;
        $status = (string) ($payment['payment_status'] ?? '');
        $type = (string) ($event['type'] ?? '');
        $raw = ['event' => $type, 'data' => $data, 'source' => 'webhook'];

        if ($type === 'PAYMENT_SUCCESS_WEBHOOK' && $status === 'SUCCESS') {
            return $this->result(true, 'success', $orderId, $txnId, $amount, $raw, 'Payment successful');
        }
        if ($type === 'PAYMENT_FAILED_WEBHOOK' && $status === 'FAILED') {
            return $this->result(true, 'failed', $orderId, $txnId, $amount, $raw, 'Payment failed');
        }
        return $this->result(true, 'ignored', $orderId, $txnId, $amount, $raw, 'Payment event ignored');
    }

    private function apiRequest(string $method, string $path, ?array $payload = null, ?string $idempotencyKey = null): array
    {
        $this->requireCredentials();
        $base = $this->cfg['environment'] === 'production' ? 'https://api.cashfree.com/pg' : 'https://sandbox.cashfree.com/pg';
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'x-api-version: ' . ($this->cfg['api_version'] ?? '2026-01-01'),
            'x-client-id: ' . $this->cfg['client_id'],
            'x-client-secret: ' . $this->cfg['client_secret'],
        ];
        if ($idempotencyKey !== null) { $headers[] = 'x-idempotency-key: ' . $idempotencyKey; }
        $ch = curl_init($base . $path);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        if ($payload !== null) { curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR)); }
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if (!is_string($body)) {
            Logger::error('Cashfree API request failed', ['http' => $status, 'curl' => $curlError]);
            throw new \RuntimeException('Could not communicate with Cashfree. Please try again.');
        }
        $response = json_decode($body, true);
        if ($status < 200 || $status >= 300 || !is_array($response)) {
            Logger::error('Cashfree API request rejected', ['http' => $status, 'code' => is_array($response) ? ($response['code'] ?? null) : null]);
            throw new \RuntimeException('Cashfree could not process the payment request. Please try again.');
        }
        return $response;
    }

    private function requireCredentials(): void
    {
        if (($this->cfg['client_id'] ?? '') === '' || ($this->cfg['client_secret'] ?? '') === '') {
            throw new \RuntimeException('Cashfree client ID and secret are not configured.');
        }
    }

    private function result(bool $valid, string $event, ?string $orderId, ?string $txnId, ?int $amount, array $raw, string $message): array
    {
        return ['valid' => $valid, 'event' => $event, 'gateway_order_id' => $orderId, 'txn_id' => $txnId,
            'amount_paise' => $amount, 'raw' => $raw, 'message' => $message];
    }
}
