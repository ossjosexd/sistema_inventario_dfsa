@extends('layouts.app')

@section('titulo_pagina', 'Parámetros Generales')
@section('contenido')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card-premium">
            <div class="card-header">
                <h5 class="mb-0">Configuración de parámetros</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('configuraciones.guardar.parametros') }}" method="POST" class="form-premium">
                    @csrf

                    <div class="mb-3">
                        <label for="unidad_defecto" class="form-label">Unidad de medida por defecto</label>
                        <select class="form-select @error('unidad_defecto') is-invalid @enderror" id="unidad_defecto" name="unidad_defecto">
                            <option value="">-- Seleccione --</option>
                            <option value="m²" {{ old('unidad_defecto', $configs['unidad_defecto']->valor ?? '') == 'm²' ? 'selected' : '' }}>Metros cuadrados (m²)</option>
                            <option value="m" {{ old('unidad_defecto', $configs['unidad_defecto']->valor ?? '') == 'm' ? 'selected' : '' }}>Metros lineales (m)</option>
                            <option value="mm" {{ old('unidad_defecto', $configs['unidad_defecto']->valor ?? '') == 'mm' ? 'selected' : '' }}>Milímetros (mm)</option>
                            <option value="unidad" {{ old('unidad_defecto', $configs['unidad_defecto']->valor ?? '') == 'unidad' ? 'selected' : '' }}>Unidad</option>
                        </select>
                        @error('unidad_defecto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="formato_fecha" class="form-label">Formato de fecha</label>
                        <select class="form-select @error('formato_fecha') is-invalid @enderror" id="formato_fecha" name="formato_fecha">
                            <option value="">-- Seleccione --</option>
                            <option value="d/m/Y" {{ old('formato_fecha', $configs['formato_fecha']->valor ?? '') == 'd/m/Y' ? 'selected' : '' }}>dd/mm/aaaa (31/12/2025)</option>
                            <option value="m/d/Y" {{ old('formato_fecha', $configs['formato_fecha']->valor ?? '') == 'm/d/Y' ? 'selected' : '' }}>mm/dd/aaaa (12/31/2025)</option>
                            <option value="Y-m-d" {{ old('formato_fecha', $configs['formato_fecha']->valor ?? '') == 'Y-m-d' ? 'selected' : '' }}>aaaa-mm-dd (2025-12-31)</option>
                        </select>
                        @error('formato_fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stock_minimo_alerta" class="form-label">Stock mínimo para alerta (m²)</label>
                        <input type="number" step="0.01" min="0" class="form-control @error('stock_minimo_alerta') is-invalid @enderror" id="stock_minimo_alerta" name="stock_minimo_alerta" value="{{ old('stock_minimo_alerta', $configs['stock_minimo_alerta']->valor ?? '') }}">
                        <small class="text-muted">Si el stock disponible de un rollo es menor a este valor, se mostrará una alerta.</small>
                        @error('stock_minimo_alerta')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-premium">Guardar parámetros</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection