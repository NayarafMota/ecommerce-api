<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }

    public function store(Request $request)
    {
        if (Gate::denies('manage-categories')) {
            return response()->json(['message' => 'Acesso negado'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($validated);
        return response()->json($category, 201);
    }

    public function update(Request $request, Category $category)
    {
        if (Gate::denies('manage-categories')) {
            return response()->json(['message' => 'Acesso negado'], 403);
        }

        $category->update($request->all());
        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        if (Gate::denies('manage-categories')) {
            return response()->json(['message' => 'Acesso negado'], 403);
        }

        $category->delete();
        return response()->json(['message' => 'Categoria excluída com sucesso.']);
    }
}
