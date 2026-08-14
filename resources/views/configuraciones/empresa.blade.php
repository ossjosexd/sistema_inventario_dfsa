@extends('layouts.app')

@section('titulo_pagina', 'Configuración de la Empresa')
@section('contenido')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card-premium">
            <div class="card-header">
                <h5 class="mb-0">Datos de la empresa</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('configuraciones.guardar.empresa') }}" method="POST" enctype="multipart/form-data" class="form-premium">
                    @csrf

                    <div class="mb-3 text-center">
                        @php $logo = $configs['empresa_logo']->valor ?? null; @endphp
                        @if($logo)
                            <img src="{{ asset('storage/'.$logo) }}" alt="Logo" style="max-height: 100px; margin-bottom: 15px;">
                        @endif
                        <label for="empresa_logo" class="form-label">Logo de la empresa</label>
                        <input type="file" class="form-control @error('empresa_logo') is-invalid @enderror" id="empresa_logo" name="empresa_logo" accept="image/*">
                        @error('empresa_logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="empresa_nombre" class="form-label">Nombre de la empresa</label>
                            <input type="text" class="form-control @error('empresa_nombre') is-invalid @enderror" id="empresa_nombre" name="empresa_nombre" value="{{ old('empresa_nombre', $configs['empresa_nombre']->valor ?? '') }}" required>
                            @error('empresa_nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="empresa_rif" class="form-label">RIF</label>
                            <input type="text" class="form-control @error('empresa_rif') is-invalid @enderror" id="empresa_rif" name="empresa_rif" value="{{ old('empresa_rif', $configs['empresa_rif']->valor ?? '') }}">
                            @error('empresa_rif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="empresa_direccion" class="form-label">Dirección</label>
                        <textarea class="form-control @error('empresa_direccion') is-invalid @enderror" id="empresa_direccion" name="empresa_direccion" rows="3">{{ old('empresa_direccion', $configs['empresa_direccion']->valor ?? '') }}</textarea>
                        @error('empresa_direccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="empresa_telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control @error('empresa_telefono') is-invalid @enderror" id="empresa_telefono" name="empresa_telefono" value="{{ old('empresa_telefono', $configs['empresa_telefono']->valor ?? '') }}">
                            @error('empresa_telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="empresa_email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('empresa_email') is-invalid @enderror" id="empresa_email" name="empresa_email" value="{{ old('empresa_email', $configs['empresa_email']->valor ?? '') }}">
                            @error('empresa_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-premium">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection