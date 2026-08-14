<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id', 
        'articulo_id',
        'largo_solicitado',
        'ancho_solicitado',
        'cantidad_piezas',
        'estado',
        'observaciones',
        'cantidad_cortada',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}