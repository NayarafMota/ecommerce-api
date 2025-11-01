<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::with('category')->get());
    }

    public function show(Product $product)
    {
        return response()->json($product->load('category'));
    }

    public function store(Request $request)
    {
        if (Gate::denies('manage-products')) {
            return response()->json(['message' => 'Acesso negado'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $product = Product::create($validated);
        return response()->json($product, 201);
    }

    public function update(Request $request, Product $product)
    {
        if (Gate::denies('manage-products')) {
            return response()->json(['message' => 'Acesso negado'], 403);
        }

        $product->update($request->all());
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        if (Gate::denies('manage-products')) {
            return response()->json(['message' => 'Acesso negado'], 403);
        }

        $product->delete();
        return response()->json(['message' => 'Produto excluído com sucesso.']);
    }
}
