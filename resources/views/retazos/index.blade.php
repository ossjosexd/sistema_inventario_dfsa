@extends('layouts.app')

@section('titulo_pagina', 'Gestión de Retazos')
@section('contenido')

<div class="card-premium">
    <div class="card-header">
        <h5 class="mb-0">Listado de Retazos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Artículo</th>
                        <th>Dimensiones</th>
                        <th>Stock (m²)</th>
                        <th>Fecha ingreso</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($retazos as $retazo)
                        <tr>
                            <td><strong>{{ $retazo->codigo }}</strong></td>
                            <td>{{ $retazo->articulo->nombre ?? 'N/A' }}</td>
                            <td>{{ $retazo->largo_metros }} m × {{ $retazo->ancho_mm }} mm</td>
                            <td>{{ number_format($retazo->stock_disponible_metros, 2) }}</td>
                            <td>{{ $retazo->fecha_ingreso }}</td>
                            <td>{{ $retazo->observaciones ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No hay retazos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $retazos->links() }}
    </div>
</div>

@endsection