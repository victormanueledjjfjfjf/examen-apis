<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusApiController extends Controller
{
    // GET /api/statuses - Obtener todas las usuarios
    public function index()
    {
        
        $statuses = Status::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();

        return response()->json($statuses);
    }

    // POST /api/statuses - Crear nuevo usuario
    public function store(Request $request)
    {
        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:statuses',
            'password' => 'required|string|min:8',
            'last_name' => 'required|string|max:255'

        ]);

        $Status = Status::create([
            'firs_name' => $request->firs_name
            ,'email' => $request->email
            ,'password' => bcrypt($request->password)
            ,'last_name' => $request->last_name
        ]);

        return response()->json([
            'message' => 'usuario creado correctamente',
            'Status' => $Status
        ], 201);
    }

    // GET /api/statuses/{id} - Obtener un usuario
    public function show($id)
    {
        $Status = Status::find($id);
        
        if (!$Status) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        return response()->json($Status);
    }

    // PUT /api/statuses/{id} - Actualizar ususario
    public function update(Request $request, $id)
    {
        $Status = Status::find($id);
        
        if (!$Status) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $Status->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'usuario actualizado correctamente',
            'Status' => $Status
        ]);
    }

    // DELETE /api/statuses/{id} - Eliminar usuario
    public function destroy($id)
    {
        $Status = Status::find($id);
        
        if (!$Status) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        $Status->delete();

        return response()->json([
            'message' => 'usuario eliminado correctamente'
        ]);
    }
}