<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Api\Product;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('category');
        
        // Adiciona busca se o parâmetro search estiver presente
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('sku', 'like', "%{$searchTerm}%")
                  ->orWhere('slug', 'like', "%{$searchTerm}%");
            });
        }
        
        $products = $query->paginate(10);
        return response()->json($products);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sku' => 'required|string|max:255|unique:products,sku',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
            'category_id' => 'required|integer|min:1',
            'user_id' => 'required|integer|min:1',
            'initial_stock' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'required|integer|min:0',
        ]);

        // Gera o slug automaticamente
        $slug = \Illuminate\Support\Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        
        // Verifica se o slug já existe e adiciona um número se necessário
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Processa o upload da imagem se houver
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'user_id' => $request->user_id,
            'cost_price' => $request->cost_price,
            'quantity' => $request->quantity,
            'image' => $imagePath,
            'slug' => $slug,
            'sku' => $request->sku,
            'is_featured' => $request->is_featured,
            'is_active' => $request->is_active,
            'initial_stock' => $request->initial_stock,
            'current_stock' => $request->current_stock,
            'minimum_stock' => $request->minimum_stock,
            'maximum_stock' => $request->maximum_stock,
        ]);

        return response()->json($product, 201);
    }

    public function show($id): JsonResponse
    {
        $product = Product::with('category')->findOrFail($id);
        return response()->json($product);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $product = Product::with('category')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
            'category_id' => 'required|integer|min:1',
            'initial_stock' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'required|integer|min:0',
        ]);

        // Gera novo slug se o nome foi alterado
        if ($request->name !== $product->name) {
            $slug = \Illuminate\Support\Str::slug($request->name);
            $originalSlug = $slug;
            $counter = 1;
            
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        } else {
            $slug = $product->slug;
        }

        // Processa o upload da nova imagem se houver
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Remove a imagem antiga se existir
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'cost_price' => $request->cost_price,
            'quantity' => $request->quantity,
            'image' => $imagePath,
            'slug' => $slug,
            'sku' => $request->sku,
            'is_featured' => $request->is_featured,
            'is_active' => $request->is_active,
            'category_id' => $request->category_id,
            'initial_stock' => $request->initial_stock,
            'current_stock' => $request->current_stock,
            'minimum_stock' => $request->minimum_stock,
            'maximum_stock' => $request->maximum_stock,
        ]);

        return response()->json($product);
    }

    public function destroy($id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(null, 204);
    }
}
