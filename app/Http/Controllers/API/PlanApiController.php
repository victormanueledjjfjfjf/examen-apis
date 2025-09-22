<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanApiController extends Controller
{
    // GET /api/plans - Obtener todas las usuarios
    public function index()
    {
        
        $plans = Plan::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();

        return response()->json($plans);
    }

    // POST /api/plans - Crear nuevo usuario
    public function store(Request $request)
    {
        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:plans',
            'password' => 'required|string|min:8',
            'last_name' => 'required|string|max:255'

        ]);

        $Plan = Plan::create([
            'firs_name' => $request->firs_name
            ,'email' => $request->email
            ,'password' => bcrypt($request->password)
            ,'last_name' => $request->last_name
        ]);

        return response()->json([
            'message' => 'usuario creado correctamente',
            'Plan' => $Plan
        ], 201);
    }

    // GET /api/plans/{id} - Obtener un usuario
    public function show($id)
    {
        $Plan = Plan::find($id);
        
        if (!$Plan) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        return response()->json($Plan);
    }

    // PUT /api/plans/{id} - Actualizar ususario
    public function update(Request $request, $id)
    {
        $Plan = Plan::find($id);
        
        if (!$Plan) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $Plan->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'usuario actualizado correctamente',
            'Plan' => $Plan
        ]);
    }

    // DELETE /api/plans/{id} - Eliminar usuario
    public function destroy($id)
    {
        $Plan = Plan::find($id);
        
        if (!$Plan) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        $Plan->delete();

        return response()->json([
            'message' => 'usuario eliminado correctamente'
        ]);
    }
}