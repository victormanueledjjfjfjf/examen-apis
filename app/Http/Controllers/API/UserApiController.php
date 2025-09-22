<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    // GET /api/users - Obtener todas las usuarios
    public function index()
    {
        
        $users = User::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();

        return response()->json($users);
    }

    // POST /api/users - Crear nuevo usuario
    public function store(Request $request)
    {
        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'last_name' => 'required|string|max:255'

        ]);

        $User = User::create([
            'firs_name' => $request->firs_name
            ,'email' => $request->email
            ,'password' => bcrypt($request->password)
            ,'last_name' => $request->last_name
        ]);

        return response()->json([
            'message' => 'usuario creado correctamente',
            'User' => $User
        ], 201);
    }

    // GET /api/users/{id} - Obtener un usuario
    public function show($id)
    {
        $User = User::find($id);
        
        if (!$User) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        return response()->json($User);
    }

    // PUT /api/users/{id} - Actualizar ususario
    public function update(Request $request, $id)
    {
        $User = User::find($id);
        
        if (!$User) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        // Validación simple
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $User->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'usuario actualizado correctamente',
            'User' => $User
        ]);
    }

    // DELETE /api/users/{id} - Eliminar usuario
    public function destroy($id)
    {
        $User = User::find($id);
        
        if (!$User) {
            return response()->json([
                'message' => 'usuario no encontrado'
            ], 404);
        }

        $User->delete();

        return response()->json([
            'message' => 'usuario eliminado correctamente'
        ]);
    }
}