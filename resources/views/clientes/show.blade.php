@extends('layouts.app')

@section('titulo_pagina', 'Detalle del Cliente')
@section('contenido')

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card-premium">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Cliente: {{ $cliente->nombre }}</h5>
                    <a href="{{ route('clientes.index') }}" class="btn btn-sm btn-outline-premium">Volver</a>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr><th>Código:</th><td>{{ $cliente->codigo }}</td></tr>
                        <tr><th>Documento:</th><td>{{ $cliente->tipo_documento }} {{ $cliente->numero_documento }}</td></tr>
                        <tr><th>Email:</th><td>{{ $cliente->email ?? '—' }}</td></tr>
                        <tr><th>Teléfono:</th><td>{{ $cliente->telefono ?? '—' }}</td></tr>
                        <tr><th>Dirección:</th><td>{{ $cliente->direccion ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card-premium">
                <div class="card-header">
                    <h5 class="mb-0">Pedidos del cliente</h5>
                </div>
                <div class="card-body">
                    @if($cliente->pedidos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Fecha</th>
                                        <th>Artículo</th>
                                        <th>Piezas</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cliente->pedidos as $pedido)
                                    <tr>
                                        <td>{{ $pedido->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y') }}</td>
                                        <td>{{ $pedido->articulo->nombre ?? 'N/A' }}</td>
                                        <td>{{ $pedido->cantidad_piezas }}</td>
                                        <td>
                                            <span class="badge {{ $pedido->estado == 'pendiente' ? 'bg-warning' : ($pedido->estado == 'cortado' ? 'bg-info' : 'bg-success') }} text-white">
                                                {{ ucfirst($pedido->estado) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">Este cliente no tiene pedidos registrados.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection