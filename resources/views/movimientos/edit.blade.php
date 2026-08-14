@extends('layouts.app')

@section('titulo_pagina', 'Editar Movimiento')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/movimientos.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">Editar Movimiento #{{ $movement->id }}</h2>
        <p class="text-muted">Modifica los datos del registro. El sistema recalculará el stock automáticamente.</p>
    </div>
    <a href="{{ route('movements.index') }}" class="btn btn-outline-premium">
        <i class="fas fa-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<div class="card-premium" style="max-width: 750px; margin: 0 auto;">
    <div class="card-header"><i class="fas fa-edit me-2"></i>Editar Movimiento</div>
    <div class="card-body">
        <form action="{{ route('movements.update', $movement->id) }}" method="POST" id="editForm">
            @csrf
            @method('PUT')

            @if ($movement->tipo_movimiento == 'salida')
                <div class="mb-3">
                    <label for="client_id" class="form-label">Cliente</label>
                    <select id="client_id" name="client_id" class="form-select" required>
                        <option value="" disabled>Selecciona un cliente...</option>
                        @foreach ($clientes as $id => $nombre)
                            <option value="{{ $id }}" {{ old('client_id', $movement->cliente_id) == $id ? 'selected' : '' }}>
                                {{ $nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="mb-3">
                <label for="product_id" class="form-label">Producto</label>
                <select id="product_id" name="product_id" class="form-select" required>
                    <option value="" disabled>Selecciona un producto...</option>
                    @foreach ($productsData as $id => $product)
                        @php
                            $selected = (old('product_id', $movement->rollo_id) == $id);
                        @endphp
                        <option value="{{ $id }}" 
                                data-largo="{{ $product['largo_metros'] ?? 0 }}"
                                data-ancho="{{ $product['ancho_mm'] ?? 0 }}"
                                data-stock="{{ $product['stock_disponible_metros'] ?? 0 }}"
                                {{ $selected ? 'selected' : '' }}>
                            {{ $product['descripcion'] }} ({{ $product['unidad_medida'] }})
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Información del rollo seleccionado (solo lectura) -->
            <div id="rollo-info" class="mb-3" style="display: {{ old('product_id', $movement->rollo_id) ? 'block' : 'none' }}; background: #f8fafc; border-radius: 12px; padding: 15px; border: 1px solid #e2e8f0;">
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

            @if ($movement->tipo_movimiento == 'salida')
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="largo_retirar" class="form-label">Largo retirado (m)</label>
                        <input type="number" step="any" id="largo_retirar" name="largo_retirar" class="form-control" placeholder="Ej: 10.5" min="0" value="{{ old('largo_retirar', $movement->largo_retirar ?? '') }}">
                    </div>
                    <div class="col-6">
                        <label for="ancho_retirar" class="form-label">Ancho retirado (mm)</label>
                        <input type="number" step="any" id="ancho_retirar" name="ancho_retirar" class="form-control" placeholder="Ej: 300" min="0" value="{{ old('ancho_retirar', $movement->ancho_retirar ?? '') }}">
                    </div>
                </div>

                <!-- Área calculada automáticamente (con 2 decimales) -->
                <div class="mb-3">
                    <label for="quantity" class="form-label">Cantidad que se retiró (m²)</label>
                    <input type="number" step="any" id="quantity" name="quantity" class="form-control" placeholder="Se calcula automáticamente" value="{{ old('quantity', $movement->cantidad) }}" required min="0.01" readonly style="background-color: #e9ecef; font-weight: bold;">
                    <div id="calculo-info" class="text-muted small mt-1">El área se calcula automáticamente: largo × (ancho / 1000)</div>
                    @error('quantity')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            @else
                <!-- Para entradas: cantidad manual -->
                <div class="mb-3">
                    <label for="quantity" class="form-label">Cantidad (m²)</label>
                    <input type="number" step="any" id="quantity" name="quantity" class="form-control" placeholder="Ej: 10.50" value="{{ old('quantity', number_format($movement->cantidad, 2)) }}" required min="0.01">
                    @error('quantity')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="mb-3">
                <label for="movement_date" class="form-label">Fecha</label>
                <input type="date" id="movement_date" name="movement_date" class="form-control" value="{{ old('movement_date', $movement->fecha_movimiento ?? date('Y-m-d')) }}" required>
                @error('movement_date')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notas / Observaciones</label>
                @php
                    $notaLimpia = preg_replace('/\[DIMENSIONES_ORIGINALES:\s*{[^}]+}\]/', '', $movement->observaciones ?? '');
                    $notaLimpia = trim($notaLimpia);
                @endphp
                <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $notaLimpia) }}</textarea>
                @error('notes')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-premium w-100 py-2">
                    <i class="fas fa-sync-alt me-2"></i>Actualizar Movimiento
                </button>
                <a href="{{ route('movements.index') }}" class="btn btn-outline-premium w-100 py-2">
                    <i class="fas fa-times me-2"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSelect = document.getElementById('product_id');
        const rolloInfo = document.getElementById('rollo-info');
        const rolloLargo = document.getElementById('rollo-largo');
        const rolloAncho = document.getElementById('rollo-ancho');
        const rolloStock = document.getElementById('rollo-stock');

        const largoRetirar = document.getElementById('largo_retirar');
        const anchoRetirar = document.getElementById('ancho_retirar');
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
            // Solo para salidas
            if (largoRetirar && anchoRetirar && quantityInput) {
                const largo = parseFloat(largoRetirar.value) || 0;
                const ancho = parseFloat(anchoRetirar.value) || 0;
                if (largo > 0 && ancho > 0) {
                    const m2 = (largo * (ancho / 1000));
                    quantityInput.value = m2.toFixed(2);  // 🔥 2 decimales
                } else {
                    quantityInput.value = '';
                }
            }
        }

        productSelect.addEventListener('change', actualizarInfoRollo);
        if (largoRetirar) {
            largoRetirar.addEventListener('input', calcularArea);
            anchoRetirar.addEventListener('input', calcularArea);
        }

        // Ejecutar al cargar
        actualizarInfoRollo();

        // 🔥 Formatear el valor inicial a 2 decimales
        if (quantityInput && quantityInput.value) {
            const val = parseFloat(quantityInput.value);
            if (!isNaN(val)) {
                quantityInput.value = val.toFixed(2);
            }
        }
    });
</script>

@endsection