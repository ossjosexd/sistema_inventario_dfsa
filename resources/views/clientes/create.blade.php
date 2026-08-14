@extends('layouts.app')

@section('titulo_pagina', 'Nuevo Cliente')
@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">Nuevo Cliente</h2>
        <p class="text-muted">Registra un nuevo cliente en el sistema</p>
    </div>
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-premium">
        <i class="fas fa-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<div class="card-premium" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header"><i class="fas fa-user-plus me-2"></i>Datos del Cliente</div>
    <div class="card-body">
        <form action="{{ route('clientes.store') }}" method="POST">
            @csrf

            <!-- Código autogenerado -->
            <div class="mb-3">
                <label for="codigo" class="form-label">Código</label>
                <input type="text" id="codigo" class="form-control" value="{{ $codigoAutomatico }}" readonly disabled style="background-color: #e9ecef; font-weight: 600; color: #1a4a3a;">
                <small class="text-muted">El código se genera automáticamente.</small>
                <input type="hidden" name="codigo" value="{{ $codigoAutomatico }}">
            </div>

            <!-- Nombre -->
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" placeholder="Ej: Distribuidora XYZ" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Documento: dos columnas horizontales -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                    <select id="tipo_documento" name="tipo_documento" class="form-select @error('tipo_documento') is-invalid @enderror">
                        <option value="">Seleccione...</option>
                        <option value="RIF" {{ old('tipo_documento') == 'RIF' ? 'selected' : '' }}>RIF</option>
                        <option value="Cédula" {{ old('tipo_documento') == 'Cédula' ? 'selected' : '' }}>Cédula</option>
                    </select>
                    @error('tipo_documento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="numero_documento" class="form-label">Número de Documento</label>
                    <input type="text" id="numero_documento" name="numero_documento" class="form-control @error('numero_documento') is-invalid @enderror" value="{{ old('numero_documento') }}" placeholder="Ej: J-12345678-9">
                    @error('numero_documento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Email y Teléfono: dos columnas horizontales -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="cliente@empresa.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}" placeholder="0412-1234567">
                    @error('telefono')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Dirección -->
            <div class="mb-3">
                <label for="direccion" class="form-label">Dirección</label>
                <textarea id="direccion" name="direccion" class="form-control @error('direccion') is-invalid @enderror" rows="3" placeholder="Dirección completa del cliente">{{ old('direccion') }}</textarea>
                @error('direccion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium">
                    <i class="fas fa-save me-2"></i>Guardar Cliente
                </button>
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-premium">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<style>
    .btn-premium {
        background: #1a4a3a;
        color: white;
        border: none;
        border-radius: 30px;
        padding: 10px 24px;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-premium:hover {
        background: #0d2b21;
        transform: translateY(-2px);
        color: white;
        box-shadow: 0 4px 12px rgba(26, 74, 58, 0.25);
    }
    .btn-outline-premium {
        background: transparent;
        border: 1.5px solid #1a4a3a;
        color: #1a4a3a;
        border-radius: 30px;
        padding: 8px 22px;
        font-weight: 500;
        font-size: 0.85rem;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-outline-premium:hover {
        background: #1a4a3a;
        color: white;
    }
    .card-premium {
        border: none;
        border-radius: 24px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        background: white;
    }
    .card-premium .card-header {
        background: white;
        border-bottom: 1px solid #f0f2f5;
        padding: 16px 24px;
        font-weight: 600;
        font-size: 1rem;
        color: #1a4a3a;
    }
    .form-control, .form-select {
        border: 1.5px solid #e0e8e4;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 0.9rem;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1a4a3a;
        box-shadow: 0 0 0 3px rgba(26, 74, 58, 0.1);
    }
    .form-control:disabled, .form-control[readonly] {
        background-color: #f1f5f9;
        color: #1e293b;
    }
</style>

@endsection