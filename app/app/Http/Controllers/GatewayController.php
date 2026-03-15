<?php

namespace App\Http\Controllers;

use App\Models\Gateway;
use Illuminate\Http\Request;

class GatewayController extends Controller
{
    /**
     * Listar todos os gateways
     */
    public function index()
    {
        $gateways = Gateway::orderBy('priority')->get();

        return response()->json($gateways);
    }

    /**
     * Ativar ou desativar gateway
     */
    public function toggle($id)
    {
        $gateway = Gateway::findOrFail($id);

        $gateway->is_active = !$gateway->is_active;
        $gateway->save();

        return response()->json([
            "message" => "Gateway status updated successfully",
            "gateway" => $gateway
        ]);
    }

    /**
     * Alterar prioridade do gateway
     */
    public function updatePriority(Request $request, $id)
    {
        $data = $request->validate([
            "priority" => "required|integer|min:1"
        ]);

        $gateway = Gateway::findOrFail($id);

        $gateway->priority = $data["priority"];
        $gateway->save();

        return response()->json([
            "message" => "Gateway priority updated successfully",
            "gateway" => $gateway
        ]);
    }
}