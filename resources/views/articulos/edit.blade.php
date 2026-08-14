@extends('layouts.app')

@section('titulo_pagina', 'Editar Artículo')
@section('contenido')

    <div class="card-premium">
        <div class="card-header">
            <h5 class="mb-0">Editar artículo {{ $articulo->codigo }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('articulos.update', $articulo->id) }}" method="POST" class="form-premium">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="codigo" class="form-label">Código</label>
                        <input type="text" class="form-control @error('codigo') is-invalid @enderror" id="codigo" name="codigo" value="{{ old('codigo', $articulo->codigo) }}" required>
                        @error('codigo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre', $articulo->nombre) }}" required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $articulo->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="unidad_medida" class="form-label">Unidad de medida</label>
                        <select class="form-select @error('unidad_medida') is-invalid @enderror" id="unidad_medida" name="unidad_medida" required>
                            <option value="">-- Seleccione --</option>
                            <option value="m2" {{ old('unidad_medida', $articulo->unidad_medida) == 'm2' ? 'selected' : '' }}>Metros cuadrados (m²)</option>
                            <option value="m" {{ old('unidad_medida', $articulo->unidad_medida) == 'm' ? 'selected' : '' }}>Metros lineales (m)</option>
                            <option value="mm" {{ old('unidad_medida', $articulo->unidad_medida) == 'mm' ? 'selected' : '' }}>Milímetros (mm)</option>
                        </select>
                        @error('unidad_medida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-premium">Actualizar artículo</button>
                    <a href="{{ route('articulos.index') }}" class="btn btn-outline-premium">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

@endsection