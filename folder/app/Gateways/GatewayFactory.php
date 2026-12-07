<?php
declare(strict_types=1);
namespace App\Gateways;

final class GatewayFactory
{
    public static function make(string $name): PaymentGatewayInterface
    {
        return match ($name) {
            'cashfree' => new CashfreeGateway(),
            'paypal'   => new PayPalGateway(),
            default    => throw new \InvalidArgumentException("Unknown gateway: {$name}"),
        };
    }
}
