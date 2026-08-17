<?php

namespace App\Http\Controllers;

use App\Models\Rollo;
use App\Models\Pedido;
use App\Models\CorteOptimizado;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OptimizacionController extends Controller
{
    public function index()
    {
        $rollos = Rollo::whereIn('tipo_almacen', ['original', 'retazo'])
                       ->where('stock_disponible_metros', '>', 0)
                       ->with('articulo')
                       ->orderBy('tipo_almacen', 'desc')
                       ->get();
        $pedidos = Pedido::where('estado', 'pendiente')->with('articulo')->get();
        return view('optimizacion.index', compact('rollos', 'pedidos'));
    }

    public function getRollosPorPedido($pedidoId)
    {
        try {
            $pedido = Pedido::with('articulo')->findOrFail($pedidoId);
            if (!$pedido->articulo) {
                return response()->json([]);
            }

            $rollos = Rollo::where('articulo_id', $pedido->articulo_id)
                           ->where('stock_disponible_metros', '>', 0)
                           ->whereIn('tipo_almacen', ['original', 'retazo'])
                           ->select('id', 'codigo', 'largo_metros', 'ancho_mm', 'stock_disponible_metros')
                           ->orderBy('codigo')
                           ->get();

            $rollos->transform(function($rollo) {
                $rollo->stock_disponible_metros = (float) $rollo->stock_disponible_metros;
                $rollo->largo_metros = (float) $rollo->largo_metros;
                $rollo->ancho_mm = (int) $rollo->ancho_mm;
                return $rollo;
            });

            return response()->json($rollos);
        } catch (\Exception $e) {
            \Log::error('Error en getRollosPorPedido: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'rollo_id'  => 'required|exists:rollos,id',
            'pedido_id' => 'required|exists:pedidos,id',
        ]);

        $rollo  = Rollo::with('articulo')->find($request->rollo_id);
        $pedido = Pedido::with('articulo')->find($request->pedido_id);

        $permitirRotacion = $request->has('permitir_rotacion');

        $resultado = $this->optimizarCorte($rollo, $pedido, $permitirRotacion);

        if ($resultado['piezas_por_rollo'] == 0) {
            return redirect()->route('optimizar.index')
                ->with('error', 'No es posible colocar ninguna pieza de este pedido en el rollo seleccionado.')
                ->withInput();
        }

        session([
            'resultado' => $resultado,
            'rolloSeleccionado' => $rollo,
            'pedidoSeleccionado' => $pedido,
        ]);

        return redirect()->route('optimizar.resultado');
    }

    public function resultado()
    {
        $rollos = Rollo::whereIn('tipo_almacen', ['original', 'retazo'])
                       ->where('stock_disponible_metros', '>', 0)
                       ->with('articulo')
                       ->get();
        $pedidos = Pedido::where('estado', 'pendiente')->with('articulo')->get();

        $resultado = session('resultado');
        $rolloSeleccionado = session('rolloSeleccionado');
        $pedidoSeleccionado = session('pedidoSeleccionado');

        if (!$resultado || !$rolloSeleccionado || !$pedidoSeleccionado) {
            return redirect()->route('optimizar.index')
                ->with('error', 'No hay datos de optimización. Por favor, realiza un cálculo primero.');
        }

        $piezasMostrar = min($pedidoSeleccionado->cantidad_piezas, $resultado['piezas_por_rollo']);

        return view('optimizacion.resultado', compact(
            'rollos', 'pedidos', 'resultado', 'rolloSeleccionado', 'pedidoSeleccionado', 'piezasMostrar'
        ));
    }

    public function aplicar(Request $request)
    {
        $request->validate([
            'rollo_id'     => 'required|exists:rollos,id',
            'pedido_id'    => 'required|exists:pedidos,id',
            'distribucion' => 'required',
        ]);

        $rollo = Rollo::find($request->rollo_id);
        $pedido = Pedido::find($request->pedido_id);
        $distribucion = json_decode($request->distribucion, true);

        $resultado = session('resultado');
        if (!$resultado) {
            return redirect()->route('optimizar.index')
                ->with('error', 'No se encontró ningún cálculo de optimización. Vuelve a calcular.');
        }

        $largoPieza = $pedido->largo_solicitado;
        $anchoPieza = $pedido->ancho_solicitado;
        $cantidadSolicitada = $pedido->cantidad_piezas;
        $piezasPorRollo = $resultado['piezas_por_rollo'];
        $piezasAUsar = min($cantidadSolicitada, $piezasPorRollo);
        $columnas = $resultado['columnas'] ?? 1;
        $anchoPiezaMM = $anchoPieza * 1000;

        if ($piezasAUsar == 0) {
            return redirect()->route('optimizar.index')
                ->with('error', 'No caben piezas en este rollo.');
        }

        // 1. Calcular distribución real por filas
        $filasConPiezas = [];
        for ($i = 0; $i < $piezasAUsar; $i++) {
            $corte = $distribucion[$i];
            $fila = floor($i / $columnas);
            if (!isset($filasConPiezas[$fila])) {
                $filasConPiezas[$fila] = [];
            }
            $filasConPiezas[$fila][] = $corte;
        }
        $filasUsadas = count($filasConPiezas);

        // 2. Calcular área usada y retazo
        $areaUsada = 0;
        $cortesARealizar = [];
        $anchoSobranteMinimo = $rollo->ancho_mm;

        foreach ($filasConPiezas as $filaIndex => $piezasFila) {
            $numPiezasFila = count($piezasFila);
            $anchoOcupadoFila = $numPiezasFila * $anchoPiezaMM;
            $anchoRestanteFila = $rollo->ancho_mm - $anchoOcupadoFila;

            if ($anchoRestanteFila < $anchoSobranteMinimo) {
                $anchoSobranteMinimo = $anchoRestanteFila;
            }

            $areaFilaUsada = $numPiezasFila * ($largoPieza * ($anchoPiezaMM / 1000));
            $areaUsada += $areaFilaUsada;

            foreach ($piezasFila as $corte) {
                $cortesARealizar[] = $corte;
            }
        }

        // 3. Calcular el largo total usado y el retazo
        $largoTotalUsado = $filasUsadas * $largoPieza;
        $largoRestante = $rollo->largo_metros - $largoTotalUsado;
        $areaTotalOriginal = $rollo->largo_metros * ($rollo->ancho_mm / 1000);

        // Retazo calculado (aunque no se cree físicamente)
        $anchoSobranteMetros = $anchoSobranteMinimo / 1000;
        $retazoArea = $largoTotalUsado * $anchoSobranteMetros;
        $retazoPorcentaje = $areaTotalOriginal > 0 ? ($retazoArea / $areaTotalOriginal) * 100 : 0;

        // 4. Crear el retazo en inventario SOLO si es aprovechable
        $retazoCreado = null;
        $umbralMinimoArea = 0.5;   
        $umbralMinimoAncho = 50; 

        if ($retazoArea >= $umbralMinimoArea && $anchoSobranteMinimo >= $umbralMinimoAncho) {
            $codigoRetazo = $this->generarCodigoRetazo();
            $retazoCreado = Rollo::create([
                'codigo' => $codigoRetazo,
                'articulo_id' => $rollo->articulo_id,
                'largo_metros' => $largoTotalUsado,
                'ancho_mm' => $anchoSobranteMinimo,
                'stock_disponible_metros' => $retazoArea,
                'tipo_almacen' => 'retazo',
                'proveedor_id' => $rollo->proveedor_id,
                'fecha_ingreso' => now()->toDateString(),
                'observaciones' => "Retazo del rollo {$rollo->codigo} - Pedido #{$pedido->id} (ancho: {$anchoSobranteMinimo}mm)",
            ]);
        }

        // 5. Actualizar el rollo original 
        $rollo->largo_metros = max(0, $largoRestante);
        if ($rollo->largo_metros <= 0) {
            $rollo->stock_disponible_metros = 0;
            // SE ELIMINÓ: $rollo->ancho_mm = 0; -> !IMPORTANTE: NO BORRAR EL ANCHO HISTORICO DEL ROLLO!!
        } else {
            $rollo->stock_disponible_metros = $rollo->largo_metros * ($rollo->ancho_mm / 1000);
        }
        $rollo->save();

        // 6. Movimiento de inventario
        $notaDetallada = "Pedido #{$pedido->id} - ";
        $notaDetallada .= "{$piezasAUsar} banda(s) de ";
        $notaDetallada .= number_format($largoPieza, 2) . "m × " . number_format($anchoPieza * 1000, 0) . "mm ";
        $notaDetallada .= "(Área usada: " . number_format($areaUsada, 2) . " m²)";

        MovimientoInventario::create([
            'rollo_id' => $rollo->id,
            'pedido_id' => $pedido->id,
            'cliente_id' => $pedido->cliente_id,
            'tipo_movimiento' => 'salida',
            'cantidad' => $areaUsada,
            'usuario_id' => Auth::id(),
            'motivo' => $notaDetallada,
            'observaciones' => $notaDetallada,
        ]);

        // 7. Guardar cortes optimizados 
        // Ahora extrae las medidas efectivas del primer corte para guardarlas agrupadas
        $corteEfectivo = $cortesARealizar[0];
        
        CorteOptimizado::create([
            'rollo_id'          => $rollo->id,
            'pedido_id'         => $pedido->id,
            'largo_corte'       => $corteEfectivo['largo'],
            'ancho_corte'       => $corteEfectivo['ancho'],
            'cantidad'          => $piezasAUsar, // Se guarda 1 solo registro con el total de piezas
        ]);

        $pedido->estado = 'cortado';
        $pedido->save();

        session()->forget(['resultado', 'rolloSeleccionado', 'pedidoSeleccionado']);

        //  8. Mensaje de éxito con detalles 
        $mensaje = "Corte aplicado exitosamente.\n\n";
        $mensaje .= "Se cortaron {$piezasAUsar} pieza(s) de " . number_format($largoPieza, 2) . "m × " . number_format($anchoPieza * 1000, 0) . " mm.\n";
        $mensaje .= "Área total del rollo original: " . number_format($areaTotalOriginal, 2) . " m²\n";
        $mensaje .= "Área utilizada: " . number_format($areaUsada, 2) . " m²\n";

        // Solo muestra la información de retazo si realmente se generó
        if ($retazoArea > 0.001) {
            $mensaje .= "Retazo generado: " . number_format($retazoArea, 2) . " m² (" . number_format($retazoPorcentaje, 2) . "%)\n";
            if ($retazoCreado) {
                $mensaje .= "Retazo registrado en inventario: " . number_format($retazoCreado->largo_metros, 2) . " m × " . number_format($retazoCreado->ancho_mm, 0) . " mm (área: " . number_format($retazoCreado->stock_disponible_metros, 2) . " m²)\n";
            } else {
                $mensaje .= "Retazo no registrado en inventario (dimensiones muy pequeñas para reutilizar).\n";
            }
        } else {
            $mensaje .= "No se generó retazo (material completamente aprovechado).\n";
        }

        // Mensaje del rollo original
        if ($rollo->largo_metros <= 0 || $rollo->ancho_mm <= 0) {
            $mensaje .= "Rollo original: Completamente utilizado (stock agotado).\n";
        } else {
            $mensaje .= "Rollo original restante: " . number_format($rollo->largo_metros, 2) . " m × " . number_format($rollo->ancho_mm, 0) . " mm (área: " . number_format($rollo->stock_disponible_metros, 2) . " m²)\n";
        }

        return redirect()->route('optimizar.index')
            ->with('success', $mensaje);
    }

    private function generarCodigoRetazo()
    {
        $ultimoRetazo = Rollo::where('tipo_almacen', 'retazo')
                             ->orderBy('id', 'desc')
                             ->first();

        if ($ultimoRetazo) {
            preg_match('/R-(\d+)/', $ultimoRetazo->codigo, $matches);
            $nuevoNumero = isset($matches[1]) ? (int)$matches[1] + 1 : 1;
        } else {
            $nuevoNumero = 1;
        }

        $codigo = 'R-' . str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
        while (Rollo::where('codigo', $codigo)->exists()) {
            $nuevoNumero++;
            $codigo = 'R-' . str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
        }
        return $codigo;
    }

    private function optimizarCorte($rollo, $pedido, $permitirRotacion = true)
    {
        $anchoRollo = $rollo->ancho_mm / 1000;
        $largoRollo = $rollo->largo_metros;
        $areaRollo = $largoRollo * $anchoRollo;

        $largoPieza = $pedido->largo_solicitado;
        $anchoPieza = $pedido->ancho_solicitado;
        $cantidadSolicitada = $pedido->cantidad_piezas;

        $piezasLargo1 = floor($largoRollo / $largoPieza);
        $piezasAncho1 = floor($anchoRollo / $anchoPieza);
        $total1 = $piezasLargo1 * $piezasAncho1;
        $desperdicio1 = $areaRollo - ($total1 * $largoPieza * $anchoPieza);

        $piezasLargo2 = floor($largoRollo / $anchoPieza);
        $piezasAncho2 = floor($anchoRollo / $largoPieza);
        $total2 = $piezasLargo2 * $piezasAncho2;
        $desperdicio2 = $areaRollo - ($total2 * $largoPieza * $anchoPieza);

        if ($permitirRotacion && ($total2 > $total1 || ($total2 == $total1 && $desperdicio2 < $desperdicio1))) {
            $piezasLargo = $piezasLargo2;
            $piezasAncho = $piezasAncho2;
            $largoEf = $anchoPieza;
            $anchoEf = $largoPieza;
            $totalPiezas = $total2;
            $rotacion = 'Sí (pieza girada)';
        } else {
            $piezasLargo = $piezasLargo1;
            $piezasAncho = $piezasAncho1;
            $largoEf = $largoPieza;
            $anchoEf = $anchoPieza;
            $totalPiezas = $total1;
            $rotacion = 'No';
        }

        if ($totalPiezas == 0) {
            return [
                'piezas_por_rollo' => 0,
                'rollos_necesarios' => 0,
                'piezas_totales_obtenidas' => 0,
                'area_utilizada_m2' => 0,
                'area_total_usada_m2' => 0,
                'desperdicio_total_m2' => 0,
                'porcentaje_desperdicio' => 0,
                'rotacion' => 'No aplica',
                'distribucion' => [],
                'largo_pieza' => $largoPieza,
                'ancho_pieza' => $anchoPieza,
                'filas' => 0,
                'columnas' => 0,
            ];
        }

        $distribucion = [];
        for ($fila = 0; $fila < $piezasLargo; $fila++) {
            for ($col = 0; $col < $piezasAncho; $col++) {
                $distribucion[] = [
                    'x' => $fila * $largoEf,
                    'y' => $col * $anchoEf,
                    'largo' => $largoEf,
                    'ancho' => $anchoEf
                ];
            }
        }

        $areaUsada = $totalPiezas * ($largoEf * $anchoEf);
        $desperdicio = $areaRollo - $areaUsada;
        $porcentaje = ($areaRollo > 0) ? ($desperdicio / $areaRollo) * 100 : 0;
        $rollosNecesarios = ceil($cantidadSolicitada / $totalPiezas);

        return [
            'piezas_por_rollo' => $totalPiezas,
            'rollos_necesarios' => $rollosNecesarios,
            'piezas_totales_obtenidas' => $totalPiezas,
            'area_utilizada_m2' => $areaUsada,
            'area_total_usada_m2' => $areaRollo,
            'desperdicio_total_m2' => $desperdicio,
            'porcentaje_desperdicio' => round($porcentaje, 2),
            'rotacion' => $rotacion,
            'distribucion' => $distribucion,
            'largo_pieza' => $largoEf,
            'ancho_pieza' => $anchoEf,
            'filas' => $piezasLargo,
            'columnas' => $piezasAncho,
        ];
    }
}