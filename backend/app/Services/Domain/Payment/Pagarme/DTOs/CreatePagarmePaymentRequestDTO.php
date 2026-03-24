<?php

namespace HiEvents\Services\Domain\Payment\Pagarme\DTOs;

use HiEvents\DataTransferObjects\BaseDTO;
use HiEvents\DomainObjects\OrderDomainObject;
use HiEvents\Values\MoneyValue;

class CreatePagarmePaymentRequestDTO extends BaseDTO
{
    public function __construct(
        public readonly MoneyValue $amount,
        public readonly string $currency,
        public readonly OrderDomainObject $order,
        public readonly string $paymentMethod, // pix | credit_card
        public readonly string $organizerRecipientId,
        public ?string $customerName = null,
        public ?string $customerEmail = null,
        public ?string $customerDocument = null,
    ) {}
}