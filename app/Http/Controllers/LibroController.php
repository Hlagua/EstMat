<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Listar todos los libros (incluyendo los datos de su autor)
     */
    public function index()
    {
        // Usamos with() para cargar la relación que definiste en el modelo
        $libros = Libro::with('autorRelacion')->get();
        return response()->json($libros, 200);
    }

    /**
     * Guardar un nuevo libro
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:20',
            'autor' => 'required|string|exists:autores,cedula', // Valida que el autor exista
        ]);

        $libro = Libro::create($request->all());
        return response()->json([
            'mensaje' => 'Libro registrado con éxito',
            'data' => $libro
        ], 201);
    }

    /**
     * Mostrar un libro específico
     */
    public function show(string $id)
    {
        $libro = Libro::with('autorRelacion')->find($id);
        
        if (!$libro) {
            return response()->json(['mensaje' => 'Libro no encontrado'], 404);
        }
        return response()->json($libro, 200);
    }

    /**
     * Actualizar un libro
     */
    public function update(Request $request, string $id)
    {
        $libro = Libro::find($id);
        if (!$libro) {
            return response()->json(['mensaje' => 'Libro no encontrado'], 404);
        }

        $libro->update($request->all());
        return response()->json([
            'mensaje' => 'Libro actualizado',
            'data' => $libro
        ], 200);
    }

    /**
     * Eliminar un libro
     */
    public function destroy(string $id)
    {
        $libro = Libro::find($id);
        if (!$libro) {
            return response()->json(['mensaje' => 'Libro no encontrado'], 404);
        }

        $libro->delete();
        return response()->json(['mensaje' => 'Libro eliminado correctamente'], 200);
    }

    // --- MÉTODOS DE BÚSQUEDA PERSONALIZADOS ---

    /**
     * Buscar libros por título (coincidencia parcial)
     */
    public function buscarPorNombre($titulo)
    {
        $libros = Libro::where('titulo', 'LIKE', '%' . $titulo . '%')
                       ->with('autorRelacion')
                       ->get();

        if ($libros->isEmpty()) {
            return response()->json(['mensaje' => 'No hay libros con ese título'], 404);
        }
        return response()->json($libros, 200);
    }

    /**
     * Buscar libros por la cédula del autor
     */
    public function buscarPorAutor($cedula)
    {
        // Buscamos en la columna 'autor' de la tabla libros
        $libros = Libro::where('autor', $cedula)->get();

        if ($libros->isEmpty()) {
            return response()->json(['mensaje' => 'Este autor no tiene libros registrados'], 404);
        }
        return response()->json($libros, 200);
    }
}