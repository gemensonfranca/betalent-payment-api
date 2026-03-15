<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // listar produtos
    public function index()
    {
        $products = Product::latest()->get();

        return response()->json($products);
    }

    // criar produto
    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "amount" => "required|integer|min:1"
        ]);

        $product = Product::create($data);

        return response()->json([
            "message" => "Product created",
            "product" => $product
        ], 201);
    }

    // ver produto específico
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return response()->json($product);
    }

    // atualizar produto
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            "name" => "sometimes|string|max:255",
            "amount" => "sometimes|integer|min:1"
        ]);

        $product->update($data);

        return response()->json([
            "message" => "Product updated",
            "product" => $product
        ]);
    }

    // deletar produto
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return response()->json([
            "message" => "Product deleted"
        ]);
    }
}