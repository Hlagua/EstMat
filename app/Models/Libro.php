<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    // Opcional, pero buena práctica si tu tabla se llama igual
    protected $table = 'libros'; 
    
    // Dejamos esto en false si tu tabla en MySQL NO tiene las columnas created_at y updated_at
    public $timestamps = false; 

    // 1. EL FILLABLE: Permite guardar desde el formulario
    protected $fillable = [
        'titulo', 
        'autor'
    ];

    // 2. LA RELACIÓN: Renombrada para que el controlador la encuentre
    public function autorRelacion()
    {
        // belongsTo(Modelo, 'tu_columna_foranea', 'la_columna_primaria_del_otro')
        return $this->belongsTo(Autor::class, 'autor', 'cedula');
    }
}