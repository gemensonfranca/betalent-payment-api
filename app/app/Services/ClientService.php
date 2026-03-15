<?php

namespace App\Services;

use App\Models\Client;

class ClientService
{
    public function findOrCreate($data)
    {
        return Client::firstOrCreate(
            ["email" => $data["email"]],
            ["name"  => $data["name"]]
        );
    }
}