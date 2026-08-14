<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rollo extends Model
{
    use HasFactory;

    protected $table = 'rollos';

    protected $fillable = [
        'codigo',
        'tipo_almacen',
        'articulo_id',
        'largo_metros',
        'ancho_mm',
        'stock_disponible_metros',
        'fecha_ingreso',
        'rollo_padre_id',
    ];

    // Relación: un rollo pertenece a un artículo
    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }

    //Accesor: obtiene el ancho en metros (para cálculos)
    public function getAnchoMetrosAttribute()
    {
        return $this->ancho_mm / 1000;
    }

    // Accesor: área total en metros cuadrados
    public function getAreaTotalAttribute()
    {
        return $this->largo_metros * ($this->ancho_mm / 1000);
    }

    // Relación con cortes optimizados
    public function cortesOptimizados()
    {
        return $this->hasMany(CorteOptimizado::class);
    }

    // Eventos del modelo
    public static function boot()
    {
        parent::boot();

        static::saving(function ($rollo) {
            if ($rollo->stock_disponible_metros > $rollo->area_total) {
                throw new \Exception('El stock disponible no puede ser mayor al área total del rollo.');
            }
        });
    }
        // Relación con el rollo padre (de donde se originó)
    public function rolloPadre()
    {
        return $this->belongsTo(Rollo::class, 'rollo_padre_id');
    }

    // Relación con los rollos hijos (retazos creados a partir de este)
    public function rollosHijos()
    {
        return $this->hasMany(Rollo::class, 'rollo_padre_id');
    }
    public function scopeConStock($query)
    {
        return $query->where('stock_disponible_metros', '>', 0);
    }
}