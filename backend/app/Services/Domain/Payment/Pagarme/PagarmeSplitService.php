<?php

namespace HiEvents\Services\Domain\Payment\Pagarme;

use HiEvents\Services\Domain\Order\OrderApplicationFeeCalculationService;
use HiEvents\DomainObjects\OrderDomainObject;

class PagarmeSplitService
{
    public function __construct(
        private readonly OrderApplicationFeeCalculationService $feeService
    ) {}

    public function calculateSplit(OrderDomainObject $order, string $organizerRecipientId): array
    {
        $fee = $this->feeService->calculateApplicationFee(
            accountConfiguration: $order->getAccount()->getConfiguration(),
            order: $order,
            vatSettings: null
        );

        $platformAmount = $fee->grossApplicationFee->toMinorUnit();
        #$total = $order->getTotalGross() * 100;
        #$total = (int) round($order->getTotalGross() * 100);
        $total = $order->getTotalGross()->toMinorUnit();
        $organizerAmount = $total - $platformAmount;

        if ($organizerAmount < 0) {
            $organizerAmount = 0;
        }
        return [
            [
                "amount" => $platformAmount,
                "recipient_id" => config('services.pagarme.platform_recipient_id'),
                "type" => "flat",
                "options" => [
                    "liable" => true,
                    "charge_processing_fee" => true,
                ]
            ],
            [
                "amount" =>  $organizerAmount,
                "recipient_id" => $organizerRecipientId,
                "type" => "flat",
                "options" => [
                    "liable" => false,
                    "charge_processing_fee" => false,
                ]
            ]
        ];
    }
}