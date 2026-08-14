<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorteOptimizado extends Model
{
    use HasFactory;

    protected $table = 'cortes_optimizados';

    protected $fillable = [
        'rollo_id', 'pedido_id', 'largo_corte', 'ancho_corte', 'cantidad', 'desperdicio_metros'
    ];

    public function rollo()
    {
        return $this->belongsTo(Rollo::class);
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    // Solo una vez
    protected static function booted()
    {
        static::saving(function ($corte) {
            if ($corte->rollo) {
                $areaRollo = $corte->rollo->largo_metros * ($corte->rollo->ancho_mm / 1000);
                $areaUsada = $corte->largo_corte * $corte->ancho_corte * $corte->cantidad;
                $corte->desperdicio_metros = max(0, $areaRollo - $areaUsada);
            }
        });
    }
}