<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Movimientos</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            font-size: 10px;
            padding: 15px;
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
            font-size: 11px;
            font-weight: bold;
            color: #1a4a3a;
            margin: 0 0 2px 0;
        }
        .header-title h1 {
            font-size: 16px;
            color: #1a4a3a;
            margin: 0;
        }
        .header-title .empresa {
            font-size: 11px;
            color: #333;
            font-weight: bold;
            margin: 2px 0 0 0;
        }
        .header-right {
            text-align: right;
            font-size: 9px;
            color: #666;
        }
        .filtros {
            font-size: 9px;
            color: #555;
            margin-bottom: 10px;
            padding: 8px;
            background: #f8fafc;
            border-radius: 4px;
        }
        .filtros strong {
            color: #1a4a3a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        th {
            background: #1a4a3a;
            color: white;
            border: 1px solid #ddd;
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 5px 4px;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
        .total {
            margin-top: 10px;
            font-weight: bold;
            text-align: right;
            font-size: 10px;
        }
        .badge-success { color: #15803d; }
        .badge-danger { color: #991b1b; }
        .text-center { text-align: center; }
        .text-wrap { word-wrap: break-word; max-width: 200px; }
    </style>
</head>
<body>

    <div class="header">
        <div class="header-left">
            <div class="header-title">
                <p class="sistema">Sistema de inventario de Díaz Frontado S.A | J-00042721-6</p>
                <h1>Reporte de Movimientos de Inventario</h1>
                <p class="empresa">Díaz Frontado, S.A.</p>
            </div>
        </div>
        <div class="header-right">
            <div><strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }}</div>
            <div><strong>Usuario:</strong> {{ Auth::user()->name ?? 'Sistema' }}</div>
        </div>
    </div>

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

                $observacion = $movimiento->observaciones ?? '';
                if (strpos($observacion, '[DIMENSIONES_ORIGINALES:') !== false) {
                    $observacion = trim(substr($observacion, 0, strpos($observacion, '[DIMENSIONES_ORIGINALES:')));
                }
                // Si queda vacío, mostrar un guión
                if (empty($observacion)) {
                    $observacion = '-';
                }
            @endphp
            <tr>
                <td>{{ \Carbon\Carbon::parse($movimiento->created_at)->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($movimiento->tipo_movimiento) }}</td>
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

    <div class="total">
        Total de movimientos: {{ $movimientos->count() }}
    </div>

    <div class="footer">
        <p>Reporte generado por el sistema de inventario de Díaz Frontado S.A. - {{ now()->format('d/m/Y H:i') }}</p>
    </div>

</body>
</html>