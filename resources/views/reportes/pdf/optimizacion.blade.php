<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Optimización de Cortes</title>
    <style>
        body { font-family: 'DejaVu Sans', 'Arial', sans-serif; font-size: 10px; padding: 15px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #1a4a3a; padding-bottom: 10px; margin-bottom: 15px; }
        .header-left { display: flex; align-items: center; gap: 15px; }
        .header-title .sistema { font-size: 11px; font-weight: bold; color: #1a4a3a; margin: 0 0 2px 0; }
        .header-title h1 { font-size: 16px; color: #1a4a3a; margin: 0; }
        .header-title .empresa { font-size: 11px; color: #333; font-weight: bold; margin: 2px 0 0 0; }
        .header-right { text-align: right; font-size: 9px; color: #666; }
        .filtros { font-size: 9px; color: #555; margin-bottom: 10px; padding: 8px; background: #f8fafc; border-radius: 4px; }
        .filtros strong { color: #1a4a3a; }
        table { width: 100%; border-collapse: collapse; font-size: 9px; margin-top: 10px; }
        th { background: #1a4a3a; color: white; border: 1px solid #1a4a3a; padding: 6px 4px; text-align: center; font-weight: bold; }
        td { border: 1px solid #ddd; padding: 5px 4px; text-align: center; }
        td.text-left { text-align: left; }
        .footer { text-align: center; margin-top: 20px; font-size: 8px; color: #999; border-top: 1px solid #ddd; padding-top: 8px; }
        .total { margin-top: 10px; font-weight: bold; text-align: right; font-size: 11px; color: #1a4a3a; }
        .optimo { color: #15803d; font-weight: bold; }
        .regular { color: #b45309; font-weight: bold; }
        .ineficiente { color: #991b1b; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="header-title">
                <p class="sistema">Sistema de inventario de Díaz Frontado S.A | J-00042721-6</p>
                <h1>Reporte de Producción y Mermas</h1>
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
        @if(isset($filtros['cliente_id']) && $filtros['cliente_id'])
            Cliente ID: {{ $filtros['cliente_id'] }} |
        @endif
        @if(!isset($filtros['fecha_desde']) && !isset($filtros['fecha_hasta']) && !isset($filtros['cliente_id']))
            Historial completo
        @endif
    </div>

    @php
        $cortesAgrupados = [];
        
        foreach ($cortes as $corte) {
            // Se formatea el largo y ancho para crear una llave única y agrupar los que son idénticos
            $largoFormat = number_format(floatval($corte->largo_corte), 2, '.', '');
            $anchoFormat = number_format(floatval($corte->ancho_corte), 4, '.', '');
            $key = $corte->pedido_id . '_' . $corte->rollo_id . '_' . $largoFormat . '_' . $anchoFormat;
            
            $cantidad = intval(isset($corte->cantidad) && $corte->cantidad > 0 ? $corte->cantidad : 1);
            $largoCorte = floatval($corte->largo_corte ?? 0);
            $anchoCorteMts = floatval($corte->ancho_corte ?? 0); 
            
            $anchoRolloMts = ($corte->rollo && $corte->rollo->ancho_mm > 0) ? ($corte->rollo->ancho_mm / 1000) : $anchoCorteMts;
            if ($anchoRolloMts < $anchoCorteMts) $anchoRolloMts = $anchoCorteMts;

            if (!isset($cortesAgrupados[$key])) {
                $piezasPorAncho = floor($anchoRolloMts / $anchoCorteMts);
                if ($piezasPorAncho < 1) $piezasPorAncho = 1;

                $cortesAgrupados[$key] = [
                    'fecha' => $corte->created_at->format('d/m/Y'),
                    'pedido_id' => $corte->pedido_id,
                    'cliente' => $corte->pedido->cliente->nombre ?? 'N/A',
                    'material' => $corte->rollo->articulo->nombre ?? 'N/A',
                    'codigo_rollo' => $corte->rollo->codigo ?? 'N/A',
                    'largo_corte' => $largoCorte,
                    'ancho_corte_mts' => $anchoCorteMts,
                    'ancho_rollo_mts' => $anchoRolloMts,
                    'piezas_por_ancho' => $piezasPorAncho,
                    'cantidad_total' => 0
                ];
            }
            $cortesAgrupados[$key]['cantidad_total'] += $cantidad;
        }

        $totalPiezas = 0;
        $totalMermaM2 = 0;
        $totalAreaUtil = 0;

        foreach ($cortesAgrupados as &$grupo) {
            $tramosNecesarios = ceil($grupo['cantidad_total'] / $grupo['piezas_por_ancho']);
            $largoTotalConsumido = $tramosNecesarios * $grupo['largo_corte'];

            $areaConsumida = $largoTotalConsumido * $grupo['ancho_rollo_mts']; 
            $areaUtil = $grupo['largo_corte'] * $grupo['ancho_corte_mts'] * $grupo['cantidad_total'];
            
            $merma = max(0, $areaConsumida - $areaUtil);
            $porcentajeOpt = $areaConsumida > 0 ? (($areaUtil / $areaConsumida) * 100) : 100;
            
            $grupo['area_util'] = $areaUtil;
            $grupo['merma'] = $merma;
            $grupo['porcentaje_opt'] = $porcentajeOpt;

            $totalPiezas += $grupo['cantidad_total'];
            $totalAreaUtil += $areaUtil;
            $totalMermaM2 += $merma;
        }
    @endphp

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Pedido</th>
                <th class="text-left">Cliente</th>
                <th class="text-left">Material (Rollo)</th>
                <th>Dimensiones Corte</th>
                <th>Piezas</th>
                <th>Área Útil</th>
                <th>Merma Generada</th>
                <th>Aprovechamiento</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cortesAgrupados as $grupo)
                @php
                    $claseColor = $grupo['porcentaje_opt'] >= 80 ? 'optimo' : ($grupo['porcentaje_opt'] >= 60 ? 'regular' : 'ineficiente');
                @endphp
                <tr>
                    <td>{{ $grupo['fecha'] }}</td>
                    <td>#{{ $grupo['pedido_id'] }}</td>
                    <td class="text-left">{{ $grupo['cliente'] }}</td>
                    <td class="text-left">{{ $grupo['material'] }} ({{ $grupo['codigo_rollo'] }})</td>
                    <td>{{ number_format($grupo['largo_corte'], 2) }}m × {{ number_format($grupo['ancho_corte_mts'] * 1000, 0) }}mm</td>
                    <td><strong>{{ $grupo['cantidad_total'] }}</strong></td>
                    <td>{{ number_format($grupo['area_util'], 2) }} m²</td>
                    <td style="color: #991b1b; font-weight: bold;">{{ number_format($grupo['merma'], 2) }} m²</td>
                    <td class="{{ $claseColor }}">{{ number_format($grupo['porcentaje_opt'], 1) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">No hay cortes que coincidan con los filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Operaciones registradas: {{ count($cortesAgrupados) }}<br>
        Total de piezas producidas: {{ number_format($totalPiezas) }}<br>
        Total área útil: {{ number_format($totalAreaUtil, 2) }} m²<br>
        Total de merma física: {{ number_format($totalMermaM2, 2) }} m²
    </div>

    <div class="footer">
        <p>Reporte de Optimización de Cortes generado por el sistema de inventario de Díaz Frontado S.A. - {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>