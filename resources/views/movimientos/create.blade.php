@extends('layouts.app')

@section('titulo_pagina', 'Nueva Entrada de Inventario')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/movimientos.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">📦 Registrar Nueva Entrada</h2>
        <p class="text-muted">Ingresa un nuevo rollo al inventario seleccionando el artículo y sus dimensiones</p>
    </div>
    <a href="{{ route('movements.index') }}" class="btn btn-outline-premium">
        <i class="fas fa-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<!-- Tarjeta del formulario -->
<div class="card-premium" style="max-width: 700px; margin: 0 auto;">
    <div class="card-header" style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
        <i class="fas fa-plus-circle me-2" style="color: #1a4a3a;"></i>
        <span style="font-weight: 600; color: #1a4a3a;">Nuevo Ingreso</span>
    </div>
    <div class="card-body" style="padding: 28px 30px;">

        <form action="{{ route('movements.store') }}" method="POST">
            @csrf

            <!-- Buscador de artículos -->
            <div class="mb-3">
                <label for="search_articulo" class="form-label" style="font-weight: 600; color: #1e293b;">
                    <i class="fas fa-search me-1"></i> Buscar Artículo
                </label>
                <input type="text" id="search_articulo" class="form-control" placeholder="Escribe para buscar un artículo..." autofocus
                       style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 10px 14px;">
                <small class="text-muted">Escribe el código o nombre del artículo para filtrar la lista</small>
            </div>

            <!-- Select de artículos -->
            <div class="mb-3">
                <label for="articulo_id" class="form-label" style="font-weight: 600; color: #1e293b;">
                    <i class="fas fa-tag me-1"></i> Artículo Seleccionado
                </label>
                <select id="articulo_id" name="articulo_id" class="form-select" required
                        style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 10px 14px; height: auto;">
                    <option value="" disabled selected>Selecciona un artículo...</option>
                    @foreach($productsData as $id => $product)
                        <option value="{{ $id }}">{{ $product['descripcion'] }}</option>
                    @endforeach
                </select>
                @error('articulo_id')
                    <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <!-- Dimensiones -->
            <div class="mb-3" style="background: #f8fafc; border-radius: 16px; padding: 18px 20px; border: 1px solid #e2e8f0;">
                <p style="font-weight: 600; color: #1a4a3a; margin-bottom: 12px;">
                    <i class="fas fa-ruler-combined me-2"></i>Dimensiones del material
                </p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="largo_m" class="form-label" style="font-weight: 500; color: #334155;">Largo (m)</label>
                        <input type="number" step="any" id="largo_m" name="largo_m" class="form-control dimension-input" 
                               placeholder="Ej: 10.5" min="0" required
                               style="border-radius: 10px; border: 2px solid #e2e8f0; padding: 10px 14px;">
                        @error('largo_m')
                            <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="ancho_mm" class="form-label" style="font-weight: 500; color: #334155;">Ancho (mm)</label>
                        <input type="number" step="any" id="ancho_mm" name="ancho_mm" class="form-control dimension-input" 
                               placeholder="Ej: 1200" min="0" required
                               style="border-radius: 10px; border: 2px solid #e2e8f0; padding: 10px 14px;">
                        @error('ancho_mm')
                            <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mt-3">
                    <label for="metros_cuadrados" class="form-label" style="font-weight: 500; color: #334155;">
                        <i class="fas fa-calculator me-1"></i> Metros Cuadrados (m²) — Cantidad a Ingresar
                    </label>
                    <input type="text" id="metros_cuadrados" class="form-control" readonly 
                           style="background-color: #e9ecef; font-weight: bold; border-radius: 10px; border: 2px solid #dee2e6; padding: 10px 14px;">
                    <small class="text-muted">El área se calcula automáticamente al ingresar largo y ancho.</small>
                </div>
            </div>

            <!-- Fecha -->
            <div class="mb-3">
                <label for="movement_date" class="form-label" style="font-weight: 600; color: #1e293b;">
                    <i class="fas fa-calendar-alt me-1"></i> Fecha de Entrada
                </label>
                <input type="date" id="movement_date" name="movement_date" class="form-control" 
                       value="{{ old('movement_date', date('Y-m-d')) }}" required
                       style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 10px 14px;">
                @error('movement_date')
                    <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <!-- Notas -->
            <div class="mb-3">
                <label for="notes" class="form-label" style="font-weight: 600; color: #1e293b;">
                    <i class="fas fa-sticky-note me-1"></i> Notas / Observaciones
                </label>
                <textarea id="notes" name="notes" class="form-control" rows="3" 
                          style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 10px 14px;">Ingreso manual de inventario</textarea>
                @error('notes')
                    <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <!-- Botón -->
            <button type="submit" class="btn btn-premium w-100 py-3" style="font-size: 1.05rem; letter-spacing: 0.5px;">
                <i class="fas fa-save me-2"></i>Registrar Entrada
            </button>
        </form>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Datos de productos desde PHP
        const productsData = {!! json_encode($productsData) !!};
        const articuloSelect = document.getElementById('articulo_id');
        const searchInput = document.getElementById('search_articulo');
        const largoInput = document.getElementById('largo_m');
        const anchoInput = document.getElementById('ancho_mm');
        const m2Input = document.getElementById('metros_cuadrados');

        // Función para calcular metros cuadrados
        function calcularMetrosCuadrados() {
            const largo = parseFloat(largoInput.value) || 0;
            const anchoMM = parseFloat(anchoInput.value) || 0;
            if (largo > 0 && anchoMM > 0) {
                const m2 = (largo * (anchoMM / 1000)).toFixed(2);
                m2Input.value = m2;
            } else {
                m2Input.value = '';
            }
        }

        // Filtrar artículos en el select según búsqueda (con texto en minúsculas)
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const options = articuloSelect.options;
            let firstVisible = null;

            for (let i = 0; i < options.length; i++) {
                const text = options[i].textContent.toLowerCase();
                const match = text.includes(searchTerm);
                options[i].style.display = match ? '' : 'none';
                if (match && !firstVisible) {
                    firstVisible = options[i];
                }
            }

            // Si hay un solo resultado visible, seleccionarlo automáticamente (opcional)
        });

        // Al seleccionar manualmente, limpiar búsqueda (opcional)
        articuloSelect.addEventListener('change', function() {
            // Si se selecciona un valor, podemos limpiar el input de búsqueda
        });

        // Eventos para recalcular m² al cambiar largo/ancho
        largoInput.addEventListener('input', calcularMetrosCuadrados);
        anchoInput.addEventListener('input', calcularMetrosCuadrados);

        // Si ya hay valores, calcular al cargar
        calcularMetrosCuadrados();

        // Para que el select sea más accesible, al escribir en el input de búsqueda
        // y presionar Enter, seleccionar el primer resultado visible
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const options = articuloSelect.options;
                for (let i = 0; i < options.length; i++) {
                    if (options[i].style.display !== 'none') {
                        articuloSelect.value = options[i].value;
                        break;
                    }
                }
            }
        });
    });
</script>

@endsection