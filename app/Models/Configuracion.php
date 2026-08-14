<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    use HasFactory;

    protected $table = 'configuraciones';

    protected $fillable = ['clave', 'valor', 'tipo', 'grupo', 'etiqueta'];

    // Obtiene un valor de configuración por su clave
    public static function get($clave, $default = null)
    {
        $config = self::where('clave', $clave)->first();
        if (!$config) {
            return $default;
        }
        return $config->valor;
    }
}