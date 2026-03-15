<?php

namespace App\Gateways;

use App\Interfaces\GatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Gateway1 implements GatewayInterface
{
    private string $baseUrl = 'http://gateways:3001';
    private ?string $token = null;

    public function __construct()
    {
        $this->authenticate();
    }

    private function authenticate(): void
    {
        try {

            $response = Http::post($this->baseUrl . '/login', [
                "email" => "dev@betalent.tech",
                "token" => "FEC9BB078BF338F464F96B48089EB498"
            ]);

            if ($response->successful()) {

                $this->token = $response->json('token');

                Log::info('Gateway1 authenticated');

            } else {

                Log::error('Gateway1 authentication failed', [
                    "response" => $response->json()
                ]);
            }

        } catch (\Exception $e) {

            Log::error('Gateway1 auth exception', [
                "message" => $e->getMessage()
            ]);
        }
    }

    public function charge(array $data): array
    {
        try {

            $response = Http::withToken($this->token)
                ->post($this->baseUrl . '/transactions', [
                    "amount"     => $data['amount'],
                    "name"       => $data['name'],
                    "email"      => $data['email'],
                    "cardNumber" => $data['cardNumber'],
                    "cvv"        => $data['cvv']
                ]);

            $body = $response->json();

            if (!$response->successful() || isset($body['error'])) {

                Log::warning('Gateway1 payment failed', [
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

            Log::error('Gateway1 exception', [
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

            $response = Http::withToken($this->token)
                ->post($this->baseUrl . "/transactions/$transactionId/charge_back");

            $body = $response->json();

            if (!$response->successful() || isset($body['error'])) {

                Log::warning('Gateway1 refund failed', [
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

            Log::error('Gateway1 refund exception', [
                "message" => $e->getMessage()
            ]);

            return [
                "success" => false,
                "error"   => $e->getMessage()
            ];
        }
    }
}