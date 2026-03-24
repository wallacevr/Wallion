<?php

namespace HiEvents\Services\Domain\Payment\Pagarme\DTOs;

class CreateRecipientResponseDTO
{
    public function __construct(
        public ?string $recipientId = null,
        public ?string $status = null,
        public ?string $error = null,
    ) {}
}