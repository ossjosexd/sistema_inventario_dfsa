@extends('layouts.app')

@section('titulo_pagina', 'Resultado de Optimización')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/optimizacion.css') }}">

@php
    // UMBRALES (deben coincidir con los del controlador)
    $umbralMinimoArea = 0.5;   // m²
    $umbralMinimoAncho = 50;   // mm

    $largoPieza = $resultado['largo_pieza'] ?? 0;
    $anchoPiezaMM = ($resultado['ancho_pieza'] ?? 0) * 1000;
    $columnas = $resultado['columnas'] ?? 1;
    $piezasMostrar = min($pedidoSeleccionado->cantidad_piezas, $resultado['piezas_por_rollo']);
    
    $piezasFaltantes = max(0, $pedidoSeleccionado->cantidad_piezas - $piezasMostrar);
    
    $anchoTotalMM = $rolloSeleccionado->ancho_mm;
    
    // Distribución real por filas
    $distribucion = $resultado['distribucion'] ?? [];
    $filasConPiezas = [];
    for ($i = 0; $i < $piezasMostrar; $i++) {
        $pieza = $distribucion[$i] ?? null;
        if (!$pieza) continue;
        $fila = floor($i / $columnas);
        if (!isset($filasConPiezas[$fila])) {
            $filasConPiezas[$fila] = [];
        }
        $filasConPiezas[$fila][] = $pieza;
    }
    
    $filasUsadas = max(count($filasConPiezas), 1);
    $largoTotalCortado = $filasUsadas * $largoPieza;
    $restoLargo = $rolloSeleccionado->largo_metros - $largoTotalCortado;
    
    // Cálculo de remanentes por fila
    $remanentesPorFila = [];
    $areaRemanenteTotal = 0;
    $detalleRemanentes = '';
    foreach ($filasConPiezas as $filaIndex => $piezasFila) {
        $numPiezasFila = count($piezasFila);
        $anchoOcupadoFila = $numPiezasFila * $anchoPiezaMM;
        $anchoRemanenteFila = $anchoTotalMM - $anchoOcupadoFila;
        if ($anchoRemanenteFila > 0) {
            $remanentesPorFila[$filaIndex] = $anchoRemanenteFila;
            $areaRemanenteTotal += $largoPieza * ($anchoRemanenteFila / 1000);
            $detalleRemanentes .= "Fila " . ($filaIndex+1) . ": {$largoPieza}m × {$anchoRemanenteFila}mm";
            // Solo mostrar "retazo aprovechable" si cumple los umbrales
            if ($areaRemanenteTotal >= $umbralMinimoArea && $anchoRemanenteFila >= $umbralMinimoAncho) {
                $detalleRemanentes .= " (retazo aprovechable)";
            }
            $detalleRemanentes .= "<br>";
        }
    }
    
    // Calcular ancho remanente mínimo
    $anchoRemanenteMinimo = !empty($remanentesPorFila) ? min($remanentesPorFila) : 0;
    $seRegistraRetazo = ($areaRemanenteTotal >= $umbralMinimoArea && $anchoRemanenteMinimo >= $umbralMinimoAncho);
    
    // Área de piezas
    $areaPiezas = $piezasMostrar * ($largoPieza * ($anchoPiezaMM / 1000));
    $areaTotalRollo = $rolloSeleccionado->largo_metros * ($anchoTotalMM / 1000);
    $mermaReal = $areaRemanenteTotal;
    $porcentajeMerma = $areaTotalRollo > 0 ? ($mermaReal / $areaTotalRollo) * 100 : 0;
    $areaRestoRollo = $restoLargo * ($anchoTotalMM / 1000);
    
    // Ancho usado total
    $anchoUsadoMM = $columnas * $anchoPiezaMM;
    $anchoRestanteMM = $anchoTotalMM - $anchoUsadoMM;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: #1a4a3a; font-weight: 700;">📐 Plan de Corte Óptimo</h2>
        <p class="text-muted">Optimización con método de Gilmore y Gomory</p>
    </div>
    <a href="{{ route('optimizar.index') }}" class="btn btn-outline-premium">
        <i class="fas fa-arrow-left me-1"></i>Nueva optimización
    </a>
</div>

