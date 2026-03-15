<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function purchase(Request $request)
    {
        $data = $request->validate([
            "client.name"  => "required|string",
            "client.email" => "required|email",
            "card.number"  => "required|string",
            "card.cvv"     => "required|string",
            "products"     => "required|array|min:1",
            "products.*.product_id" => "required|integer|exists:products,id",
            "products.*.quantity"   => "required|integer|min:1"
        ]);

        $paymentService = new PaymentService();

        $result = $paymentService->process($data);

        if ($result["success"]) {
            return response()->json([
                "status"         => "success",
                "message"        => "Payment processed",
                "transaction_id" => $result["transaction_id"] ?? null,
                "gateway"        => $result["gateway"] ?? null
            ]);
        }

        return response()->json([
            "status"  => "error",
            "message" => "Payment failed"
        ], 400);
    }
}