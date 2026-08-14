<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Reporte de Movimientos</title>
    <style>
                body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            padding: 15px;
            background: #fff;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #1a4a3a;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header-title .sistema {
            font-size: 12px;
            font-weight: bold;
            color: #1a4a3a;
            margin: 0 0 2px 0;
        }
        .header-title h1 {
            font-size: 16px;
            color: #1a4a3a;
            margin: 0;
        }
        .header-right {
            text-align: right;
            font-size: 11px;
            color: #666;
        }
        .filtros {
            font-size: 11px;
            color: #555;
            margin-bottom: 12px;
            padding: 8px 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
        }
        .filtros strong {
            color: #1a4a3a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th {
            background: #1a4a3a;
            color: white;
            border: 1px solid #ddd;
            padding: 6px 5px;
            text-align: left;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 5px 5px;
            vertical-align: top;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
        .total {
            margin-top: 10px;
            font-weight: bold;
            text-align: right;
            font-size: 12px;
        }
        .text-center { text-align: center; }
        .text-wrap { word-wrap: break-word; max-width: 200px; }
        .badge-entrada { color: #15803d; }
        .badge-salida { color: #991b1b; }
        .badge-ajuste { color: #b45309; }
    </style>
</head>
<body>

    {{-- CABECERA --}}
    <div class="header">
        <div class="header-left">
            <div class="header-title">

                <h1>Reporte de Movimientos de Inventario</h1    >
            </div>
        </div>
        <div class="header-right">
            <div><strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }}</div>
            <div><strong>Usuario:</strong> {{ Auth::user()->name ?? 'Sistema' }}</div>
        </div>
    </div>

    {{-- FILTROS APLICADOS --}}
    <div class="filtros">
        <strong>Filtros aplicados:</strong>
        @if(isset($filtros['fecha_desde']) && $filtros['fecha_desde'])
            Desde: {{ $filtros['fecha_desde'] }} |
        @endif
        @if(isset($filtros['fecha_hasta']) && $filtros['fecha_hasta'])
            Hasta: {{ $filtros['fecha_hasta'] }} |
        @endif
        @if(isset($filtros['tipo']) && $filtros['tipo'])
            Tipo: {{ ucfirst($filtros['tipo']) }} |
        @endif
        @if(isset($filtros['cliente_id']) && $filtros['cliente_id'])
            Cliente ID: {{ $filtros['cliente_id'] }}
        @else
            General
        @endif
    </div>

    {{-- TABLA --}}
    <table>
        <thead>
            <tr>
                <th style="width:12%;">Fecha</th>
                <th style="width:8%;">Tipo</th>
                <th style="width:15%;">Producto</th>
                <th style="width:10%;">Rollo</th>
                <th style="width:10%;">Cantidad (m²)</th>
                <th style="width:10%;">Usuario</th>
                <th style="width:15%;">Cliente</th>
                <th style="width:20%;">Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movimientos as $movimiento)
            @php
                $cliente = null;
                if ($movimiento->cliente) {
                    $cliente = $movimiento->cliente->nombre;
                } elseif ($movimiento->pedido && $movimiento->pedido->cliente) {
                    $cliente = $movimiento->pedido->cliente->nombre;
                }
                $tipoClass = '';
                if ($movimiento->tipo_movimiento == 'entrada') $tipoClass = 'badge-entrada';
                elseif ($movimiento->tipo_movimiento == 'salida') $tipoClass = 'badge-salida';
                elseif ($movimiento->tipo_movimiento == 'ajuste') $tipoClass = 'badge-ajuste';

                $observacion = $movimiento->observaciones ?? '';
                if (strpos($observacion, '[DIMENSIONES_ORIGINALES:') !== false) {
                    $observacion = trim(substr($observacion, 0, strpos($observacion, '[DIMENSIONES_ORIGINALES:')));
                }
                if (empty($observacion)) {
                    $observacion = '-';
                }
            @endphp
            <tr>
                <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                <td><span class="{{ $tipoClass }}">{{ ucfirst($movimiento->tipo_movimiento) }}</span></td>
                <td>{{ optional($movimiento->rollo->articulo)->nombre ?? 'N/A' }}</td>
                <td>{{ optional($movimiento->rollo)->codigo ?? 'N/A' }}</td>
                <td class="text-center">{{ number_format($movimiento->cantidad, 2) }}</td>
                <td>{{ optional($movimiento->user)->name ?? 'N/A' }}</td>
                <td>{{ $cliente ?? 'N/A' }}</td>
                <td class="text-wrap">{{ $observacion }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">No hay movimientos que coincidan con los filtros</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- RESUMEN Y TOTALES --}}
    <div class="total">
        Total de movimientos: {{ $movimientos->count() }}
        @php
            $totalCantidad = $movimientos->sum('cantidad');
        @endphp
        | Cantidad total: {{ number_format($totalCantidad, 2) }} m²
    </div>

    {{-- PIE DE PÁGINA --}}
    <div class="footer">
        <p>Reporte generado por el sistema de inventario de Díaz Frontado S.A. - {{ now()->format('d/m/Y H:i') }}</p>
    </div>

</body>
</html>