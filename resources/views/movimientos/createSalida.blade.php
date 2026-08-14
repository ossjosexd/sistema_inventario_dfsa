@extends('layouts.app')

@section('titulo_pagina', 'Nueva Salida de Inventario')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/movimientos.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">Registrar Nueva Salida</h2>
        <p class="text-muted">Completa los datos para registrar un despacho de producto a un cliente</p>
    </div>
    <a href="{{ route('movements.index') }}" class="btn btn-outline-premium">
        <i class="fas fa-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<div class="card-premium" style="max-width: 750px; margin: 0 auto;">
    <div class="card-header"><i class="fas fa-truck me-2"></i>Registrar Salida</div>
    <div class="card-body">
        <form action="{{ route('movements.storeSalida') }}" method="POST">
            @csrf

            <!-- Cliente con búsqueda -->
            <div class="mb-3">
                <label for="search_client" class="form-label">Buscar Cliente</label>
                <input type="text" id="search_client" class="form-control" placeholder="Escribe para buscar un cliente..." autofocus>
            </div>

            <div class="mb-3">
                <label for="client_id" class="form-label">Cliente</label>
                <select id="client_id" name="client_id" class="form-select" required>
                    <option value="" disabled selected>Selecciona un cliente...</option>
                    @foreach ($clientes as $id => $nombre_empresa)
                        <option value="{{ $id }}" {{ old('client_id') == $id ? 'selected' : '' }}>
                            {{ $nombre_empresa }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Producto (rollo) -->
            <div class="mb-3">
                <label for="product_id" class="form-label">Producto / Rollo</label>
                <select id="product_id" name="product_id" class="form-select" required>
                    <option value="" disabled selected>Selecciona un rollo...</option>
                    @foreach ($productsData as $id => $product)
                        <option value="{{ $id }}" 
                                data-largo="{{ $product['largo_metros'] ?? 0 }}"
                                data-ancho="{{ $product['ancho_mm'] ?? 0 }}"
                                data-stock="{{ $stockData[$id] ?? 0 }}"
                                {{ old('product_id') == $id ? 'selected' : '' }}>
                            {{ $product['descripcion'] }} ({{ $product['unidad_medida'] }})
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Información del rollo seleccionado -->
            <div id="rollo-info" style="display: none; border: 1px solid #e2e8f0; padding: 15px; margin-bottom: 15px; border-radius: 12px; background: #f8fafc;">
                <div class="row g-3">
                    <div class="col-4">
                        <small class="text-muted">Largo del rollo</small>
                        <p class="fw-bold mb-0" id="rollo-largo">--</p>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Ancho del rollo</small>
                        <p class="fw-bold mb-0" id="rollo-ancho">--</p>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Stock disponible</small>
                        <p class="fw-bold mb-0 text-success" id="rollo-stock">--</p>
                    </div>
                </div>
            </div>

            <!-- Dimensiones de la salida (largo y ancho retirados) -->
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label for="largo_retirar" class="form-label">Largo retirado (m)</label>
                    <input type="number" step="any" id="largo_retirar" name="largo_retirar" class="form-control" placeholder="Ej: 10.5" min="0.01" value="{{ old('largo_retirar') }}">
                    <small class="text-muted">Ingresa el largo de la banda retirada</small>
                </div>
                <div class="col-6">
                    <label for="ancho_retirar" class="form-label">Ancho retirado (mm)</label>
                    <input type="number" step="any" id="ancho_retirar" name="ancho_retirar" class="form-control" placeholder="Ej: 300" min="1" value="{{ old('ancho_retirar') }}">
                    <small class="text-muted">Ingresa el ancho de la banda retirada</small>
                </div>
            </div>

            <!-- Cantidad calculada automáticamente (solo lectura) -->
            <div class="mb-3">
                <label for="quantity_calculated" class="form-label">Cantidad que se retira (m²) <span class="text-muted small">(se calcula automáticamente)</span></label>
                <input type="text" id="quantity_calculated" class="form-control" readonly style="background-color: #e9ecef; font-weight: bold;">
                <input type="hidden" id="quantity" name="quantity" value="{{ old('quantity') }}">
                <div id="calculo-info" class="text-muted small mt-1">Área = Largo × (Ancho / 1000)</div>
                @error('quantity')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Fecha -->
            <div class="mb-3">
                <label for="movement_date" class="form-label">Fecha de Salida</label>
                <input type="date" id="movement_date" name="movement_date" class="form-control" value="{{ old('movement_date', date('Y-m-d')) }}" required>
                @error('movement_date')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Notas -->
            <div class="mb-3">
                <label for="notes" class="form-label">Notas / Observaciones (Opcional)</label>
                <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-premium w-100 py-2">
                <i class="fas fa-save me-2"></i>Registrar Salida
            </button>
        </form>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        //  BÚSQUEDA DE CLIENTES 
        const searchClient = document.getElementById('search_client');
        const clientSelect = document.getElementById('client_id');

        searchClient.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            const options = clientSelect.options;
            let firstVisible = null;
            for (let i = 0; i < options.length; i++) {
                const text = options[i].textContent.toLowerCase();
                const match = text.includes(term);
                options[i].style.display = match ? '' : 'none';
                if (match && !firstVisible) {
                    firstVisible = options[i];
                }
            }
            if (firstVisible && firstVisible.value) {
                clientSelect.value = firstVisible.value;
            } else {
                clientSelect.value = '';
            }
        });

        //  SELECCIÓN DE PRODUCTO 
        const productSelect = document.getElementById('product_id');
        const rolloInfo = document.getElementById('rollo-info');
        const rolloLargo = document.getElementById('rollo-largo');
        const rolloAncho = document.getElementById('rollo-ancho');
        const rolloStock = document.getElementById('rollo-stock');

        const largoRetirar = document.getElementById('largo_retirar');
        const anchoRetirar = document.getElementById('ancho_retirar');
        const quantityCalculated = document.getElementById('quantity_calculated');
        const quantityInput = document.getElementById('quantity');

        function actualizarInfoRollo() {
            const selected = productSelect.options[productSelect.selectedIndex];
            if (selected && selected.value) {
                const largo = parseFloat(selected.dataset.largo) || 0;
                const ancho = parseFloat(selected.dataset.ancho) || 0;
                const stock = parseFloat(selected.dataset.stock) || 0;

                rolloLargo.textContent = largo.toFixed(2) + ' m';
                rolloAncho.textContent = ancho.toFixed(0) + ' mm';
                rolloStock.textContent = stock.toFixed(2) + ' m²';
                rolloInfo.style.display = 'block';
            } else {
                rolloInfo.style.display = 'none';
                rolloLargo.textContent = '--';
                rolloAncho.textContent = '--';
                rolloStock.textContent = '--';
            }
            calcularArea();
        }

        function calcularArea() {
            const largo = parseFloat(largoRetirar.value) || 0;
            const ancho = parseFloat(anchoRetirar.value) || 0;
            if (largo > 0 && ancho > 0) {
                const m2 = (largo * (ancho / 1000));
                quantityCalculated.value = m2.toFixed(2) + ' m²';
                quantityInput.value = m2.toFixed(2);
            } else {
                quantityCalculated.value = '';
                quantityInput.value = '';
            }
        }

        productSelect.addEventListener('change', actualizarInfoRollo);
        largoRetirar.addEventListener('input', calcularArea);
        anchoRetirar.addEventListener('input', calcularArea);

        // Ejecutar al cargar si hay un producto seleccionado
        actualizarInfoRollo();

        // Si el usuario no ingresa dimensiones, permitir ingresar cantidad manual
        // (el campo quantity es el que se envía)
    });
</script>

@endsection