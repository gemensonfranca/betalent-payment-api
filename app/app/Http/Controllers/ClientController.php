<?php

namespace App\Http\Controllers;

use App\Models\Client;

class ClientController extends Controller
{
    // listar clientes
    public function index()
    {
        $clients = Client::withCount('transactions')->latest()->get();

        return response()->json($clients);
    }

    // detalhe do cliente + compras
    public function show($id)
    {
        $client = Client::with([
            'transactions.products',
            'transactions.gateway'
        ])->findOrFail($id);

        return response()->json($client);
    }
}