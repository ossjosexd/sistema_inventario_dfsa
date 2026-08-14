<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    use HasFactory;

    protected $table = 'movimiento_inventario';

    protected $fillable = [
        'rollo_id',
        'pedido_id',
        'cliente_id',
        'tipo_movimiento',
        'cantidad',
        'usuario_id',
        'motivo',
        'observaciones',
    ];

    public function rollo()
    {
        return $this->belongsTo(Rollo::class);
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}