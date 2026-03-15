<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Gateway;
use App\Models\Transaction;
use App\Services\ClientService;
use App\Gateways\Gateway1;
use App\Gateways\Gateway2;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function process(array $data): array
    {

        // calcular total
        $total = 0;

        foreach ($data["products"] as $item) {

            $product = Product::findOrFail($item["product_id"]);

            $total += $product->amount * $item["quantity"];
        }

        // cliente
        $clientService = new ClientService();

        $client = $clientService->findOrCreate($data["client"]);

        // gateways ativos ordenados por prioridade
        $gateways = Gateway::where("is_active", true)
            ->orderBy("priority")
            ->get();

        // mapear classes
        $gatewayClasses = [
            "Gateway1" => new Gateway1(),
            "Gateway2" => new Gateway2()
        ];

        foreach ($gateways as $gatewayModel) {

            if (!isset($gatewayClasses[$gatewayModel->name])) {
                continue;
            }

            $gateway = $gatewayClasses[$gatewayModel->name];

            $response = $gateway->charge([
                "amount" => $total,
                "name" => $client->name,
                "email" => $client->email,
                "cardNumber" => $data["card"]["number"],
                "cvv" => $data["card"]["cvv"]
            ]);

            // SUA LÓGICA ORIGINAL DE APROVAÇÃO
            if (isset($response["data"]["id"])) {

                Log::info('Payment approved', [
                    "gateway" => $gatewayModel->name,
                    "response" => $response["data"]
                ]);

                // salvar transaction
                $transaction = Transaction::create([
                    "client_id" => $client->id,
                    "gateway_id" => $gatewayModel->id,
                    "external_id" => $response["data"]["id"],
                    "status" => "paid",
                    "amount" => $total,
                    "card_last_numbers" => substr(
                        $data["card"]["number"],
                        -4
                    )
                ]);

                // salvar produtos
                foreach ($data["products"] as $item) {

                    $transaction->products()->attach(
                        $item["product_id"],
                        ["quantity" => $item["quantity"]]
                    );
                }

                return [
                    "success" => true,
                    "transaction_id" => $transaction->id,
                    "gateway" => $gatewayModel->name,
                    "gateway_response" => $response["data"]
                ];
            }

            Log::warning('Gateway failed, trying next', [
                "gateway" => $gatewayModel->name,
                "response" => $response
            ]);
        }

        Log::error('All gateways failed');

        return [
            "success" => false
        ];
    }
}