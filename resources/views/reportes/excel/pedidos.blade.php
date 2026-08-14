<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Reporte de Pedidos</title>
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
        .header-title .empresa {
            font-size: 12px;
            color: #333;
            font-weight: bold;
            margin: 2px 0 0 0;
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
        .badge-pendiente { color: #92400e; }
        .badge-cortado { color: #991b1b; }
        .estado-pedido { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="header-title">
                <p class="sistema">Sistema de inventario de Díaz Frontado S.A | J-00042721-6</p>
                <h1>Reporte de Pedidos</h1>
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
        @if(isset($filtros['cliente_id']) && $filtros['cliente_id'])
            Cliente ID: {{ $filtros['cliente_id'] }} |
        @endif
        @if(isset($filtros['estado']) && $filtros['estado'])
            Estado: {{ ucfirst($filtros['estado']) }} |
        @endif
        @if(isset($filtros['fecha_desde']) && $filtros['fecha_desde'])
            Desde: {{ $filtros['fecha_desde'] }} |
        @endif
        @if(isset($filtros['fecha_hasta']) && $filtros['fecha_hasta'])
            Hasta: {{ $filtros['fecha_hasta'] }}
        @else
            General
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Artículo</th>
                <th>Largo (m)</th>
                <th>Ancho (mm)</th>
                <th>Cantidad</th>
                <th>Estado</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $pedido)
            @php
                $estadoClass = $pedido->estado == 'pendiente' ? 'badge-pendiente' : 'badge-cortado';
            @endphp
            <tr>
                <td><strong>#{{ $pedido->id }}</strong></td>
                <td>{{ $pedido->cliente->nombre ?? 'N/A' }}</td>
                <td>{{ $pedido->articulo->nombre ?? 'N/A' }}</td>
                <td class="text-right">{{ number_format($pedido->largo_solicitado, 2) }}</td>
                <td class="text-right">{{ number_format($pedido->ancho_solicitado * 1000, 0) }}</td>
                <td class="text-center">{{ $pedido->cantidad_piezas }}</td>
                <td><span class="estado-pedido {{ $estadoClass }}">{{ ucfirst($pedido->estado) }}</span></td>
                <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">No hay pedidos que coincidan con los filtros</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total de pedidos: {{ $pedidos->count() }}
    </div>

    <div class="footer">
        <p>Reporte generado por el sistema de inventario de Díaz Frontado S.A. - {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>