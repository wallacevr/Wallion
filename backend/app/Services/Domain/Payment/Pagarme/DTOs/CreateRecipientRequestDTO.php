<?php

namespace HiEvents\Services\Domain\Payment\Pagarme\DTOs;

use HiEvents\DataTransferObjects\BaseDTO;

class CreateRecipientRequestDTO extends BaseDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $document, // CPF ou CNPJ
        public readonly string $type, // individual | company
        public readonly string $bankCode,
        public readonly string $agencia,
        public readonly string $conta,
        public readonly string $contaDv,
        public readonly string $legalName,
    ) {}
}