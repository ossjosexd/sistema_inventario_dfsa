<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Configuracion;

class ConfiguracionesSeeder extends Seeder
{
    public function run()
    {
        $configs = [
            // Datos de empresa (vacíos por defecto)
            ['clave' => 'empresa_nombre', 'valor' => '', 'tipo' => 'texto', 'grupo' => 'empresa', 'etiqueta' => 'Nombre de la empresa'],
            ['clave' => 'empresa_rif', 'valor' => '', 'tipo' => 'texto', 'grupo' => 'empresa', 'etiqueta' => 'RIF'],
            ['clave' => 'empresa_direccion', 'valor' => '', 'tipo' => 'texto', 'grupo' => 'empresa', 'etiqueta' => 'Dirección'],
            ['clave' => 'empresa_telefono', 'valor' => '', 'tipo' => 'texto', 'grupo' => 'empresa', 'etiqueta' => 'Teléfono'],
            ['clave' => 'empresa_email', 'valor' => '', 'tipo' => 'texto', 'grupo' => 'empresa', 'etiqueta' => 'Email'],
            ['clave' => 'empresa_logo', 'valor' => '', 'tipo' => 'archivo', 'grupo' => 'empresa', 'etiqueta' => 'Logo'],
            // Parámetros generales
            ['clave' => 'unidad_defecto', 'valor' => 'm²', 'tipo' => 'texto', 'grupo' => 'parametros', 'etiqueta' => 'Unidad por defecto'],
            ['clave' => 'formato_fecha', 'valor' => 'd/m/Y', 'tipo' => 'texto', 'grupo' => 'parametros', 'etiqueta' => 'Formato de fecha'],
            ['clave' => 'stock_minimo_alerta', 'valor' => '10', 'tipo' => 'numero', 'grupo' => 'parametros', 'etiqueta' => 'Stock mínimo para alerta'],
        ];

        foreach ($configs as $config) {
            Configuracion::updateOrCreate(['clave' => $config['clave']], $config);
        }
    }
}