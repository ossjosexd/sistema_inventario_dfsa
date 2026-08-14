@extends('layouts.app')

@section('titulo_pagina', 'Reporte de Optimización de Cortes')
@section('contenido')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.css">
    <style>
        /* NUEVO SISTEMA DE KPIs   */
        .card-kpi {
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            background: #ffffff;
            transition: all 0.3s ease;
            height: 100%;
        }
        .card-kpi:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.06);
            border-color: #e2e8f0;
        }
        .kpi-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 0;
        }
        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .kpi-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
            margin: 16px 0 0 0;
            letter-spacing: -1px;
        }
        .kpi-unit {
            font-size: 1.1rem;
            font-weight: 500;
            color: #94a3b8;
            margin-left: 2px;
            letter-spacing: normal;
        }
        .kpi-footer {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }
        .kpi-footer strong {
            color: #334155;
            font-weight: 600;
        }

        /* ESTILOS DEL DASHBOARD  */
        .badge-optimo { background: #dcfce7; color: #15803d; padding: 4px 12px; border-radius: 30px; font-weight: 600; font-size: 0.8rem; }
        .badge-regular { background: #fef3c7; color: #b45309; padding: 4px 12px; border-radius: 30px; font-weight: 600; font-size: 0.8rem; }
        .badge-ineficiente { background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 30px; font-weight: 600; font-size: 0.8rem; }
        
        .chart-container {
            position: relative;
            height: 280px;
        }
        .card-premium {
            border: 1px solid #f1f5f9;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            background: white;
            overflow: hidden;
            height: 100%;
        }
        .btn-premium {
            background: #1a4a3a;
            color: white;
            border: 1.5px solid #1a4a3a;
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-premium:hover {
            background: #0f2d23;
            border-color: #0f2d23;
            color: white;
        }
        .btn-outline-premium {
            background: transparent;
            border: 1.5px solid #1a4a3a;
            color: #1a4a3a;
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-outline-premium:hover {
            background: #1a4a3a;
            color: white;
        }
        .filtros-container {
            background: white;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 2px 4px rgba(0,0,0,0.01);
        }
        .table-minimal {
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        .table-minimal thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-minimal tbody td {
            padding: 14px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            vertical-align: middle;
        }
        .progress-slim {
            height: 6px;
            border-radius: 10px;
            background: #e2e8f0;
        }

    </style>
@endpush

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: #0f172a; font-weight: 800;">
            <i class="fas fa-chart-pie me-2" style="color: #1a4a3a;"></i>Métricas de Optimización
        </h2>
        <p class="text-muted">Inteligencia de negocio sobre aprovechamiento de material y mermas</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.export.optimizacion.excel', request()->all()) }}" class="btn btn-success btn-sm" style="border-radius: 30px; padding: 8px 16px;">
            <i class="fas fa-file-excel me-1"></i> Excel
        </a>
        <a href="{{ route('reportes.export.optimizacion.pdf', request()->all()) }}" class="btn btn-danger btn-sm" style="border-radius: 30px; padding: 8px 16px;">
            <i class="fas fa-file-pdf me-1"></i> PDF
        </a>
                <a href="{{ route('reportes.index') }}" class="btn btn-outline-premium btn-sm ms-1">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

{{-- Filtros --}}
<div class="filtros-container mb-4">
    <form method="GET" action="{{ route('reportes.optimizacion') }}" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Fecha desde</label>
            <input type="date" name="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}" style="border-radius: 8px;">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Fecha hasta</label>
            <input type="date" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}" style="border-radius: 8px;">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Cliente</label>
            <select name="cliente_id" class="form-select" style="border-radius: 8px;">
                <option value="">Todos los clientes</option>
                @foreach($clientes as $id => $nombre)
                    <option value="{{ $id }}" {{ request('cliente_id') == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-premium flex-grow-1">Filtrar</button>
            <a href="{{ route('reportes.optimizacion') }}" class="btn btn-outline-premium">Limpiar</a>
        </div>
    </form>
</div>

{{-- ALGORITMO MATEMÁTICO DE CORTES --}}
@php
    $todosCortes = $todos ?? collect([]);
    
    // Variables globales
    $totalCortes = $todosCortes->count();
    $totalPedidos = collect($todosCortes)->pluck('pedido_id')->unique()->count();
    $totalPiezas = 0;
    
    $areaTotalUsada = 0;      
    $areaTotalConsumida = 0;  
    $desperdicios = [];
    $metricasPorArticulo = []; 

    $calcularMeticas = function($c) {
        $largoCorte = floatval($c->largo_corte ?? 0);
        $anchoCorteMts = floatval($c->ancho_corte ?? 0); 
        $cantidad = intval(isset($c->cantidad) && $c->cantidad > 0 ? $c->cantidad : 1);
        
        $anchoRolloMts = ($c->rollo && $c->rollo->ancho_mm > 0) ? ($c->rollo->ancho_mm / 1000) : $anchoCorteMts;
        if ($anchoRolloMts < $anchoCorteMts) $anchoRolloMts = $anchoCorteMts;

        $piezasPorAncho = floor($anchoRolloMts / $anchoCorteMts);
        if ($piezasPorAncho < 1) $piezasPorAncho = 1;

        $tramosNecesarios = ceil($cantidad / $piezasPorAncho);
        $largoTotalConsumido = $tramosNecesarios * $largoCorte;

        $areaConsumida = $largoTotalConsumido * $anchoRolloMts; 
        $areaUtil = $largoCorte * $anchoCorteMts * $cantidad;   
        
        $merma = max(0, $areaConsumida - $areaUtil);
        $porcentajeOpt = $areaConsumida > 0 ? (($areaUtil / $areaConsumida) * 100) : 100;

        return (object) [
            'piezas' => $cantidad,
            'consumida' => $areaConsumida,
            'util' => $areaUtil,
            'merma' => $merma,
            'optimizacion' => min(100, max(0, $porcentajeOpt))
        ];
    };

    foreach ($todosCortes as $c) {
        $metricas = $calcularMeticas($c);
        $totalPiezas += $metricas->piezas;
        $areaTotalConsumida += $metricas->consumida;
        $areaTotalUsada += $metricas->util;
        
        if ($metricas->consumida > 0) {
            $desperdicios[] = $metricas->optimizacion;
        }

        // Agrupar por artículo
        $nombreArticulo = $c->rollo->articulo->nombre ?? 'Material sin registrar';
        if (!isset($metricasPorArticulo[$nombreArticulo])) {
            $metricasPorArticulo[$nombreArticulo] = ['consumido' => 0, 'util' => 0, 'merma' => 0];
        }
        $metricasPorArticulo[$nombreArticulo]['consumido'] += $metricas->consumida;
        $metricasPorArticulo[$nombreArticulo]['util'] += $metricas->util;
        $metricasPorArticulo[$nombreArticulo]['merma'] += $metricas->merma;
    }

    $mermaTotalM2 = max(0, $areaTotalConsumida - $areaTotalUsada);
    $porcentajeMermaGlobal = $areaTotalConsumida > 0 ? ($mermaTotalM2 / $areaTotalConsumida) * 100 : 0;
    $aprovechamientoGlobal = 100 - $porcentajeMermaGlobal;

    $promedioAprovechamiento = !empty($desperdicios) ? (array_sum($desperdicios) / count($desperdicios)) : 0;

    $optimos = 0; $regulares = 0; $ineficientes = 0;
    foreach ($desperdicios as $opt) {
        if ($opt >= 80) $optimos++;
        elseif ($opt >= 60) $regulares++;
        else $ineficientes++;
    }

    // Convertir array de artículos a colección para ordenar por mayor merma
    $metricasPorArticulo = collect($metricasPorArticulo)->sortByDesc('merma')->take(5);
@endphp

{{-- 1. KPIs PRINCIPALES  --}}
<div class="row g-4 mb-5">
    
    <!-- KPI: Producción -->
    <div class="col-md-3">
        <div class="card-kpi p-4">
            <div class="d-flex justify-content-between align-items-start">
                <h6 class="kpi-title">Producción</h6>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
            <div class="kpi-value">
                #{{ number_format($totalPedidos) }}
            </div>
            <div class="kpi-footer d-flex justify-content-between">
                <span><strong>{{ number_format($totalCortes) }}</strong> Cortes</span>
                <span><strong>{{ number_format($totalPiezas) }}</strong> Piezas</span>
            </div>
        </div>
    </div>

    <!-- KPI: Aprovechamiento -->
    <div class="col-md-3">
        <div class="card-kpi p-4">
            <div class="d-flex justify-content-between align-items-start">
                <h6 class="kpi-title">Aprovechamiento</h6>
                <div class="kpi-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="kpi-value" style="color: {{ $aprovechamientoGlobal >= 80 ? '#15803d' : ($aprovechamientoGlobal >= 60 ? '#b45309' : '#991b1b') }}">
                {{ number_format($aprovechamientoGlobal, 1) }}<span class="kpi-unit">%</span>
            </div>
            <div class="kpi-footer">
                Promedio por corte: <strong>{{ number_format($promedioAprovechamiento, 1) }}%</strong>
            </div>
        </div>
    </div>

    <!-- KPI: Material Procesado -->
    <div class="col-md-3">
        <div class="card-kpi p-4">
            <div class="d-flex justify-content-between align-items-start">
                <h6 class="kpi-title">Procesado Bruto</h6>
                <div class="kpi-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-ruler-combined"></i>
                </div>
            </div>
            <div class="kpi-value">
                {{ number_format($areaTotalConsumida, 2) }}<span class="kpi-unit">m²</span>
            </div>
            <div class="kpi-footer">
                Material entregado (neto): <strong>{{ number_format($areaTotalUsada, 2) }} m²</strong>
            </div>
        </div>
    </div>

    <!-- KPI: Merma Generada -->
    <div class="col-md-3">
        <div class="card-kpi p-4">
            <div class="d-flex justify-content-between align-items-start">
                <h6 class="kpi-title">Merma Física</h6>
                <div class="kpi-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-trash-alt"></i>
                </div>
            </div>
            <div class="kpi-value text-danger">
                {{ number_format($mermaTotalM2, 2) }}<span class="kpi-unit">m²</span>
            </div>
            <div class="kpi-footer">
                Equivale al <strong>{{ number_format($porcentajeMermaGlobal, 1) }}%</strong> de la bobina
            </div>
        </div>
    </div>
</div>

{{-- 2. ZONA DE INTELIGENCIA DE NEGOCIO --}}
<div class="row g-4 mb-4">
    
    <!-- Rendimiento por Artículo -->
    <div class="col-md-8">
        <div class="card-premium">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-1" style="color: #0f172a;"><i class="fas fa-list-alt me-2 text-primary"></i>Rendimiento por Tipo de Material</h5>
                <p class="text-muted small">Descubre qué materiales generan el mayor volumen de desperdicio.</p>
            </div>
            <div class="card-body px-0 pb-0">
                <table class="table table-minimal mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Material / Artículo</th>
                            <th class="text-center">Área Procesada</th>
                            <th class="text-center">Merma (m²)</th>
                            <th style="width: 180px;" class="pe-4">Aprovechamiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($metricasPorArticulo as $nombre => $datos)
                            @php
                                $porcentaje = $datos['consumido'] > 0 ? ($datos['util'] / $datos['consumido']) * 100 : 0;
                                $color = $porcentaje >= 80 ? 'bg-success' : ($porcentaje >= 60 ? 'bg-warning' : 'bg-danger');
                            @endphp
                            <tr>
                                <td class="fw-bold text-dark ps-4">{{ $nombre }}</td>
                                <td class="text-center">{{ number_format($datos['consumido'], 2) }} m²</td>
                                <td class="text-center text-danger fw-bold">{{ number_format($datos['merma'], 2) }}</td>
                                <td class="pe-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small fw-bold text-dark">{{ number_format($porcentaje, 1) }}%</span>
                                    </div>
                                    <div class="progress progress-slim">
                                        <div class="progress-bar {{ $color }}" style="width: {{ $porcentaje }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted">No hay datos procesados</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Gráfico Donut de Eficiencia -->
    <div class="col-md-4">
        <div class="card-premium p-4 d-flex flex-column">
            <h5 class="fw-bold mb-1" style="color: #0f172a;"><i class="fas fa-bullseye me-2 text-primary"></i>Calidad de Cortes</h5>
            <p class="text-muted small mb-4">Clasificación global de optimización</p>
            
            <div class="chart-container flex-grow-1" style="height: 200px;">
                <canvas id="donutChart"></canvas>
            </div>
            
            <div class="mt-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <span class="badge-optimo w-100 text-start bg-transparent text-success border-0 px-0" style="font-size: 0.9rem;">
                        <i class="fas fa-circle me-2"></i>Óptimo (≥ 80%)
                    </span>
                    <span class="fw-bold text-dark" style="font-size: 1.1rem;">{{ $optimos }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <span class="badge-regular w-100 text-start bg-transparent text-warning border-0 px-0" style="font-size: 0.9rem;">
                        <i class="fas fa-circle me-2"></i>Regular (60% - 79%)
                    </span>
                    <span class="fw-bold text-dark" style="font-size: 1.1rem;">{{ $regulares }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pb-2">
                    <span class="badge-ineficiente w-100 text-start bg-transparent text-danger border-0 px-0" style="font-size: 0.9rem;">
                        <i class="fas fa-circle me-2"></i>Ineficiente (< 60%)
                    </span>
                    <span class="fw-bold text-dark" style="font-size: 1.1rem;">{{ $ineficientes }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- PIE DE PÁGINA --}}
<div class="text-center text-muted small py-4 mt-2">
    <i class="fas fa-info-circle me-1"></i> La merma se calcula mediante el algoritmo de remanente inútil sobre el ancho de la bobina consumida. <br>
    Datos actualizados el {{ now()->format('d/m/Y \a \l\a\s H:i') }}
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gráfico Donut (Distribución de Eficiencia)
        const ctxDonut = document.getElementById('donutChart').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: ['Óptimos', 'Regulares', 'Ineficientes'],
                datasets: [{
                    data: [{{ $optimos }}, {{ $regulares }}, {{ $ineficientes }}],
                    backgroundColor: ['#15803d', '#f59e0b', '#dc2626'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 12,
                        titleFont: { size: 14 },
                        bodyFont: { size: 14 },
                        callbacks: {
                            label: function(ctx) {
                                return ' ' + ctx.label + ': ' + ctx.raw + ' cortes';
                            }
                        }
                    }
                },
                cutout: '75%'
            }
        });
    });
</script>
@endpush

@endsection