<?php

namespace HiEvents\Services\Domain\Payment\Pagarme;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PagarmeClient
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.pagarme.url');
        $this->apiKey = config('services.pagarme.key');

        // DEBUG CONTROLADO
        Log::info('Pagarme request', [
            'url' => $this->baseUrl . $endpoint,
            'payload' => $data,
            'status' => $response->status(),
            'response' => $response->json()
        ]);

        if (!$this->baseUrl || !$this->apiKey) {
            throw new \Exception('Configuração do Pagar.me inválida');
        }
    }

    public function post(string $endpoint, array $data)
    {
        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->post($this->baseUrl . $endpoint, $data);
                Log::info('Pagarme request', [
                    'url' => $this->baseUrl . $endpoint,
                    'payload' => $data,
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);

            if ($response->failed()) {
                Log::error('Pagarme API error', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);

                throw new \Exception('Erro na API do Pagar.me');
            }

            return $response->json();

        } catch (\Throwable $e) {
            Log::error('Erro ao conectar com Pagarme', [
                'message' => $e->getMessage(),
                'url' => $this->baseUrl . $endpoint
            ]);

            throw $e;
        }
    }
}