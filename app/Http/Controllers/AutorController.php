<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    /**
     * Listar todos los autores
     */
    public function index()
    {
        return response()->json(Autor::all(), 200);
    }

    /**
     * Guardar un nuevo autor
     */
    public function store(Request $request)
    {
        // Validamos los datos antes de guardar
        $request->validate([
            'cedula' => 'required|string|unique:autores,cedula|max:10',
            'nombre' => 'required|string|max:20',
            'apellido' => 'required|string|max:20',
            'correo' => 'required|email|max:20'
        ]);

        $autor = Autor::create($request->all());
        return response()->json([
            'mensaje' => 'Autor creado con éxito',
            'data' => $autor
        ], 201);
    }

    /**
     * Mostrar un autor específico por su cédula
     */
    public function show(string $id)
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['mensaje' => 'Autor no encontrado'], 404);
        }
        return response()->json($autor, 200);
    }

    /**
     * Actualizar los datos de un autor
     */
    public function update(Request $request, string $id)
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['mensaje' => 'Autor no encontrado'], 404);
        }

        $autor->update($request->all());
        return response()->json([
            'mensaje' => 'Autor actualizado correctamente',
            'data' => $autor
        ], 200);
    }

    /**
     * Eliminar un autor
     */
    public function destroy(string $id)
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['mensaje' => 'Autor no encontrado'], 404);
        }

        $autor->delete();
        return response()->json(['mensaje' => 'Autor eliminado correctamente'], 200);
    }

    // --- MÉTODOS DE BÚSQUEDA PERSONALIZADOS ---

    /**
     * Buscar por Cédula (aunque show() ya lo hace, este es explícito)
     */
    public function buscarPorCedula($cedula)
    {
        $autor = Autor::where('cedula', $cedula)->first();
        if (!$autor) {
            return response()->json(['mensaje' => 'No existe autor con esa cédula'], 404);
        }
        return response()->json($autor, 200);
    }

    /**
     * Buscar por Nombre (coincidencia parcial)
     */
    public function buscarPorNombre($nombre)
    {
        // Usamos LIKE para que busque nombres que contengan ese texto
        $autores = Autor::where('nombre', 'LIKE', '%' . $nombre . '%')->get();
        
        if ($autores->isEmpty()) {
            return response()->json(['mensaje' => 'No se encontraron autores con ese nombre'], 404);
        }
        return response()->json($autores, 200);
    }
}