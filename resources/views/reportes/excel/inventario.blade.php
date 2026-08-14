<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Reporte de Inventario</title>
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
        .badge-disponible { color: #15803d; }
        .badge-bajo-stock { color: #b45309; }
        .badge-agotado { color: #991b1b; }
        .estado {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="header-title">
                <p class="sistema">Sistema de inventario de Díaz Frontado S.A | J-00042721-6</p>
                <h1>Reporte de Inventario</h1>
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
        @if(isset($filtros['tipo']) && $filtros['tipo'])
            Tipo: {{ ucfirst($filtros['tipo']) }} |
        @endif
        @if(isset($filtros['mostrar_agotados']) && $filtros['mostrar_agotados'])
            Mostrar agotados: Sí
        @else
            General
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Tipo</th>
                <th>Artículo</th>
                <th>Dimensiones</th>
                <th>Stock (m²)</th>
                <th>Estado</th>
                <th>Fecha Ingreso</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rollos as $rollo)
            @php
                $estadoClase = 'badge-disponible';
                $estadoTexto = 'Disponible';
                if($rollo->stock_disponible_metros <= 0) {
                    $estadoClase = 'badge-agotado';
                    $estadoTexto = 'Agotado';
                } elseif($rollo->stock_disponible_metros < 5) {
                    $estadoClase = 'badge-bajo-stock';
                    $estadoTexto = 'Bajo stock';
                }
            @endphp
            <tr>
                <td><strong>{{ $rollo->codigo }}</strong></td>
                <td>{{ ucfirst($rollo->tipo_almacen) }}</td>
                <td>{{ $rollo->articulo->nombre ?? 'N/A' }}</td>
                <td>{{ number_format($rollo->largo_metros, 2) }}m × {{ number_format($rollo->ancho_mm, 0) }}mm</td>
                <td class="text-center">{{ number_format($rollo->stock_disponible_metros, 2) }}</td>
                <td><span class="estado {{ $estadoClase }}">{{ $estadoTexto }}</span></td>
                <td>{{ \Carbon\Carbon::parse($rollo->fecha_ingreso)->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">No hay rollos que coincidan con los filtros</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total de rollos: {{ $rollos->count() }}
    </div>

    <div class="footer">
        <p>Reporte generado por el sistema de inventario de Díaz Frontado S.A. - {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>