<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Api\Category;
use Illuminate\Http\JsonResponse;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Category::where('user_id', $request->user()->id);
        
        // Adiciona busca se o parâmetro search estiver presente
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('slug', 'like', "%{$searchTerm}%");
            });
        }
        
        $categories = $query->paginate(10);

        return response()->json($categories);
    }

    public function store(Request $request): JsonResponse
    {


        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'slug' => $validated['slug'],
            'user_id' => $request->user()->id,
        ]);

        return response()->json($category, 201);
    }

    public function show($id): JsonResponse
    {
        $category = Category::findOrFail($id);

        return response()->json($category);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $category = Category::findOrFail($id);

        $messages = [
            'name.required' => 'O nome da categoria é obrigatório.',
            'name.string' => 'O nome deve ser um texto válido.',
            'name.max' => 'O nome deve ter no máximo :max caracteres.',

            'description.string' => 'A descrição deve ser um texto válido.',

            'slug.required' => 'O slug é obrigatório.',
            'slug.string' => 'O slug deve ser um texto válido.',
            'slug.max' => 'O slug deve ter no máximo :max caracteres.',
            'slug.unique' => 'Já existe uma categoria com este slug.',
        ];

        $attributes = [
            'name' => 'nome',
            'description' => 'descrição',
            'slug' => 'slug',
        ];

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'slug' => 'sometimes|required|string|max:255|unique:categories,slug,' . $category->id,
        ], $messages, $attributes);

        $category->update([
            'name' => $validated['name'] ?? $category->name,
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $category->description,
            'slug' => $validated['slug'] ?? $category->slug,
        ]);

        return response()->json($category);
    }

    public function destroy($id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(null, 204);
    }
}
