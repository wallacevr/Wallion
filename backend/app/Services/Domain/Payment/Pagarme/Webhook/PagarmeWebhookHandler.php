<?php

namespace HiEvents\Services\Domain\Payment\Pagarme\Webhook;

use Illuminate\Support\Facades\Log;
use HiEvents\Repository\Interfaces\OrderRepositoryInterface;
use HiEvents\DomainObjects\Status\OrderPaymentStatus;

class PagarmeWebhookHandler
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository
    ) {}

    public function handle(array $payload): void
    {
        $event = $payload['type'] ?? $payload['event'] ?? null;
        if (in_array($event, ['charge.paid', 'order.paid'])) {
            $this->handlePaid($payload);
        }elseif (in_array($event, ['charge.failed', 'order.failed'])) {
            $this->handleFailed($payload);
        } else {
            Log::warning('Evento de webhook desconhecido', ['event' => $event]);
        }
    }

    private function handlePaid(array $payload): void
    {
        $orderId = $payload['data']['metadata']['order_id'] ?? null;

        if (!$orderId) return;

        $this->orderRepository->updateFromArray($orderId, [
            'payment_status' => OrderPaymentStatus::PAYMENT_RECEIVED->name
        ]);

        Log::info('Pagamento aprovado', ['order_id' => $orderId]);
    }

    private function handleFailed(array $payload): void
    {
        $orderId = $payload['data']['metadata']['order_id'] ?? null;

        if (!$orderId) return;

        $this->orderRepository->updateFromArray($orderId, [
            'payment_status' => OrderPaymentStatus::PAYMENT_FAILED->name
        ]);
    }
}