@extends('layouts.app')

@section('titulo_pagina', 'Ingresar Rollo')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/inventario_entrada.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black;">Ingresar Nuevo Rollo</h2>
        <p class="text-muted">Registra un nuevo rollo en el inventario</p>
    </div>
    <a href="{{ route('inventario.index') }}" class="btn btn-outline-premium shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i> Por favor, corrige los siguientes errores:
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('inventario.store') }}" method="POST">
            @csrf

            <div class="row g-4">
                <!-- Código -->
                <div class="col-md-6">
                    <label for="codigo" class="form-label fw-semibold">Código del Rollo <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('codigo') is-invalid @enderror" id="codigo" name="codigo" value="{{ old('codigo') }}" placeholder="Ej: R-001" required>
                    @error('codigo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Artículo -->
                <div class="col-md-6">
                    <label for="articulo_id" class="form-label fw-semibold">Artículo <span class="text-danger">*</span></label>
                    <select class="form-select @error('articulo_id') is-invalid @enderror" id="articulo_id" name="articulo_id" required>
                        <option value="">Seleccionar artículo...</option>
                        @foreach($articulos ?? [] as $articulo)
                            <option value="{{ $articulo->id }}" {{ old('articulo_id') == $articulo->id ? 'selected' : '' }}>
                                {{ $articulo->nombre }} ({{ $articulo->codigo ?? '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('articulo_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if(!isset($articulos) || count($articulos) == 0)
                        <small class="text-muted">⚠️ No hay artículos registrados. <a href="{{ route('articulos.create') }}">Crea uno</a> primero.</small>
                    @endif
                </div>

                <!-- Largo -->
                <div class="col-md-6">
                    <label for="largo_metros" class="form-label fw-semibold">Largo (metros) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0.01" class="form-control @error('largo_metros') is-invalid @enderror" id="largo_metros" name="largo_metros" value="{{ old('largo_metros') }}" placeholder="Ej: 10.00" required>
                    @error('largo_metros')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Ancho -->
                <div class="col-md-6">
                    <label for="ancho_mm" class="form-label fw-semibold">Ancho (mm) <span class="text-danger">*</span></label>
                    <input type="number" step="1" min="1" class="form-control @error('ancho_mm') is-invalid @enderror" id="ancho_mm" name="ancho_mm" value="{{ old('ancho_mm') }}" placeholder="Ej: 2000" required>
                    @error('ancho_mm')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Botones -->
                <div class="col-12 d-flex gap-3 pt-3">
                    <button type="submit" class="btn btn-premium px-5 py-2">
                        <i class="fas fa-save me-2"></i>Guardar Rollo
                    </button>
                    <a href="{{ route('inventario.index') }}" class="btn btn-outline-premium px-4 py-2">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection