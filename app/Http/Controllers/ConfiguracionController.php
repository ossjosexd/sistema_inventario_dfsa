<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracionController extends Controller
{
    public function empresa()
    {
        $configs = Configuracion::where('grupo', 'empresa')->get()->keyBy('clave');
        return view('configuraciones.empresa', compact('configs'));
    }

    public function guardarEmpresa(Request $request)
    {
        $request->validate([
            'empresa_nombre' => 'required|string|max:255',
            'empresa_rif'    => 'nullable|string|max:20',
            'empresa_direccion' => 'nullable|string',
            'empresa_telefono' => 'nullable|string|max:50',
            'empresa_email'    => 'nullable|email|max:255',
            'empresa_logo'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

                if ($request->hasFile('empresa_logo')) {
            $path = $request->file('empresa_logo')->store('logos', 'public');
            $oldLogo = Configuracion::get('empresa_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $this->guardarConfig('empresa_logo', $path, 'archivo', 'empresa', 'Logo de la empresa');
        }

        $this->guardarConfig('empresa_nombre', $request->empresa_nombre, 'texto', 'empresa', 'Nombre de la empresa');
        $this->guardarConfig('empresa_rif', $request->empresa_rif, 'texto', 'empresa', 'RIF');
        $this->guardarConfig('empresa_direccion', $request->empresa_direccion, 'texto', 'empresa', 'Dirección');
        $this->guardarConfig('empresa_telefono', $request->empresa_telefono, 'texto', 'empresa', 'Teléfono');
        $this->guardarConfig('empresa_email', $request->empresa_email, 'texto', 'empresa', 'Email');

        return redirect()->route('configuraciones.empresa')->with('success', 'Datos de empresa guardados.');
    }

    public function parametros()
    {
        $configs = Configuracion::where('grupo', 'parametros')->get()->keyBy('clave');
        return view('configuraciones.parametros', compact('configs'));
    }

    public function guardarParametros(Request $request)
    {
        $request->validate([
            'unidad_defecto'      => 'nullable|string|max:10',
            'formato_fecha'       => 'nullable|string|max:20',
            'stock_minimo_alerta' => 'nullable|numeric|min:0',
        ]);

        $this->guardarConfig('unidad_defecto', $request->unidad_defecto, 'texto', 'parametros', 'Unidad de medida por defecto');
        $this->guardarConfig('formato_fecha', $request->formato_fecha, 'texto', 'parametros', 'Formato de fecha');
        $this->guardarConfig('stock_minimo_alerta', $request->stock_minimo_alerta, 'numero', 'parametros', 'Stock mínimo para alerta');

        return redirect()->route('configuraciones.parametros')->with('success', 'Parámetros guardados.');
    }

    private function guardarConfig($clave, $valor, $tipo, $grupo, $etiqueta)
    {
        Configuracion::updateOrCreate(
            ['clave' => $clave],
            ['valor' => $valor, 'tipo' => $tipo, 'grupo' => $grupo, 'etiqueta' => $etiqueta]
        );
    }
}
