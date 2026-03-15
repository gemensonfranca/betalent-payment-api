<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Gateways\Gateway1;
use App\Gateways\Gateway2;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Transaction::with([
            'client',
            'gateway',
            'products'
        ])->latest();

        // USER só pode ver as próprias transações
        if ($user->role === 'USER') {
            $query->whereHas('client', function ($q) use ($user) {
                $q->where('email', $user->email);
            });
        }

        $transactions = $query->get();

        return response()->json($transactions);
    }

    public function show(Request $request, $id)
    {
        $transaction = Transaction::with([
            'client',
            'gateway',
            'products'
        ])->findOrFail($id);

        $user = $request->user();

        // USER só pode ver a própria transação
        if ($user->role === 'USER' && $transaction->client->email !== $user->email) {
            return response()->json([
                "message" => "Unauthorized"
            ], 403);
        }

        return response()->json($transaction);
    }

    public function refund(Request $request, $id)
    {
        $transaction = Transaction::with('gateway')->findOrFail($id);

        if ($transaction->status === 'refunded') {
            return response()->json([
                "message" => "Transaction already refunded"
            ], 400);
        }

        $gatewayName = $transaction->gateway->name;

        if ($gatewayName === 'Gateway1') {
            $gateway = new Gateway1();
        } else {
            $gateway = new Gateway2();
        }

        $response = $gateway->refund($transaction->external_id);

        if (!$response["success"]) {
            return response()->json([
                "message" => "Refund failed",
                "gateway_response" => $response
            ], 400);
        }

        $transaction->update([
            "status" => "refunded"
        ]);

        return response()->json([
            "message" => "Refund successful",
            "transaction_id" => $transaction->id
        ]);
    }
}