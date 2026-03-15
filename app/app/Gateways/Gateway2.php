<?php

namespace App\Gateways;

use App\Interfaces\GatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Gateway2 implements GatewayInterface
{
    private string $baseUrl = 'http://gateways:3002';

    private array $headers = [
        "Gateway-Auth-Token"  => "tk_f2198cc671b5289fa856",
        "Gateway-Auth-Secret" => "3d15e8ed6131446ea7e3456728b1211f"
    ];

    public function charge(array $data): array
    {
        try {

            $response = Http::withHeaders($this->headers)
                ->post($this->baseUrl . '/transacoes', [
                    "valor"        => $data['amount'],
                    "nome"         => $data['name'],
                    "email"        => $data['email'],
                    "numeroCartao" => $data['cardNumber'],
                    "cvv"          => $data['cvv']
                ]);

            $body = $response->json();

            if (!$response->successful() || isset($body['error'])) {

                Log::warning('Gateway2 payment failed', [
                    "request"  => $data,
                    "response" => $body
                ]);

                return [
                    "success" => false,
                    "data"    => $body
                ];
            }

            return [
                "success" => true,
                "data"    => $body
            ];

        } catch (\Exception $e) {

            Log::error('Gateway2 exception', [
                "message" => $e->getMessage()
            ]);

            return [
                "success" => false,
                "error"   => $e->getMessage()
            ];
        }
    }

    public function refund(string $transactionId): array
    {
        try {

            $response = Http::withHeaders($this->headers)
                ->post($this->baseUrl . '/transacoes/reembolso', [
                    "id" => $transactionId
                ]);

            $body = $response->json();

            if (!$response->successful() || isset($body['error'])) {

                Log::warning('Gateway2 refund failed', [
                    "transactionId" => $transactionId,
                    "response"      => $body
                ]);

                return [
                    "success" => false,
                    "data"    => $body
                ];
            }

            return [
                "success" => true,
                "data"    => $body
            ];

        } catch (\Exception $e) {

            Log::error('Gateway2 refund exception', [
                "message" => $e->getMessage()
            ]);

            return [
                "success" => false,
                "error"   => $e->getMessage()
            ];
        }
    }
}