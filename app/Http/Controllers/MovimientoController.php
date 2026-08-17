<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\MovimientoInventario;
use App\Models\Rollo;
use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovimientoController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $movements = MovimientoInventario::with(['user', 'rollo.articulo', 'pedido.cliente', 'cliente'])
                                        ->orderBy('created_at', 'desc')
                                        ->paginate(20);

        return view('movimientos.index', compact('movements'));
    }

    public function create()
    {
        $articulos = Articulo::orderBy('codigo')->get();

        $productsData = [];
        foreach ($articulos as $articulo) {
            $productsData[$articulo->id] = [
                'id' => $articulo->id,
                'descripcion' => $articulo->codigo . ' - ' . $articulo->nombre,
                'unidad_medida' => 'm²'
            ];
        }

        return view('movimientos.create', compact('productsData'));
    }

    public function createSalida()
    {
        $productos = Rollo::with('articulo')
                         ->where('stock_disponible_metros', '>', 0)
                         ->get()
                         ->map(function($rollo) {
                             return (object) [
                                 'id' => $rollo->id,
                                 'codigo' => $rollo->codigo,
                                 'descripcion' => $rollo->codigo . ' - ' . ($rollo->articulo->nombre ?? 'N/A'),
                                 'unidad_medida' => 'm²',
                                 'largo_metros' => (float) $rollo->largo_metros,
                                 'ancho_mm' => (int) $rollo->ancho_mm,
                             ];
                         });

        $productsData = [];
        foreach ($productos as $producto) {
            $productsData[$producto->id] = (array) $producto;
        }

        $clientes = Cliente::pluck('nombre', 'id')->toArray();

        $stockData = Rollo::where('stock_disponible_metros', '>', 0)
                         ->pluck('stock_disponible_metros', 'id')
                         ->toArray();

        return view('movimientos.createSalida', compact('productsData', 'clientes', 'stockData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'articulo_id' => 'required|exists:articulos,id',
            'largo_m' => 'required|numeric|min:0.01',
            'ancho_mm' => 'required|numeric|min:1',
            'movement_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $area = $request->largo_m * ($request->ancho_mm / 1000);
        $codigo = $this->generarCodigoRollo();

        $rollo = Rollo::create([
            'codigo' => $codigo,
            'articulo_id' => $request->articulo_id,
            'largo_metros' => $request->largo_m,
            'ancho_mm' => $request->ancho_mm,
            'stock_disponible_metros' => $area,
            'tipo_almacen' => 'original',
            'fecha_ingreso' => now(),
        ]);

        $notaBase = $request->notes ?: '';
        $detalleMaterial = "Material: " . number_format($request->largo_m, 2) . "m × " . number_format($request->ancho_mm, 0) . "mm (Área: " . number_format($area, 2) . " m²)";
        $observaciones = $notaBase ? $notaBase . " | " . $detalleMaterial : $detalleMaterial;

        MovimientoInventario::create([
            'rollo_id' => $rollo->id,
            'tipo_movimiento' => 'entrada',
            'cantidad' => $area,
            'usuario_id' => Auth::id(),
            'observaciones' => $observaciones,
            'fecha_movimiento' => $request->movement_date,
        ]);

        return redirect()->route('movements.index')
                         ->with('success_modal', 'Entrada registrada correctamente. Rollo creado: ' . $codigo);
    }

    public function storeSalida(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clientes,id',
            'product_id' => 'required|exists:rollos,id',
            'quantity' => 'required|numeric|min:0.01',
            'movement_date' => 'required|date',
            'notes' => 'nullable|string',
            'largo_retirar' => 'nullable|numeric|min:0',
            'ancho_retirar' => 'nullable|numeric|min:0',
        ]);

        $rollo = Rollo::findOrFail($request->product_id);

        // Si se enviaron largo y ancho, calcular el área
        if ($request->filled('largo_retirar') && $request->filled('ancho_retirar')) {
            $areaRetirar = $request->largo_retirar * ($request->ancho_retirar / 1000);
            $largoRetirar = $request->largo_retirar;
            $anchoRetirar = $request->ancho_retirar;
        } else {
            $areaRetirar = $request->quantity;
            $largoRetirar = null;
            $anchoRetirar = null;
        }

        // Verificar stock
        if ($rollo->stock_disponible_metros < $areaRetirar) {
            return back()->withErrors(['quantity' => 'Stock insuficiente. Disponible: ' . $rollo->stock_disponible_metros . ' m²'])
                         ->withInput();
        }

        // Guardar dimensiones originales en observaciones
        $largoOriginal = $rollo->largo_metros;
        $anchoOriginal = $rollo->ancho_mm / 1000;
        $dimensionesOriginales = json_encode([
            'largo' => $largoOriginal,
            'ancho' => $anchoOriginal,
        ]);

        // Calcular nuevas dimensiones
        $areaOriginal = $largoOriginal * $anchoOriginal;
        $areaRestante = $areaOriginal - $areaRetirar;

        if ($areaRestante <= 0) {
            // Si el stock queda en 0, pone ambas dimensiones a cero
            $nuevoLargo = 0;
            $nuevoAncho = 0;
        } else {
            // Calcula el nuevo ancho (manteniendo el largo original)
            $nuevoAncho = $areaRestante / $largoOriginal;
            if ($nuevoAncho < 0) $nuevoAncho = 0;

            // Si el nuevo ancho es mayor o igual al original, significa que se redujo el largo
            if ($nuevoAncho >= $anchoOriginal) {
                $nuevoAncho = $anchoOriginal;
                $nuevoLargo = $areaRestante / $anchoOriginal;
            } else {
                $nuevoLargo = $largoOriginal;
            }
        }

        $nuevoLargo = max(0, $nuevoLargo);
        $nuevoAncho = max(0, $nuevoAncho);
        $nuevoArea = $nuevoLargo * $nuevoAncho;

        // Crear pedido
        $pedido = Pedido::create([
            'cliente_id' => $request->client_id,
            'articulo_id' => $rollo->articulo_id,
            'largo_solicitado' => 0,
            'ancho_solicitado' => 0,
            'cantidad_piezas' => 1,
            'estado' => 'cortado',
            'observaciones' => 'Salida directa de inventario - ' . ($request->notes ?? ''),
        ]);

        // Nota salida
        $notaBase = $request->notes ?: '';

        if ($largoRetirar && $anchoRetirar) {
            $detalleRetirado = "Área: " . number_format($areaRetirar, 2) . " m² (" . number_format($largoRetirar, 2) . "m × " . number_format($anchoRetirar, 0) . "mm)";
        } else {
            $detalleRetirado = "Área: " . number_format($areaRetirar, 2) . " m²";
        }

        $detalleRolloOriginal = "Rollo original: " . number_format($largoOriginal, 2) . "m × " . number_format($anchoOriginal * 1000, 0) . "mm";
        $observaciones = "Retirado: " . $detalleRetirado . " | " . $detalleRolloOriginal;
        if ($notaBase) {
            $observaciones = $notaBase . " | " . $observaciones;
        }
        $observaciones .= "\n[DIMENSIONES_ORIGINALES: {$dimensionesOriginales}]";

        MovimientoInventario::create([
            'rollo_id' => $rollo->id,
            'pedido_id' => $pedido->id,
            'tipo_movimiento' => 'salida',
            'cantidad' => $areaRetirar,
            'usuario_id' => Auth::id(),
            'observaciones' => $observaciones,
            'fecha_movimiento' => $request->movement_date,
        ]);

        // Actualizar rollo
        $rollo->largo_metros = $nuevoLargo;
        $rollo->ancho_mm = $nuevoAncho * 1000;
        $rollo->stock_disponible_metros = $nuevoArea;
        $rollo->save();

        return redirect()->route('movements.index')
            ->with('success_modal', 'Salida registrada correctamente. Nuevo rollo: ' . number_format($nuevoLargo, 2) . 'm × ' . number_format($nuevoAncho * 1000, 0) . 'mm (área: ' . number_format($nuevoArea, 2) . ' m²)');
    }

    public function edit($id)
    {
        $movement = MovimientoInventario::findOrFail($id);
        $this->authorize('update', $movement);

        if (!in_array($movement->tipo_movimiento, ['entrada', 'salida'])) {
            return redirect()->route('movements.index')
                            ->with('error_modal', 'Los ajustes no se pueden editar.');
        }

        $productos = Rollo::with('articulo')->get()
                ->map(function($rollo) {
                    return (object) [
                        'id' => $rollo->id,
                        'codigo' => $rollo->codigo,
                        'descripcion' => $rollo->codigo . ' - ' . ($rollo->articulo->nombre ?? 'N/A'),
                        'unidad_medida' => 'm²',
                        'largo_metros' => $rollo->largo_metros,
                        'ancho_mm' => $rollo->ancho_mm,
                        'stock_disponible_metros' => $rollo->stock_disponible_metros,
                    ];
                });

        $productsData = [];
        foreach ($productos as $producto) {
            $productsData[$producto->id] = (array) $producto;
        }

        $clientes = Cliente::pluck('nombre', 'id')->toArray();

        return view('movimientos.edit', compact('movement', 'productsData', 'clientes'));
    }

    public function update(Request $request, $id)
    {
        $movement = MovimientoInventario::findOrFail($id);
        $this->authorize('update', $movement);

        if (!in_array($movement->tipo_movimiento, ['entrada', 'salida'])) {
            return redirect()->route('movements.index')
                            ->with('error_modal', 'Los ajustes no se pueden editar.');
        }

        $request->validate([
            'product_id' => 'required|exists:rollos,id',
            'quantity' => 'required|numeric|min:0.01',
            'movement_date' => 'required|date',
            'notes' => 'nullable|string',
            'largo_retirar' => 'nullable|numeric|min:0',
            'ancho_retirar' => 'nullable|numeric|min:0',
        ]);

        if ($movement->tipo_movimiento === 'salida') {
            $request->validate([
                'client_id' => 'required|exists:clientes,id',
            ]);
        }

        $rollo = Rollo::findOrFail($request->product_id);

        // Revertir efecto anterior
        if ($movement->tipo_movimiento === 'entrada') {
            $rollo->stock_disponible_metros -= $movement->cantidad;
            $rollo->save();
        } elseif ($movement->tipo_movimiento === 'salida') {
            // Recuperar dimensiones originales
            preg_match('/\[DIMENSIONES_ORIGINALES:\s*({[^}]+})\]/', $movement->observaciones ?? '', $matches);
            if (isset($matches[1])) {
                $dimensiones = json_decode($matches[1], true);
                $largoOriginal = $dimensiones['largo'] ?? $rollo->largo_metros;
                $anchoOriginal = $dimensiones['ancho'] ?? ($rollo->ancho_mm / 1000);
            } else {
                $largoOriginal = $rollo->largo_metros;
                $anchoOriginal = $rollo->ancho_mm / 1000;
            }

            // Restaurar dimensiones originales
            $rollo->largo_metros = $largoOriginal;
            $rollo->ancho_mm = $anchoOriginal * 1000;
            $rollo->stock_disponible_metros += $movement->cantidad;
            $rollo->save();

            // Verificar si se enviaron dimensiones para recalcular
            if ($request->filled('largo_retirar') && $request->filled('ancho_retirar')) {
                $areaRetirar = $request->largo_retirar * ($request->ancho_retirar / 1000);
            } else {
                $areaRetirar = $request->quantity;
            }

            // Validar que no exceda el stock disponible
            $areaOriginal = $largoOriginal * $anchoOriginal;
            if ($areaRetirar > $areaOriginal) {
                return back()->withErrors(['quantity' => 'La cantidad excede el stock disponible. Stock disponible: ' . $areaOriginal . ' m²'])
                             ->withInput();
            }

            // Recalcular nuevas dimensiones
            $areaRestante = $areaOriginal - $areaRetirar;

            if ($areaRestante <= 0) {
                // Si el stock queda en 0, pone ambas dimensiones a cero
                $nuevoLargo = 0;
                $nuevoAncho = 0;
            } else {
                // Calcula el nuevo ancho (manteniendo el largo original)
                $nuevoAncho = $areaRestante / $largoOriginal;
                if ($nuevoAncho < 0) $nuevoAncho = 0;

                // Si el nuevo ancho es mayor o igual al original, significa que se redujo el largo
                if ($nuevoAncho >= $anchoOriginal) {
                    $nuevoAncho = $anchoOriginal;
                    $nuevoLargo = $areaRestante / $anchoOriginal;
                } else {
                    $nuevoLargo = $largoOriginal;
                }
            }

            $nuevoLargo = max(0, $nuevoLargo);
            $nuevoAncho = max(0, $nuevoAncho);
            $nuevoArea = $nuevoLargo * $nuevoAncho;

            // Actualizar rollo
            $rollo->largo_metros = $nuevoLargo;
            $rollo->ancho_mm = $nuevoAncho * 1000;
            $rollo->stock_disponible_metros = $nuevoArea;
            $rollo->save();

            // Actualizar la cantidad del movimiento con el área calculada o la manual
            $request->merge(['quantity' => $areaRetirar]);
        }

        // Guardar observaciones (limpias)
        $observaciones = $request->notes;
        preg_match('/\[DIMENSIONES_ORIGINALES:\s*{[^}]+\}\]/', $movement->observaciones ?? '', $matches);
        if (isset($matches[0])) {
            $observaciones = $request->notes . "\n" . $matches[0];
        }

        // Actualizar el movimiento
        $movement->update([
            'rollo_id' => $request->product_id,
            'cantidad' => $request->quantity,
            'fecha_movimiento' => $request->movement_date,
            'observaciones' => $observaciones,
        ]);

        if ($movement->tipo_movimiento === 'salida' && $movement->pedido) {
            $movement->pedido->update([
                'cliente_id' => $request->client_id,
            ]);
        }

        return redirect()->route('movements.index')
                         ->with('success_modal', 'Movimiento actualizado correctamente.');
    }

    public function destroy($id)
    {
        $movement = MovimientoInventario::findOrFail($id);
        $this->authorize('delete', $movement);

        $rollo = Rollo::findOrFail($movement->rollo_id);

        if ($movement->tipo_movimiento === 'entrada') {
            $rollo->stock_disponible_metros -= $movement->cantidad;
        } elseif ($movement->tipo_movimiento === 'salida') {
            $rollo->stock_disponible_metros += $movement->cantidad;
        }

        $rollo->save();

        if ($movement->tipo_movimiento === 'salida' && $movement->pedido) {
            $movement->pedido->delete();
        }

        $movement->delete();

        return redirect()->route('movements.index')
                         ->with('success_modal', 'Movimiento eliminado correctamente.');
    }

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