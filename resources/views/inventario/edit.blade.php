@extends('layouts.app')

@section('titulo_pagina', 'Editar Rollo')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/inventario_editar.css') }}">

<div class="card-premium" style="max-width: 700px; margin: 0 auto;">
    <div class="card-header">
        <h5 class="mb-0">Editar rollo: {{ $rollo->codigo }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('inventario.update', $rollo->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Código de solo lectura (no se puede modificar) -->
            <div class="mb-3">
                <label for="codigo" class="form-label">Código</label>
                <input type="text" id="codigo" class="form-control" value="{{ $rollo->codigo }}" readonly disabled style="background-color: #e9ecef; font-weight: bold;">
                <small class="text-muted">El código no se puede modificar.</small>
            </div>

            <div class="mb-3">
                <label for="articulo_id" class="form-label">Artículo</label>
                <select name="articulo_id" id="articulo_id" class="form-select @error('articulo_id') is-invalid @enderror" required>
                    <option value="">-- Seleccione un artículo --</option>
                    @foreach($articulos as $articulo)
                        <option value="{{ $articulo->id }}" {{ old('articulo_id', $rollo->articulo_id) == $articulo->id ? 'selected' : '' }}>
                            {{ $articulo->codigo }} - {{ $articulo->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('articulo_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="largo_metros" class="form-label">Largo (m)</label>
                    <input type="number" step="0.01" class="form-control @error('largo_metros') is-invalid @enderror" id="largo_metros" name="largo_metros" value="{{ old('largo_metros', $rollo->largo_metros) }}" required>
                    @error('largo_metros')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="ancho_mm" class="form-label">Ancho (mm)</label>
                    <input type="number" step="1" class="form-control @error('ancho_mm') is-invalid @enderror" id="ancho_mm" name="ancho_mm" value="{{ old('ancho_mm', $rollo->ancho_mm) }}" required>
                    @error('ancho_mm')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-premium">Actualizar rollo</button>
                <a href="{{ route('inventario.index') }}" class="btn btn-outline-premium">Cancelar</a>
            </div>
        </form>
    </div>
</div>

@endsection