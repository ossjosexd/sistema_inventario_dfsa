<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Reporte de Optimización de Cortes</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; }
        .header-title { font-size: 16px; font-weight: bold; color: #1a4a3a; }
        .filtros { font-size: 11px; color: #555; margin-bottom: 15px; }
        table { border-collapse: collapse; }
        th { background-color: #1a4a3a; color: #ffffff; font-weight: bold; border: 1px solid #000000; text-align: center; }
        td { border: 1px solid #000000; text-align: center; vertical-align: middle; }
        .text-left { text-align: left; }
    </style>
    
</head>
<body>
    <table>
        <tr>
            <td colspan="9" class="header-title">REPORTE DE PRODUCCIÓN Y MERMAS - DÍAZ FRONTADO, S.A.</td>
        </tr>
        <tr>
            <td colspan="9" class="filtros">Fecha de generación: {{ now()->format('d/m/Y H:i') }} | Usuario: {{ Auth::user()->name ?? 'Sistema' }}</td>
        </tr>
        <tr>
            <td colspan="9"></td>
        </tr>
        <tr>
            <th>Fecha</th>
            <th>N° Pedido</th>
            <th>Cliente</th>
            <th>Artículo (Material)</th>
            <th>Código Rollo</th>
            <th>Largo Corte (m)</th>
            <th>Ancho Corte (mm)</th>
            <th>Piezas Producidas</th>
            <th>Área Útil Entregada (m²)</th>
            <th>Merma Física (m²)</th>
            <th>Aprovechamiento (%)</th>
        </tr>

        @php
            $cortesAgrupados = [];
            
            foreach ($cortes as $corte) {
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
            $totalAreaUtil = 0;
            $totalMerma = 0;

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
                $totalMerma += $merma;
            }
        @endphp

        @forelse($cortesAgrupados as $grupo)
            <tr>
                <td>{{ $grupo['fecha'] }}</td>
                <td>{{ $grupo['pedido_id'] }}</td>
                <td class="text-left">{{ $grupo['cliente'] }}</td>
                <td class="text-left">{{ $grupo['material'] }}</td>
                <td>{{ $grupo['codigo_rollo'] }}</td>
                <td>{{ number_format($grupo['largo_corte'], 2) }}</td>
                <td>{{ number_format($grupo['ancho_corte_mts'] * 1000, 0) }}</td>
                <td>{{ $grupo['cantidad_total'] }}</td>
                <td>{{ number_format($grupo['area_util'], 2) }}</td>
                <td>{{ number_format($grupo['merma'], 2) }}</td>
                <td>{{ number_format($grupo['porcentaje_opt'], 2) }}%</td>
            </tr>
        @empty
            <tr>
                <td colspan="11">No hay datos para exportar</td>
            </tr>
        @endforelse
        
        <tr>
            <td colspan="11"></td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right; font-weight: bold; background-color: #f8fafc;">TOTALES GLOBALES:</td>
            <td style="font-weight: bold; background-color: #f8fafc;">{{ number_format($totalPiezas) }}</td>
            <td style="font-weight: bold; background-color: #f8fafc;">{{ number_format($totalAreaUtil, 2) }} m²</td>
            <td style="font-weight: bold; background-color: #f8fafc; color: #991b1b;">{{ number_format($totalMerma, 2) }} m²</td>
            <td style="background-color: #f8fafc;"></td>
        </tr>
    </table>
</body>
</html>