@if(isset($resultado))
<div class="row g-4">
    <!-- Columna izquierda -->
    <div class="col-lg-4">
        <div class="card-premium">
            <div class="card-header"><i class="fas fa-roll me-2"></i>Datos del rollo</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Código:</th><td><strong>{{ $rolloSeleccionado->codigo }}</strong></td></tr>
                    <tr><th>Artículo:</th><td>{{ $rolloSeleccionado->articulo->nombre ?? 'N/A' }}</td></tr>
                    <tr><th>Dimensiones:</th><td>{{ $rolloSeleccionado->largo_metros }} m × {{ $rolloSeleccionado->ancho_mm }} mm</td></tr>
                    <tr><th>Área total:</th><td><span class="fw-bold">{{ number_format($areaTotalRollo,2) }} m²</span></td></tr>
                </table>
            </div>
        </div>

        <div class="card-premium mt-3">
            <div class="card-header"><i class="fas fa-clipboard-list me-2"></i>Datos del pedido</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Cliente:</th><td>{{ $pedidoSeleccionado->cliente->nombre ?? 'N/A' }}</td></tr>
                    <tr><th>Artículo:</th><td>{{ $pedidoSeleccionado->articulo->nombre ?? 'N/A' }}</td></tr>
                    <tr><th>Pieza:</th><td><strong>{{ $pedidoSeleccionado->largo_solicitado }} m</strong> × <strong>{{ number_format($pedidoSeleccionado->ancho_solicitado*1000,0) }} mm</strong></td></tr>
                    <tr><th>Cantidad solicitada:</th><td><span class="badge bg-primary">{{ $pedidoSeleccionado->cantidad_piezas }}</span></td></tr>
                </table>
            </div>
        </div>

        <div class="card-premium mt-3">
            <div class="card-header"><i class="fas fa-chart-pie me-2"></i>Resumen del plan</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Piezas a cortar:</th><td><span class="fw-bold fs-5 text-success">{{ $piezasMostrar }}</span></td></tr>
                    <tr><th>Piezas posibles:</th><td>{{ $resultado['piezas_por_rollo'] }}</td></tr>
                    <tr><th>Área utilizada:</th><td>{{ number_format($areaPiezas,2) }} m²</td></tr>
                    <tr>
                        <th>Remanente en ancho:</th>
                        <td>
                            <span class="text-danger fw-bold">{{ number_format($mermaReal,2) }} m²</span>
                            <span class="text-muted">({{ number_format($porcentajeMerma,2) }}%)</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Resto del rollo:</th>
                        <td>
                            <span class="text-info fw-bold">{{ number_format($areaRestoRollo,2) }} m²</span>
                            <span class="text-muted">({{ number_format($restoLargo,2) }} m × {{ $anchoTotalMM }} mm)</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Faltan por cortar:</th>
                        <td>
                            <span class="badge bg-warning text-dark fw-bold fs-6">
                                {{ $piezasFaltantes }} pzas
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Columna derecha -->
    <div class="col-lg-8">
        <div class="card-premium">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-arrows-alt me-2"></i>Vista en planta del rollo completo</span>
                <span class="text-muted small">
                    {{ $piezasMostrar }} pieza(s) · {{ $filasUsadas }} fila(s) × {{ $columnas }} columna(s)
                </span>
            </div>
            <div class="card-body">
                @if($resultado['piezas_por_rollo'] > 0 && !empty($resultado['distribucion']) && $piezasMostrar > 0)
                    
                    <div class="grafico-rollo">
                        <div class="grilla-cortes">
                            @php
                                $indiceGlobal = 0;
                            @endphp
                            @for($f = 0; $f < $filasUsadas; $f++)
                                <div class="fila-cortes">
                                    @php
                                        $piezasEnFila = $filasConPiezas[$f] ?? [];
                                        $numPiezasFila = count($piezasEnFila);
                                        $anchoOcupadoFila = $numPiezasFila * $anchoPiezaMM;
                                        $anchoRemanenteFila = $anchoTotalMM - $anchoOcupadoFila;
                                    @endphp
                                    @foreach($piezasEnFila as $pieza)
                                        @php
                                            $numPieza = $indiceGlobal + 1;
                                            $indiceGlobal++;
                                        @endphp
                                        <div class="celda-corte" 
                                             style="flex: {{ $anchoPiezaMM }} 1 0;"
                                             title="Pieza {{ $numPieza }}: {{ $pieza['largo'] }}m × {{ $pieza['ancho'] * 1000 }}mm | F{{ $f+1 }}·C{{ $loop->iteration }}">
                                            <div class="num-pieza">{{ $numPieza }}</div>
                                            <div class="medidas">{{ $pieza['largo'] }}m × {{ $pieza['ancho'] * 1000 }}mm</div>
                                            <div class="posicion">F{{ $f+1 }}·C{{ $loop->iteration }}</div>
                                        </div>
                                    @endforeach
                                    @if($anchoRemanenteFila > 0)
                                        <div class="celda-remanente {{ ($areaRemanenteTotal >= $umbralMinimoArea && $anchoRemanenteFila >= $umbralMinimoAncho) ? 'retazo' : '' }}" 
                                             style="flex: {{ $anchoRemanenteFila }} 0 0; min-width: {{ max(24, $anchoRemanenteFila / 4) }}px;"
                                             title="Remanente en ancho de esta fila: {{ $anchoRemanenteFila }} mm">
                                            @if($areaRemanenteTotal >= $umbralMinimoArea && $anchoRemanenteFila >= $umbralMinimoAncho)
                                                Retazo
                                            @endif
                                            {{ $anchoRemanenteFila }}mm
                                        </div>
                                    @endif
                                </div>
                            @endfor
                            <!-- Resto del rollo -->
                            @if($restoLargo > 0)
                                <div class="fila-resto-rollo">
                                    <span>Resto del rollo intacto: <strong>{{ number_format($restoLargo, 2) }} m × {{ $anchoTotalMM }} mm</strong></span>
                                </div>
                            @endif
                        </div>

                        <div class="leyenda-grafico">
                            <span><span class="color-box" style="background: #2d6b55;"></span> {{ $piezasMostrar }} pieza(s) de {{ $anchoPiezaMM }}mm de ancho</span>
                            @if(!empty($remanentesPorFila))
                                <span><span class="color-box" style="background: #f59e0b;"></span> Remanente en ancho del tramo cortado</span>
                                @if($areaRemanenteTotal >= $umbralMinimoArea && max($remanentesPorFila) >= $umbralMinimoAncho)
                                    <span><span class="color-box" style="background: #f97316;"></span> Retazo potencial (ancho ≥ {{ $umbralMinimoAncho }}mm)</span>
                                @endif
                            @endif
                            @if($restoLargo > 0)
                                <span><span class="color-box" style="background: #e2e8f0;"></span> Resto del rollo ({{ number_format($restoLargo, 2) }} m × {{ $anchoTotalMM }} mm) intacto</span>
                            @endif
                            <span><span class="color-box" style="background: #e2e8f0;"></span> Ancho total: {{ $anchoTotalMM }} mm</span>
                        </div>

                        <div class="info-distribucion">
                            <i class="fas fa-info-circle me-1"></i>
                            Distribución: <strong>{{ $piezasMostrar }}</strong> pieza(s) 
                            en <strong>{{ $columnas }}</strong> columna(s) × <strong>{{ $filasUsadas }}</strong> fila(s) 
                            (largo del tramo cortado: <strong>{{ $largoTotalCortado }} m</strong>)
                            @if($restoLargo > 0)
                                <br><i class="fas fa-arrow-right me-1 text-success"></i>
                                Resto del rollo: <strong>{{ number_format($restoLargo, 2) }} m × {{ $anchoTotalMM }} mm</strong> (intacto)
                            @endif
                        </div>
                    </div>

                    <!-- Badges -->
                    <div class="mt-4 d-flex flex-wrap justify-content-center gap-3">
                        <span class="badge bg-success bg-opacity-10 text-success resumen-badge">
                            <i class="fas fa-check-circle me-1"></i> {{ $piezasMostrar }} piezas a cortar
                        </span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary resumen-badge">
                            <i class="fas fa-square me-1"></i> {{ $resultado['piezas_por_rollo'] - $piezasMostrar }} disponibles
                        </span>
                        <span class="badge bg-danger bg-opacity-10 text-danger resumen-badge">
                            <i class="fas fa-trash-alt me-1"></i> Merma: {{ number_format($mermaReal, 2) }} m² ({{ number_format($porcentajeMerma, 2) }}%)
                        </span>
                        <span class="badge bg-warning bg-opacity-10 text-warning resumen-badge">
                            <i class="fas fa-arrows-alt-h me-1"></i> Remanente: {{ $anchoRestanteMM }} mm
                        </span>
                        <span class="badge bg-info bg-opacity-10 text-info resumen-badge">
                            <i class="fas fa-clock me-1"></i> Faltan: {{ $piezasFaltantes }} pzas
                        </span>
                    </div>

                    <hr>
                    <form action="{{ route('optimizar.aplicar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="rollo_id" value="{{ $rolloSeleccionado->id }}">
                        <input type="hidden" name="pedido_id" value="{{ $pedidoSeleccionado->id }}">
                        <input type="hidden" name="distribucion" value="{{ json_encode($resultado['distribucion']) }}">
                        <button type="submit" class="btn btn-premium w-100 py-3">
                            <i class="fas fa-check-circle me-2"></i>Aplicar este plan de corte
                        </button>
                    </form>

                    <!-- Cálculo del remanente -->
                    <div class="card-premium mt-3 card-remanente-pos">
                        <div class="card-header"><i class="fas fa-calculator me-2"></i>Cálculo del remanente</div>
                        <div class="card-body">
                            <div class="remanente-texto">
                                <strong>Rollo disponible:</strong> {{ $rolloSeleccionado->largo_metros }} m × {{ $rolloSeleccionado->ancho_mm }} mm<br>
                                <strong>Piezas a cortar:</strong> {{ $piezasMostrar }} piezas de {{ $largoPieza }} m × {{ $anchoPiezaMM }} mm<br>
                                <strong>Largo del tramo cortado:</strong> {{ $filasUsadas }} fila(s) × {{ $largoPieza }} m = <strong>{{ $largoTotalCortado }} m</strong><br>
                                <strong>Columnas usadas:</strong> {{ $columnas }} (de {{ $resultado['columnas'] ?? 0 }} posibles)<br>
                                <strong>Ancho ocupado:</strong> {{ $columnas }} × {{ $anchoPiezaMM }} mm = <strong>{{ $columnas * $anchoPiezaMM }} mm</strong><br>
                                <strong>Ancho restante:</strong> {{ $anchoTotalMM }} − {{ $columnas * $anchoPiezaMM }} = <strong>{{ $anchoRestanteMM }} mm</strong><br><br>

                                ➡️ <strong>Detalle de remanentes por fila:</strong><br>
                                @if(!empty($remanentesPorFila))
                                    {!! $detalleRemanentes !!}
                                    <strong>Área remanente total:</strong> {{ number_format($areaRemanenteTotal, 2) }} m²<br>
                                @else
                                    No hay remanente en ancho en ninguna fila.<br>
                                @endif
                                <br>

                                ➡️ <strong>Queda en este tramo:</strong><br>
                                @if(!empty($remanentesPorFila))
                                    @foreach($remanentesPorFila as $filaIdx => $rem)
                                        Fila {{ $filaIdx+1 }}: {{ $largoPieza }} m × {{ $rem }} mm ({{ number_format($largoPieza * ($rem/1000), 2) }} m²)<br>
                                    @endforeach
                                    <span class="text-success fw-bold">Área remanente total = {{ number_format($areaRemanenteTotal, 2) }} m²</span>
                                @else
                                    No hay remanente.<br>
                                    <span class="text-success fw-bold">Área remanente = 0.00 m²</span>
                                @endif
                            </div>

                            {{-- Mensaje de registro de retazo --}}
                            @if($areaRemanenteTotal > 0)
                                <div class="mt-2 p-2 rounded-3 {{ $seRegistraRetazo ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }}">
                                    <i class="fas {{ $seRegistraRetazo ? 'fa-check-circle' : 'fa-info-circle' }} me-1"></i>
                                    @if($seRegistraRetazo)
                                        ✅ Este remanente se registrará como retazo en el inventario.
                                    @else
                                        ℹ️ Este remanente NO se registrará en inventario. Requiere área ≥ {{ $umbralMinimoArea }} m² y ancho ≥ {{ $umbralMinimoAncho }} mm.
                                        <small class="d-block text-muted">
                                            (Área: {{ number_format($areaRemanenteTotal,2) }} m² | Ancho mínimo: {{ $anchoRemanenteMinimo }} mm)
                                        </small>
                                    @endif
                                </div>
                            @endif

                            @if($restoLargo > 0)
                                <div class="resto-rollo">
                                    <i class="fas fa-arrow-right me-1"></i> El resto del rollo (<strong>{{ number_format($restoLargo, 2) }} m × {{ $rolloSeleccionado->ancho_mm }} mm</strong>) permanece intacto.
                                </div>
                            @endif
                        </div>
                    </div>

                @else
                    <div class="sin-piezas">
                        <i class="fas fa-cubes"></i>
                        <h5>No se pudo generar el plan</h5>
                        <p class="text-muted">Las piezas no caben en este rollo.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

@endsection