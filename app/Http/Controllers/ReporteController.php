<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\Rollo;
use App\Models\Cliente;
use App\Models\Articulo;
use App\Models\Pedido;
use App\Models\CorteOptimizado;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    // MOVIMIENTOS
    public function movimientos(Request $request)
    {
        $query = MovimientoInventario::with(['user', 'rollo.articulo', 'pedido.cliente', 'cliente']);
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }
        if ($request->filled('tipo')) {
            $query->where('tipo_movimiento', $request->tipo);
        }
        if ($request->filled('cliente_id')) {
            $query->where(function($q) use ($request) {
                $q->whereHas('pedido', function($sub) use ($request) {
                    $sub->where('cliente_id', $request->cliente_id);
                })->orWhere('cliente_id', $request->cliente_id);
            });
        }
        if ($request->filled('articulo_id')) {
            $query->whereHas('rollo.articulo', function($q) use ($request) {
                $q->where('id', $request->articulo_id);
            });
        }
        $movimientos = $query->orderBy('created_at', 'desc')->paginate(20);
        $clientes = Cliente::orderBy('nombre')->pluck('nombre', 'id');
        $articulos = Articulo::orderBy('nombre')->pluck('nombre', 'id');
        return view('reportes.movimientos', compact('movimientos', 'clientes', 'articulos'));
    }

    public function exportMovimientosPdf(Request $request)
    {
        $movimientos = $this->getMovimientosQuery($request)->get();
        $filtros = $request->all();
        $pdf = Pdf::loadView('reportes.pdf.movimientos', compact('movimientos', 'filtros'));
        return $pdf->setPaper('A4', 'landscape')->download('movimientos.pdf');
    }

    public function exportMovimientosCsv(Request $request)
    {
        $movimientos = $this->getMovimientosQuery($request)->get();
        return $this->csvResponse($movimientos, 'movimientos', [
            'Fecha', 'Tipo', 'Producto', 'Rollo', 'Cantidad (m²)', 'Usuario', 'Cliente', 'Observaciones'
        ], function($mov) {
            $cliente = $mov->cliente ? $mov->cliente->nombre : ($mov->pedido?->cliente?->nombre ?? 'N/A');
            return [
                $mov->created_at->format('d/m/Y H:i'),
                ucfirst($mov->tipo_movimiento),
                optional($mov->rollo->articulo)->nombre ?? 'N/A',
                optional($mov->rollo)->codigo ?? 'N/A',
                number_format($mov->cantidad, 2),
                optional($mov->user)->name ?? 'N/A',
                $cliente,
                $mov->observaciones ?? '',
            ];
        });
    }

    public function exportMovimientosExcel(Request $request)
    {
        $movimientos = $this->getMovimientosQuery($request)->get();
        $filtros = $request->all();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="movimientos_' . date('Y-m-d_His') . '.xls"');
        header('Cache-Control: max-age=0');
        return view('reportes.excel.movimientos', compact('movimientos', 'filtros'));
    }

    private function getMovimientosQuery($request)
    {
        $query = MovimientoInventario::with(['user', 'rollo.articulo', 'pedido.cliente', 'cliente']);
        if ($request->filled('fecha_desde')) $query->whereDate('created_at', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta')) $query->whereDate('created_at', '<=', $request->fecha_hasta);
        if ($request->filled('tipo')) $query->where('tipo_movimiento', $request->tipo);
        if ($request->filled('cliente_id')) {
            $query->where(function($q) use ($request) {
                $q->whereHas('pedido', fn($s) => $s->where('cliente_id', $request->cliente_id))
                  ->orWhere('cliente_id', $request->cliente_id);
            });
        }
        if ($request->filled('articulo_id')) {
            $query->whereHas('rollo.articulo', fn($q) => $q->where('id', $request->articulo_id));
        }
        return $query->orderBy('created_at', 'desc');
    }

    // CLIENTES
    public function clientes(Request $request)
    {
        $query = Cliente::withCount('pedidos');
        if ($request->filled('search')) {
            $query->where('nombre', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('codigo', 'LIKE', '%' . $request->search . '%');
        }
        $clientes = $query->orderBy('nombre')->paginate(20);
        return view('reportes.clientes', compact('clientes'));
    }

    public function exportClientesPdf(Request $request)
    {
        $clientes = $this->getClientesQuery($request)->get();
        $filtros = $request->all();
        $pdf = Pdf::loadView('reportes.pdf.clientes', compact('clientes', 'filtros'));
        return $pdf->setPaper('A4', 'landscape')->download('clientes.pdf');
    }

    public function exportClientesCsv(Request $request)
    {
        $clientes = $this->getClientesQuery($request)->get();
        return $this->csvResponse($clientes, 'clientes', [
            'Código', 'Nombre', 'Email', 'Teléfono', 'Dirección', 'Total Pedidos', 'Fecha Creación'
        ], function($c) {
            return [
                $c->codigo,
                $c->nombre,
                $c->email ?? 'N/A',
                $c->telefono ?? 'N/A',
                $c->direccion ?? 'N/A',
                $c->pedidos_count,
                $c->created_at->format('d/m/Y'),
            ];
        });
    }

    public function exportClientesExcel(Request $request)
    {
        $clientes = $this->getClientesQuery($request)->get();
        $filtros = $request->all();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="clientes_' . date('Y-m-d_His') . '.xls"');
        header('Cache-Control: max-age=0');
        return view('reportes.excel.clientes', compact('clientes', 'filtros'));
    }

    private function getClientesQuery($request)
    {
        $query = Cliente::withCount('pedidos');
        if ($request->filled('search')) {
            $query->where('nombre', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('codigo', 'LIKE', '%' . $request->search . '%');
        }
        return $query->orderBy('nombre');
    }

    // PEDIDOS
    public function pedidos(Request $request)
    {
        $query = Pedido::with(['cliente', 'articulo']);
        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }
        $pedidos = $query->orderBy('created_at', 'desc')->paginate(20);
        $clientes = Cliente::orderBy('nombre')->pluck('nombre', 'id');
        return view('reportes.pedidos', compact('pedidos', 'clientes'));
    }

    public function exportPedidosPdf(Request $request)
    {
        $pedidos = $this->getPedidosQuery($request)->get();
        $filtros = $request->all();
        $pdf = Pdf::loadView('reportes.pdf.pedidos', compact('pedidos', 'filtros'));
        return $pdf->setPaper('A4', 'landscape')->download('pedidos.pdf');
    }

    public function exportPedidosCsv(Request $request)
    {
        $pedidos = $this->getPedidosQuery($request)->get();
        return $this->csvResponse($pedidos, 'pedidos', [
            'ID', 'Cliente', 'Artículo', 'Largo (m)', 'Ancho (mm)', 'Cantidad', 'Estado', 'Fecha'
        ], function($p) {
            return [
                $p->id,
                $p->cliente->nombre ?? 'N/A',
                $p->articulo->nombre ?? 'N/A',
                number_format($p->largo_solicitado, 2),
                number_format($p->ancho_solicitado * 1000, 0),
                $p->cantidad_piezas,
                ucfirst($p->estado),
                $p->created_at->format('d/m/Y'),
            ];
        });
    }

    public function exportPedidosExcel(Request $request)
    {
        $pedidos = $this->getPedidosQuery($request)->get();
        $filtros = $request->all();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="pedidos_' . date('Y-m-d_His') . '.xls"');
        header('Cache-Control: max-age=0');
        return view('reportes.excel.pedidos', compact('pedidos', 'filtros'));
    }

    private function getPedidosQuery($request)
    {
        $query = Pedido::with(['cliente', 'articulo']);
        if ($request->filled('cliente_id')) $query->where('cliente_id', $request->cliente_id);
        if ($request->filled('estado')) $query->where('estado', $request->estado);
        if ($request->filled('fecha_desde')) $query->whereDate('created_at', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta')) $query->whereDate('created_at', '<=', $request->fecha_hasta);
        return $query->orderBy('created_at', 'desc');
    }

    // ARTÍCULOS
    public function articulos(Request $request)
    {
        $query = Articulo::withCount('rollos');
        if ($request->filled('search')) {
            $query->where('nombre', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('codigo', 'LIKE', '%' . $request->search . '%');
        }
        $articulos = $query->orderBy('nombre')->paginate(20);
        return view('reportes.articulos', compact('articulos'));
    }

    public function exportArticulosPdf(Request $request)
    {
        $articulos = $this->getArticulosQuery($request)->get();
        $filtros = $request->all();
        $pdf = Pdf::loadView('reportes.pdf.articulos', compact('articulos', 'filtros'));
        return $pdf->setPaper('A4', 'landscape')->download('articulos.pdf');
    }

    public function exportArticulosCsv(Request $request)
    {
        $articulos = $this->getArticulosQuery($request)->get();
        return $this->csvResponse($articulos, 'articulos', [
            'Código', 'Nombre', 'Descripción', 'Unidad', 'Total Rollos', 'Fecha Creación'
        ], function($a) {
            return [
                $a->codigo,
                $a->nombre,
                $a->descripcion ?? 'N/A',
                ucfirst($a->unidad_medida),
                $a->rollos_count,
                $a->created_at->format('d/m/Y'),
            ];
        });
    }

    public function exportArticulosExcel(Request $request)
    {
        $articulos = $this->getArticulosQuery($request)->get();
        $filtros = $request->all();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="articulos_' . date('Y-m-d_His') . '.xls"');
        header('Cache-Control: max-age=0');
        return view('reportes.excel.articulos', compact('articulos', 'filtros'));
    }

    private function getArticulosQuery($request)
    {
        $query = Articulo::withCount('rollos');
        if ($request->filled('search')) {
            $query->where('nombre', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('codigo', 'LIKE', '%' . $request->search . '%');
        }
        return $query->orderBy('nombre');
    }

    // OPTIMIZACIÓN (CORTES)
    public function optimizacion(Request $request)
    {
        $query = CorteOptimizado::with(['rollo.articulo', 'pedido.cliente']);

        // Filtros existentes
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }
        if ($request->filled('pedido_id')) {
            $query->where('pedido_id', $request->pedido_id);
        }

        // cliente y artículo
        if ($request->filled('cliente_id')) {
            $query->whereHas('pedido.cliente', function($q) use ($request) {
                $q->where('id', $request->cliente_id);
            });
        }
        if ($request->filled('articulo_id')) {
            $query->whereHas('rollo.articulo', function($q) use ($request) {
                $q->where('id', $request->articulo_id);
            });
        }

        // Obtiene todos los registros (sin paginar) para estadísticas globales
        $todos = $query->get();

        // Paginación para la tabla (20 por página)
        $cortes = $query->orderBy('created_at', 'desc')->paginate(20);

        // Listas para los filtros desplegables
        $pedidos = Pedido::orderBy('id', 'desc')->pluck('id', 'id');
        $clientes = Cliente::orderBy('nombre')->pluck('nombre', 'id');
        $articulos = Articulo::orderBy('nombre')->pluck('nombre', 'id');

        return view('reportes.optimizacion', compact('cortes', 'pedidos', 'clientes', 'articulos', 'todos'));
    }

    public function exportOptimizacionPdf(Request $request)
    {
        $cortes = $this->getOptimizacionQuery($request)->get();
        $filtros = $request->all();
        $pdf = Pdf::loadView('reportes.pdf.optimizacion', compact('cortes', 'filtros'));
        return $pdf->setPaper('A4', 'landscape')->download('optimizacion.pdf');
    }

    public function exportOptimizacionCsv(Request $request)
    {
        $cortes = $this->getOptimizacionQuery($request)->get();
        return $this->csvResponse($cortes, 'optimizacion', [
            'Fecha', 'Pedido', 'Cliente', 'Artículo', 'Rollo', 'Largo (m)', 'Ancho (mm)', 'Cantidad'
        ], function($c) {
            return [
                $c->created_at->format('d/m/Y H:i'),
                $c->pedido_id,
                $c->pedido->cliente->nombre ?? 'N/A',
                $c->rollo->articulo->nombre ?? 'N/A',
                $c->rollo->codigo ?? 'N/A',
                number_format($c->largo_corte, 2),
                number_format($c->ancho_corte * 1000, 0),
                $c->cantidad,
            ];
        });
    }

    public function exportOptimizacionExcel(Request $request)
    {
        $cortes = $this->getOptimizacionQuery($request)->get();
        $filtros = $request->all();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="optimizacion_' . date('Y-m-d_His') . '.xls"');
        header('Cache-Control: max-age=0');
        return view('reportes.excel.optimizacion', compact('cortes', 'filtros'));
    }

    private function getOptimizacionQuery($request)
    {
        $query = CorteOptimizado::with(['rollo.articulo', 'pedido.cliente']);
        if ($request->filled('fecha_desde')) $query->whereDate('created_at', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta')) $query->whereDate('created_at', '<=', $request->fecha_hasta);
        if ($request->filled('pedido_id')) $query->where('pedido_id', $request->pedido_id);

        // Filtros de cliente y artículo en el query de exportación
        if ($request->filled('cliente_id')) {
            $query->whereHas('pedido.cliente', function($q) use ($request) {
                $q->where('id', $request->cliente_id);
            });
        }
        if ($request->filled('articulo_id')) {
            $query->whereHas('rollo.articulo', function($q) use ($request) {
                $q->where('id', $request->articulo_id);
            });
        }

        return $query->orderBy('created_at', 'desc');
    }
  
    // INVENTARIO
    public function inventario(Request $request)
    {
        $query = Rollo::with('articulo');
        if ($request->filled('tipo')) {
            $query->where('tipo_almacen', $request->tipo);
        }
        if (!$request->has('mostrar_agotados') || !$request->mostrar_agotados) {
            $query->where('stock_disponible_metros', '>', 0);
        }
        $rollos = $query->orderBy('codigo')->paginate(20);
        return view('reportes.inventario', compact('rollos'));
    }

    public function exportInventarioPdf(Request $request)
    {
        $rollos = $this->getInventarioQuery($request)->get();
        $filtros = $request->all();
        $pdf = Pdf::loadView('reportes.pdf.inventario', compact('rollos', 'filtros'));
        return $pdf->setPaper('A4', 'landscape')->download('inventario.pdf');
    }

    public function exportInventarioCsv(Request $request)
    {
        $rollos = $this->getInventarioQuery($request)->get();
        return $this->csvResponse($rollos, 'inventario', [
            'Código', 'Tipo', 'Artículo', 'Largo (m)', 'Ancho (mm)', 'Stock (m²)', 'Estado', 'Fecha Ingreso'
        ], function($r) {
            $estado = 'Disponible';
            if ($r->stock_disponible_metros <= 0) $estado = 'Agotado';
            elseif ($r->stock_disponible_metros < 5) $estado = 'Bajo stock';
            return [
                $r->codigo,
                ucfirst($r->tipo_almacen),
                $r->articulo->nombre ?? 'N/A',
                number_format($r->largo_metros, 2),
                number_format($r->ancho_mm, 0),
                number_format($r->stock_disponible_metros, 2),
                $estado,
                \Carbon\Carbon::parse($r->fecha_ingreso)->format('d/m/Y'),
            ];
        });
    }

    public function exportInventarioExcel(Request $request)
    {
        $rollos = $this->getInventarioQuery($request)->get();
        $filtros = $request->all();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="inventario_' . date('Y-m-d_His') . '.xls"');
        header('Cache-Control: max-age=0');
        return view('reportes.excel.inventario', compact('rollos', 'filtros'));
    }

    private function getInventarioQuery($request)
    {
        $query = Rollo::with('articulo');
        if ($request->filled('tipo')) {
            $query->where('tipo_almacen', $request->tipo);
        }
        if (!$request->has('mostrar_agotados') || !$request->mostrar_agotados) {
            $query->where('stock_disponible_metros', '>', 0);
        }
        return $query->orderBy('codigo');
    }

    // MÉTODO AUXILIAR PARA CSV 
    private function csvResponse($data, $name, $headers, $callback)
    {
        $fileName = $name . '_' . date('Y-m-d_H-i-s') . '.csv';
        $responseHeaders = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];
        $stream = function() use ($data, $headers, $callback) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $headers);
            foreach ($data as $item) {
                fputcsv($file, $callback($item));
            }
            fclose($file);
        };
        return response()->stream($stream, 200, $responseHeaders);
    }
}