<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryApiController extends Controller
{
    // GET /api/categories - Obtener todas las productos
    public function index()
    {
        
        $categories = Category::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();

        return response()->json($categories);
    }

    // POST /api/categories - Crear nuevo producto
    public function store(Request $request)
    {
        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255|unique:categories',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id'
            

        ]);

        $Category = Category::create([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255|unique:categories',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id'
        ]);

        return response()->json([
            'message' => 'producto creado correctamente',
            'Category' => $Category
        ], 201);
    }

    // GET /api/categories/{id} - Obtener un producto
    public function show($id)
    {
        $Category = Category::find($id);
        
        if (!$Category) {
            return response()->json([
                'message' => 'producto no encontrado'
            ], 404);
        }

        return response()->json($Category);
    }

    // PUT /api/categories/{id} - Actualizar ususario
    public function update(Request $request, $id)
    {
        $Category = Category::find($id);
        
        if (!$Category) {
            return response()->json([
                'message' => 'producto no encontrado'
            ], 404);
        }

        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $Category->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'producto actualizado correctamente',
            'Category' => $Category
        ]);
    }

    // DELETE /api/categories/{id} - Eliminar producto
    public function destroy($id)
    {
        $Category = Category::find($id);
        
        if (!$Category) {
            return response()->json([
                'message' => 'producto no encontrado'
            ], 404);
        }

        $Category->delete();

        return response()->json([
            'message' => 'producto eliminado correctamente'
        ]);
    }
}