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
        'precio_unitario',
    ];

    // Relación con rollos
    public function rollos()
    {
        return $this->hasMany(Rollo::class);
    }

    // Aquí se genera el código automáticamente
    protected static function booted()
    {
        static::creating(function ($articulo) {
            // Obtiene   el último código con formato ART-XXXX
            $ultimo = self::where('codigo', 'LIKE', 'ART-%')
                ->orderBy('id', 'desc')
                ->first();

            if ($ultimo) {
                // Extrae el número del último código y sumar 1
                $numero = intval(substr($ultimo->codigo, 4)) + 1;
            } else {
                $numero = 1;
            }

            // Asigna el código con ceros a la izquierda (4 dígitos)
            $articulo->codigo = 'ART-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        });
    }
}