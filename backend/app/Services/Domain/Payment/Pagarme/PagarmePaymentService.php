<?php

namespace HiEvents\Services\Domain\Payment\Pagarme;

use HiEvents\Services\Domain\Payment\Pagarme\DTOs\CreatePagarmePaymentRequestDTO;
use HiEvents\Services\Domain\Payment\Pagarme\DTOs\CreatePagarmePaymentResponseDTO;
use Illuminate\Support\Facades\Log;

class PagarmePaymentService
{
    public function __construct(
        private readonly PagarmeClient $client,
        private readonly PagarmeSplitService $splitService,
    ) {}

    public function createPayment(CreatePagarmePaymentRequestDTO $dto): CreatePagarmePaymentResponseDTO
    {
        try {
            $split = $this->splitService->calculateSplit(
                $dto->order,
                $dto->organizerRecipientId
            );

            $payload = [
                "amount" => $dto->amount->toMinorUnit(),
                "payment_method" => $dto->paymentMethod,
                "currency" => $dto->currency,
                "split" => $split,
                "metadata" => [
                    "order_id" => $dto->order->getId()
                ]
            ];

            if ($dto->paymentMethod === 'pix') {
                    $payload = [
                        "items" => [
                            [
                                "amount" => $dto->amount->toMinorUnit(),
                                "description" => "Ingresso",
                                "quantity" => 1
                            ]
                        ],
                        "customer" => [
                            "name" => $dto->customerName ?? 'Cliente',
                            "email" => $dto->customerEmail ?? 'cliente@email.com',
                            "type" => "individual",
                            "document" => $dto->customerDocument ?? '16208532006'
                        ],
                        "payments" => [
                            [
                                "payment_method" => $dto->paymentMethod,
                                "split" => $split,
                                "pix" => $dto->paymentMethod === 'pix' ? [
                                    "expires_in" => 3600
                                ] : null
                            ]
                        ],
                        "metadata" => [
                            "order_id" => $dto->order->getId()
                        ]
                    ];
            }

            $response = $this->client->post('/orders', $payload);

            return new CreatePagarmePaymentResponseDTO(
                paymentId: $response['id'] ?? null,
                pixQrCode: $response['charges'][0]['last_transaction']['qr_code'] ?? null,
                pixQrCodeUrl: $response['charges'][0]['last_transaction']['qr_code_url'] ?? null,
                status: $response['status'] ?? null,
            );

        } catch (\Throwable $e) {
            Log::error('Pagarme payment error', [
                'error' => $e->getMessage()
            ]);

            return new CreatePagarmePaymentResponseDTO(
                error: 'Erro ao criar pagamento'
            );
        }
    }
}