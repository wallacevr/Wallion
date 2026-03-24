<?php

namespace HiEvents\Services\Domain\Payment\Pagarme\DTOs;

class CreatePagarmePaymentResponseDTO
{
    public function __construct(
        public ?string $paymentId = null,
        public ?string $pixQrCode = null,
        public ?string $pixQrCodeUrl = null,
        public ?string $status = null,
        public ?string $error = null,
    ) {}
}