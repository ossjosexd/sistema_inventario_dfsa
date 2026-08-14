@extends('layouts.app')

@section('titulo_pagina', 'Detalle del Artículo')
@section('contenido')

    <div class="card-premium">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Artículo: {{ $articulo->nombre }}</h5>
            <a href="{{ route('articulos.index') }}" class="btn btn-sm btn-outline-premium">Volver</a>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr><th width="200">Código:</th><td>{{ $articulo->codigo }}</td></tr>
                <tr><th>Nombre:</th><td>{{ $articulo->nombre }}</td></tr>
                <tr><th>Descripción:</th><td>{{ $articulo->descripcion ?? 'Sin descripción' }}</td></tr>
                <tr><th>Unidad de Medida:</th><td>{{ $articulo->unidad_medida }}</td></tr>
                <tr><th>Fecha de creación:</th><td>{{ $articulo->created_at->format('d/m/Y H:i') }}</td></tr>
                <tr><th>Última actualización:</th><td>{{ $articulo->updated_at->format('d/m/Y H:i') }}</td></tr>
            </table>
        </div>
    </div>

@endsection