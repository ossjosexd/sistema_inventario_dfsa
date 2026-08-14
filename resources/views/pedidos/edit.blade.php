@extends('layouts.app')

@section('titulo_pagina', 'Editar Pedido')
@section('contenido')

    <div class="card-premium">
        <div class="card-header">
            <h5 class="mb-0">Editar pedido #{{ $pedido->id }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST" class="form-premium">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cliente_id" class="form-label">Cliente</label>
                        <select class="form-select @error('cliente_id') is-invalid @enderror" id="cliente_id" name="cliente_id" required>
                            <option value="">-- Seleccione un cliente --</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id', $pedido->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->codigo }} - {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="articulo_id" class="form-label">Artículo</label>
                        <select class="form-select @error('articulo_id') is-invalid @enderror" id="articulo_id" name="articulo_id" required>
                            <option value="">-- Seleccione un artículo --</option>
                            @foreach($articulos as $articulo)
                                <option value="{{ $articulo->id }}" {{ old('articulo_id', $pedido->articulo_id) == $articulo->id ? 'selected' : '' }}>
                                    {{ $articulo->codigo }} - {{ $articulo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('articulo_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="largo_solicitado" class="form-label">Largo (m)</label>
                        <input type="number" step="0.01" class="form-control @error('largo_solicitado') is-invalid @enderror" id="largo_solicitado" name="largo_solicitado" value="{{ old('largo_solicitado', $pedido->largo_solicitado) }}" required>
                        @error('largo_solicitado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="ancho_solicitado_mm" class="form-label">Ancho (mm)</label>
                        <input type="number" step="1" class="form-control @error('ancho_solicitado_mm') is-invalid @enderror" id="ancho_solicitado_mm" name="ancho_solicitado_mm" value="{{ old('ancho_solicitado_mm', $pedido->ancho_solicitado * 1000) }}" required>
                        <small class="text-muted">Ingrese el ancho en milímetros</small>
                        @error('ancho_solicitado_mm')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="cantidad_piezas" class="form-label">Cantidad de piezas</label>
                        <input type="number" min="1" step="1" class="form-control @error('cantidad_piezas') is-invalid @enderror" id="cantidad_piezas" name="cantidad_piezas" value="{{ old('cantidad_piezas', $pedido->cantidad_piezas) }}" required>
                        @error('cantidad_piezas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                            <option value="pendiente" {{ old('estado', $pedido->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="cortado" {{ old('estado', $pedido->estado) == 'cortado' ? 'selected' : '' }}>Cortado</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control @error('observaciones') is-invalid @enderror" id="observaciones" name="observaciones" rows="3">{{ old('observaciones', $pedido->observaciones) }}</textarea>
                        @error('observaciones')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-premium">Actualizar pedido</button>
                    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-premium">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

@endsection