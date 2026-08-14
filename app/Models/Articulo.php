<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'unidad_medida',
    ];

    // Relación: un artículo tiene muchos pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
        public function rollos()
    {
        return $this->hasMany(Rollo::class);
    }
}