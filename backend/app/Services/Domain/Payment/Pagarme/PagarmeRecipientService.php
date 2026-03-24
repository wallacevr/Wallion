<?php

namespace HiEvents\Services\Domain\Payment\Pagarme;

use HiEvents\Services\Domain\Payment\Pagarme\DTOs\CreateRecipientRequestDTO;
use HiEvents\Services\Domain\Payment\Pagarme\DTOs\CreateRecipientResponseDTO;
use Illuminate\Support\Facades\Log;

class PagarmeRecipientService
{
    public function __construct(
        private readonly PagarmeClient $client
    ) {}

    public function createRecipient(CreateRecipientRequestDTO $dto): CreateRecipientResponseDTO
    {
        try {
            $payload = [
                "name" => $dto->name,
                "email" => $dto->email,
                "document" => $dto->document,
                "type" => $dto->type, // individual ou company

                "default_bank_account" => [
                    "holder_name" => $dto->legalName,
                    "holder_type" => $dto->type,
                    "bank" => $dto->bankCode,
                    "branch_number" => $dto->agencia,
                    "branch_check_digit" => "",
                    "account_number" => $dto->conta,
                    "account_check_digit" => $dto->contaDv,
                    "type" => "checking"
                ],

                "transfer_settings" => [
                    "transfer_enabled" => true,
                    "transfer_interval" => "daily"
                ]
            ];

            $response = $this->client->post('/recipients', $payload);

            return new CreateRecipientResponseDTO(
                recipientId: $response['id'] ?? null,
                status: $response['status'] ?? null
            );

        } catch (\Throwable $e) {
            Log::error('Erro ao criar recipient', [
                'error' => $e->getMessage()
            ]);

            return new CreateRecipientResponseDTO(
                error: 'Erro ao criar conta do organizador'
            );
        }
    }
}