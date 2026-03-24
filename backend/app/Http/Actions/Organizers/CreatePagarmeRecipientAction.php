<?php

namespace HiEvents\Http\Actions\Organizers;
     
use HiEvents\Http\Actions\BaseAction;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use HiEvents\Services\Domain\Payment\Pagarme\PagarmeRecipientService;
use HiEvents\Services\Domain\Payment\Pagarme\DTOs\CreateRecipientRequestDTO;
use HiEvents\Repository\Interfaces\OrganizerRepositoryInterface;

class CreatePagarmeRecipientAction extends BaseAction
{
    public function __construct(
        private readonly PagarmeRecipientService $recipientService,
        private readonly OrganizerRepositoryInterface $organizerRepository
    ) {}

    public function __invoke(Request $request): Response
    {
        $organizer = auth()->user()->organizer;

        if ($organizer->pagarme_recipient_id) {
            return response([
                'message' => 'Recipient já criado'
            ], 400);
        }

        $recipient = $this->recipientService->createRecipient(
            new CreateRecipientRequestDTO(
                name: $organizer->name,
                email: $organizer->email,
                document: $request->document,
                type: 'individual',
                bankCode: $request->bank_code,
                agencia: $request->agencia,
                conta: $request->conta,
                contaDv: $request->conta_dv,
                legalName: $organizer->name
            )
        );

        if ($recipient->error) {
            return response([
                'error' => $recipient->error
            ], 400);
        }

        $this->organizerRepository->updateFromArray($organizer->id, [
            'pagarme_recipient_id' => $recipient->recipientId,
            'document' => $request->document,
            'bank_code' => $request->bank_code,
            'agencia' => $request->agencia,
            'conta' => $request->conta,
            'conta_dv' => $request->conta_dv,
        ]);

        return response([
            'message' => 'Recipient criado com sucesso'
        ]);
    }
}