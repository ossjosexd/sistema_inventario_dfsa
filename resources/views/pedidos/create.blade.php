@extends('layouts.app')

@section('titulo_pagina', 'Nuevo Pedido')
@section('contenido')
<Link rel="stylesheet" href="{{ asset('css/pedidos.css') }}">

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />


<div class="card-premium">
    <div class="card-header">
        <h5 class="mb-0">Registrar nuevo pedido</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pedidos.store') }}" method="POST" class="form-premium">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="cliente_id" class="form-label">Cliente</label>
                    <!-- Select con buscador  -->
                    <select class="form-select @error('cliente_id') is-invalid @enderror" id="cliente_id" name="cliente_id" required>
                        <option value="">-- Seleccione un cliente --</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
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
                    <!-- Select con buscador -->
                    <select class="form-select @error('articulo_id') is-invalid @enderror" id="articulo_id" name="articulo_id" required>
                        <option value="">-- Seleccione un artículo --</option>
                        @foreach($articulos as $articulo)
                            <option value="{{ $articulo->id }}" {{ old('articulo_id') == $articulo->id ? 'selected' : '' }}>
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
                    <input type="number" step="0.01" class="form-control @error('largo_solicitado') is-invalid @enderror" id="largo_solicitado" name="largo_solicitado" value="{{ old('largo_solicitado') }}" required>
                    @error('largo_solicitado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="ancho_solicitado_mm" class="form-label">Ancho (mm)</label>
                    <input type="number" step="1" class="form-control @error('ancho_solicitado_mm') is-invalid @enderror" id="ancho_solicitado_mm" name="ancho_solicitado_mm" value="{{ old('ancho_solicitado_mm') }}" required>
                    <small class="text-muted">Ingrese el ancho en milímetros</small>
                    @error('ancho_solicitado_mm')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="cantidad_piezas" class="form-label">Cantidad de piezas</label>
                    <input type="number" min="1" step="1" class="form-control @error('cantidad_piezas') is-invalid @enderror" id="cantidad_piezas" name="cantidad_piezas" value="{{ old('cantidad_piezas') }}" required>
                    @error('cantidad_piezas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                        <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="cortado" {{ old('estado') == 'cortado' ? 'selected' : '' }}>Cortado</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control @error('observaciones') is-invalid @enderror" id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
                    @error('observaciones')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-premium">Guardar pedido</button>
                <a href="{{ route('pedidos.index') }}" class="btn btn-outline-premium">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<!-- ===== SCRIPTS DE SELECT2 ===== -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Inicializar Select2 para Cliente
        $('#cliente_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: '-- Seleccione un cliente --',
            allowClear: true
        });

        // Inicializar Select2 para Artículo
        $('#articulo_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: '-- Seleccione un artículo --',
            allowClear: true
        });

        // Si el usuario envió el formulario y hubo un error, Select2 debe mantener la selección
        if ($('#cliente_id').val()) {
            $('#cliente_id').trigger('change');
        }
        if ($('#articulo_id').val()) {
            $('#articulo_id').trigger('change');
        }
    });
</script>

@endsection