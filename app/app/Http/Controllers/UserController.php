<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // listar usuários
    public function index()
    {
        $users = User::latest()->get();

        return response()->json($users);
    }

    // criar usuário
    public function store(Request $request)
    {
        $data = $request->validate([
            "name"     => "required|string|max:255",
            "email"    => "required|email|unique:users,email",
            "password" => "required|string|min:6",
            "role"     => "required|in:ADMIN,MANAGER,FINANCE,USER"
        ]);

        $data["password"] = Hash::make($data["password"]);

        $user = User::create($data);

        return response()->json([
            "message" => "User created",
            "user"    => $user
        ], 201);
    }

    // ver usuário específico
    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user);
    }

    // atualizar usuário
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            "name"     => "sometimes|string|max:255",
            "email"    => "sometimes|email|unique:users,email,".$id,
            "password" => "sometimes|string|min:6",
            "role"     => "sometimes|in:ADMIN,MANAGER,FINANCE,USER"
        ]);

        if (isset($data["password"])) {
            $data["password"] = Hash::make($data["password"]);
        }

        $user->update($data);

        return response()->json([
            "message" => "User updated",
            "user"    => $user
        ]);
    }

    // deletar usuário
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return response()->json([
            "message" => "User deleted"
        ]);
    }
}