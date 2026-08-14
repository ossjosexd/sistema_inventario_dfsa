<?php

namespace App\Http\Controllers;

use App\Models\Rollo;
use App\Models\Articulo;
use App\Models\CorteOptimizado;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventarioController extends Controller
{
    //  Lista los rollos con opción de filtrar por tipo y para mostrar agotados
        public function index(Request $request)
    {
        $query = Rollo::with('articulo');

        if ($request->filled('tipo')) {
            $query->where('tipo_almacen', $request->tipo);
        } else {
            $query->whereIn('tipo_almacen', ['original', 'retazo']);
        }

        if (!$request->has('mostrar_agotados')) {
            $query->where('stock_disponible_metros', '>', 0);
        }

        $rollos = $query->orderBy('id', 'desc')->get();

        return view('inventario.index', compact('rollos'));
    }

    // Muestra el formulario para crear un nuevo rollo
    public function create()
    {
        $articulos = Articulo::all();
        // Genera el codigo automatico para mostrar en el formulario
        $codigoAutomatico = $this->generarCodigoRollo();
        return view('inventario.create', compact('articulos', 'codigoAutomatico'));
    }

    // Almacenar un nuevo rollo en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'articulo_id'   => 'required|exists:articulos,id',
            'largo_metros'  => 'required|numeric|min:0.01',
            'ancho_mm'      => 'required|integer|min:1',
        ]);

        // Genera el codigo automaticamente "no se toma del request"
        $codigo = $this->generarCodigoRollo();
        $area = $request->largo_metros * ($request->ancho_mm / 1000);

        $rollo = Rollo::create([
            'codigo'                  => $codigo,
            'tipo_almacen'            => 'original',
            'articulo_id'             => $request->articulo_id,
            'largo_metros'            => $request->largo_metros,
            'ancho_mm'                => $request->ancho_mm,
            'stock_disponible_metros' => $area,
            'fecha_ingreso'           => now(),
        ]);

        MovimientoInventario::create([
            'rollo_id'      => $rollo->id,
            'tipo_movimiento' => 'entrada',
            'cantidad'      => $area,
            'usuario_id'    => Auth::id(),
            'observaciones' => 'Ingreso manual de inventario',
            'fecha_movimiento' => now(),
        ]);

        return redirect()->route('inventario.index')
                         ->with('success_modal', 'Rollo ingresado correctamente. Código: ' . $codigo);
    }

    // Mostrar formulario para editar un rollo existente
    public function edit($id)
    {
        $rollo = Rollo::findOrFail($id);
        $articulos = Articulo::all();
        return view('inventario.edit', compact('rollo', 'articulos'));
    }

    // Actualizar un rollo existente
    public function update(Request $request, $id)
    {
        $rollo = Rollo::findOrFail($id);

        $request->validate([
            'articulo_id'   => 'required|exists:articulos,id',
            'largo_metros'  => 'required|numeric|min:0.01',
            'ancho_mm'      => 'required|integer|min:1',
        ]);

        $area = $request->largo_metros * ($request->ancho_mm / 1000);

        // No actualizar el código, solo las dimensiones y stock
        $rollo->update([
            'articulo_id'             => $request->articulo_id,
            'largo_metros'            => $request->largo_metros,
            'ancho_mm'                => $request->ancho_mm,
            'stock_disponible_metros' => $area,
        ]);

        return redirect()->route('inventario.index')
                         ->with('success_modal', 'Rollo actualizado correctamente.');
    }

    // Eliminar un rollo (solo si no tiene cortes asociados)
    public function destroy($id)
    {
        $rollo = Rollo::findOrFail($id);
        $this->authorize('delete', $rollo);

        $tieneCortes = CorteOptimizado::where('rollo_id', $id)->exists();

        if ($tieneCortes) {
            return redirect()->route('inventario.index')
                ->with('error_modal', 'No se puede eliminar este rollo porque está asociado a uno o más cortes realizados.');
        }

        MovimientoInventario::where('rollo_id', $id)->delete();
        $rollo->delete();

        return redirect()->route('inventario.index')
            ->with('success_modal', 'Rollo eliminado correctamente.');
    }

    // Genera un codigo de rollo único (formato R-XXXX)
    private function generarCodigoRollo()
    {
        $ultimo = Rollo::where('codigo', 'like', 'R-%')
                       ->orderBy('codigo', 'desc')
                       ->first();

        if ($ultimo) {
            preg_match('/R-(\d+)/', $ultimo->codigo, $matches);
            $numero = isset($matches[1]) ? (int)$matches[1] + 1 : 1;
        } else {
            $numero = 1;
        }

        $codigo = 'R-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        while (Rollo::where('codigo', $codigo)->exists()) {
            $numero++;
            $codigo = 'R-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        }

        return $codigo;
    }
}