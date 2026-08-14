<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Reporte de Artículos</title>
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
        .header-left { display: flex; align-items: center; gap: 15px; }
        .header-title .sistema { font-size: 12px; font-weight: bold; color: #1a4a3a; margin: 0 0 2px 0; }
        .header-title h1 { font-size: 16px; color: #1a4a3a; margin: 0; }
        .header-title .empresa { font-size: 12px; color: #333; font-weight: bold; margin: 2px 0 0 0; }
        .header-right { text-align: right; font-size: 11px; color: #666; }
        .filtros { font-size: 11px; color: #555; margin-bottom: 12px; padding: 8px 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; }
        .filtros strong { color: #1a4a3a; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th { background: #1a4a3a; color: white; border: 1px solid #ddd; padding: 6px 5px; text-align: left; font-weight: bold; }
        td { border: 1px solid #ddd; padding: 5px 5px; vertical-align: top; }
        .footer { text-align: center; margin-top: 15px; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 8px; }
        .total { margin-top: 10px; font-weight: bold; text-align: right; font-size: 12px; }
        .text-center { text-align: center; }
    </style>

</head>

<body>
    <div class="header">
        <div class="header-left">
            <div class="header-title">
                <p class="sistema">Sistema de inventario de Díaz Frontado S.A | J-00042721-6</p>
                <h1>Reporte de Artículos</h1>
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
        @if(isset($filtros['search']) && $filtros['search'])
            Búsqueda: {{ $filtros['search'] }}
        @else
            General
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:15%;">Código</th>
                <th style="width:20%;">Nombre</th>
                <th style="width:25%;">Descripción</th>
                <th style="width:15%;">Unidad</th>
                <th style="width:10%;">Total Rollos</th>
                <th style="width:15%;">Fecha Creación</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articulos as $articulo)
            <tr>
                <td>{{ $articulo->codigo }}</td>
                <td>{{ $articulo->nombre }}</td>
                <td>{{ $articulo->descripcion ?? 'N/A' }}</td>
                <td>{{ ucfirst($articulo->unidad_medida) }}</td>
                <td class="text-center">{{ $articulo->rollos_count }}</td>
                <td>{{ $articulo->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">No hay artículos que coincidan con los filtros</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total de artículos: {{ $articulos->count() }}
    </div>

    <div class="footer">
        <p>Reporte generado por el sistema de inventario de Díaz Frontado S.A. - {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>