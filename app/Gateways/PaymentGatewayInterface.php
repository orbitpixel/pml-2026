<?php
declare(strict_types=1);
namespace App\Gateways;

/**
 * Every gateway adapter implements this. verifyPayment() and handleWebhook() return:
 * ['valid'=>bool, 'event'=>'success'|'failed'|'ignored'|'unverified_failure', 'gateway_order_id'=>?string,
 *  'txn_id'=>?string, 'amount_paise'=>?int, 'raw'=>array, 'message'=>string]
 */
interface PaymentGatewayInterface
{
    public function name(): string;
    /** Create the order on the gateway. @return array{gateway_order_id:string,gateway_session_id?:string|null} */
    public function createOrder(array $order, array $user): array;
    /** Data the pay page needs to open the gateway checkout. */
    public function checkoutData(array $order, array $user): array;
    public function verifyPayment(array $payload): array;
    public function handleWebhook(string $rawBody, array $headers): array;
}
