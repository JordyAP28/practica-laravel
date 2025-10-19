<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;
    protected $table = 'productos';
    //Habilitar la insercion masica de datos
    protected $fillable = [
        'categoria_id',
        'nombre',
        'sku',
        'precio',
        'stock',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'precio' => 'float',
        'stock' => 'integer',
    ];
    
    //Funcion publica para relacionar con la tabla productos
    public function categoria() {
        return $this->belongsTo(Categoria::class,'categoria_id');
    }
}
