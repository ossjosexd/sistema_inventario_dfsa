@extends('layouts.app')

@section('titulo_pagina', 'Detalle del Rollo')
@section('contenido')

    <div class="card-premium">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Rollo: {{ $rollo->codigo }}</h5>
            <a href="{{ route('inventario.index') }}" class="btn btn-sm btn-outline-premium">Volver</a>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr><th>Código:</th><td>{{ $rollo->codigo }}</td></tr>
                <tr><th>Artículo:</th><td>{{ $rollo->articulo->nombre ?? 'N/A' }} ({{ $rollo->articulo->codigo ?? '' }})</td></tr>
                <tr><th>Largo:</th><td>{{ number_format($rollo->largo_metros, 2) }} m</td></tr>
                <tr><th>Ancho:</th><td>{{ $rollo->ancho_mm }} mm</td></tr>
                <tr><th>Área Total:</th><td>{{ number_format($rollo->area_total, 2) }} m²</td></tr>
                <tr><th>Stock Disponible:</th>
                    <td>
                        @if($rollo->stock_disponible_metros > 0)
                            <span class="badge bg-success text-white">{{ number_format($rollo->stock_disponible_metros, 2) }} m²</span>
                        @else
                            <span class="badge bg-secondary text-white">Agotado</span>
                        @endif
                    </td>
                </tr>
                <tr><th>Fecha Ingreso:</th><td>{{ \Carbon\Carbon::parse($rollo->fecha_ingreso)->format('d/m/Y') }}</td></tr>
            </table>
        </div>
    </div>

@endsection