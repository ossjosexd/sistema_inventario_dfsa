@extends('layouts.app')

@section('titulo_pagina', 'Detalle del Pedido')
@section('contenido')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Pedido #{{ $pedido->id }}</h2>
        <div>
            <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-premium me-2">
                <i class="fas fa-edit me-1"></i>Editar
            </a>
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-premium">
                <i class="fas fa-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card-premium">
                <div class="card-header">
                    <h5 class="mb-0">Información del Pedido</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr><th width="180">Cliente:</th><td>{{ $pedido->cliente->nombre ?? 'N/A' }}</td></tr>
                        <tr><th>RIF/Doc:</th><td>{{ $pedido->cliente->tipo_documento ?? '' }} {{ $pedido->cliente->numero_documento ?? '' }}</td></tr>
                        <tr><th>Artículo:</th><td>{{ $pedido->articulo->nombre ?? 'N/A' }} ({{ $pedido->articulo->codigo ?? '' }})</td></tr>
                        <tr><th>Largo solicitado:</th><td>{{ number_format($pedido->largo_solicitado, 2) }} m</td></tr>
                        <tr><th>Ancho solicitado:</th><td>{{ number_format($pedido->ancho_solicitado * 1000, 0) }} mm</td></tr>
                        <tr><th>Cantidad de piezas:</th><td>{{ $pedido->cantidad_piezas }}</td></tr>
                        <tr><th>Área total:</th><td>{{ number_format($pedido->largo_solicitado * $pedido->ancho_solicitado * $pedido->cantidad_piezas, 2) }} m²</td></tr>
                        <tr><th>Fecha del pedido:</th><td>{{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y') }}</td></tr>
                        <tr><th>Estado:</th>
                            <td>
                                @php
                                    $estadoClass = match($pedido->estado) {
                                        'pendiente' => 'bg-warning',
                                        'cortado' => 'bg-info',
                                        'entregado' => 'bg-success',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $estadoClass }} text-white px-3 py-2 rounded-pill">{{ ucfirst($pedido->estado) }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card-premium">
                <div class="card-header">
                    <h5 class="mb-0">Cortes asociados</h5>
                </div>
                <div class="card-body">
                    @if($pedido->cortesOptimizados->count() > 0)
                        <div class="table-responsive-custom">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Rollo</th>
                                        <th>Largo (m)</th>
                                        <th>Ancho (mm)</th>
                                        <th>Cantidad</th>
                                        <th>Desperdicio (m²)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pedido->cortesOptimizados as $corte)
                                    <tr>
                                        <td>{{ $corte->rollo->codigo ?? 'N/A' }}</td>
                                        <td>{{ number_format($corte->largo_corte, 2) }}</td>
                                        <td>{{ number_format($corte->ancho_corte * 1000, 0) }}</td>
                                        <td>{{ $corte->cantidad }}</td>
                                        <td>{{ number_format($corte->desperdicio_metros, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No hay cortes registrados para este pedido.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection