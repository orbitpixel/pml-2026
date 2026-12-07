<?php
declare(strict_types=1);
namespace App\Gateways;

/** On hold: PayPal cannot take INR payment requests. Kept so the adapter pattern stays pluggable (FR-PAY-11). */
final class PayPalGateway implements PaymentGatewayInterface
{
    public function name(): string { return 'paypal'; }
    private function off(): never { throw new \RuntimeException('PayPal is disabled in Phase 1 (INR is not supported).'); }
    public function createOrder(array $order, array $user): array { $this->off(); }
    public function checkoutData(array $order, array $user): array { $this->off(); }
    public function verifyPayment(array $payload): array { $this->off(); }
    public function handleWebhook(string $rawBody, array $headers): array { $this->off(); }
}
