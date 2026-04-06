<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $table = 'autores';
    
    // 1. CORRECCIÓN: La 'K' y la 'T' deben ser mayúsculas
    protected $primaryKey = 'cedula';
    protected $keyType = 'string';
    
    public $incrementing = false;
    public $timestamps = false;

    // 2. CORRECCIÓN: Agregar el $fillable para poder guardar datos
    protected $fillable = [
        'cedula',
        'nombre',
        'apellido',
        'correo'
    ];

    // La relación está perfecta
    public function libros(){
        return $this->hasMany(Libro::class, 'autor', 'cedula');
    }
}