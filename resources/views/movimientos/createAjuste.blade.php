@extends('layouts.app')

@section('titulo_pagina', 'Ajuste de Inventario')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/movimientos.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">Registrar Ajuste de Inventario</h2>
        <p class="text-muted">Corrige el stock por conteo físico, daños u otras razones</p>
    </div>
    <a href="{{ route('movements.index') }}" class="btn btn-outline-premium">
        <i class="fas fa-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<div class="card-premium" style="max-width: 750px; margin: 0 auto;">
    <div class="card-header"><i class="fas fa-wrench me-2"></i>Nuevo Ajuste</div>
    <div class="card-body">
        <form action="{{ route('movements.storeAjuste') }}" method="POST">
            @csrf

            <!-- Tipo de ajuste -->
            <div class="mb-3">
                <label for="adjustment_type" class="form-label">Tipo de Ajuste</label>
                <select id="adjustment_type" name="adjustment_type" class="form-select" required>
                    <option value="" disabled {{ old('adjustment_type') ? '' : 'selected' }}>Selecciona el tipo...</option>
                    <option value="ajuste_positivo" {{ old('adjustment_type') == 'ajuste_positivo' ? 'selected' : '' }}>Ajuste Positivo (+)</option>
                    <option value="ajuste_negativo" {{ old('adjustment_type') == 'ajuste_negativo' ? 'selected' : '' }}>Ajuste Negativo (-)</option>
                </select>
                @error('adjustment_type')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Ajuste positivo: Crear nuevo rollo -->
            <div id="ajuste-positivo-campos" style="display: none;">
                <div class="mb-3">
                    <label for="articulo_id" class="form-label">Artículo</label>
                    <select id="articulo_id" name="articulo_id" class="form-select">
                        <option value="" disabled selected>Selecciona un artículo...</option>
                        @foreach ($articulosData as $id => $articulo)
                            <option value="{{ $id }}" {{ old('articulo_id') == $id ? 'selected' : '' }}>
                                {{ $articulo['descripcion'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('articulo_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="largo_m" class="form-label">Largo (m)</label>
                        <input type="number" step="any" id="largo_m" class="form-control" placeholder="Ej: 10.5" min="0.01">
                    </div>
                    <div class="col-6">
                        <label for="ancho_mm" class="form-label">Ancho (mm)</label>
                        <input type="number" step="any" id="ancho_mm" class="form-control" placeholder="Ej: 1200" min="1">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="cantidad_m2" class="form-label">Cantidad (m²)</label>
                    <input type="number" step="any" id="cantidad_m2" class="form-control" placeholder="Se calcula automáticamente" readonly style="background-color: #e9ecef;">
                    <input type="hidden" id="quantity_positive" name="quantity">
                    <small class="text-muted">El área se calcula automáticamente con largo × ancho.</small>
                </div>
            </div>

            <!-- Ajuste negativo: Descontar de un rollo existente -->
            <div id="ajuste-negativo-campos" style="display: none;">
                <div class="mb-3">
                    <label for="product_id" class="form-label">Producto a Ajustar</label>
                    <select id="product_id" name="product_id" class="form-select" required>
                        <option value="" disabled selected>Selecciona un producto...</option>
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
                            <small class="text-muted">Stock actual</small>
                            <p class="fw-bold mb-0 text-primary" id="rollo-stock">--</p>
                        </div>
                    </div>
                </div>

                <!-- Dimensiones para calcular el ajuste negativo -->
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="largo_ajuste" class="form-label">Largo de la pieza (m)</label>
                        <input type="number" step="any" id="largo_ajuste" class="form-control" placeholder="Ej: 10.5" min="0.01" value="{{ old('largo_ajuste') }}">
                        <small class="text-muted">Largo de la pieza que motiva el ajuste</small>
                    </div>
                    <div class="col-6">
                        <label for="ancho_ajuste" class="form-label">Ancho de la pieza (mm)</label>
                        <input type="number" step="any" id="ancho_ajuste" class="form-control" placeholder="Ej: 1200" min="1" value="{{ old('ancho_ajuste') }}">
                        <small class="text-muted">Ancho de la pieza que motiva el ajuste</small>
                    </div>
                </div>

                <!-- Cantidad calculada automáticamente -->
                <div class="mb-3">
                    <label for="quantity" class="form-label">Cantidad a Ajustar (m²) <span class="text-muted small">(se calcula automáticamente)</span></label>
                    <input type="number" step="any" id="quantity" name="quantity" class="form-control" value="{{ old('quantity') }}" required min="0.01" readonly style="background-color: #e9ecef; font-weight: bold;">
                    <div id="stock-warning" class="text-danger small mt-1" style="display: none;">⚠️ El ajuste negativo excede el stock disponible.</div>
                    @error('quantity')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Fecha -->
            <div class="mb-3">
                <label for="movement_date" class="form-label">Fecha del Ajuste</label>
                <input type="date" id="movement_date" name="movement_date" class="form-control" value="{{ old('movement_date', date('Y-m-d')) }}" required>
                @error('movement_date')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Motivo -->
            <div class="mb-3">
                <label for="notes" class="form-label">Razón del Ajuste (Obligatorio)</label>
                <textarea id="notes" name="notes" class="form-control" rows="3" required placeholder="Ej: Conteo físico fin de mes, producto dañado...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-premium w-100 py-2">
                <i class="fas fa-save me-2"></i>Registrar Ajuste
            </button>
        </form>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== MOSTRAR/OCULTAR CAMPOS SEGÚN TIPO DE AJUSTE =====
        const adjustmentType = document.getElementById('adjustment_type');
        const positivoCampos = document.getElementById('ajuste-positivo-campos');
        const negativoCampos = document.getElementById('ajuste-negativo-campos');

        adjustmentType.addEventListener('change', function() {
            if (this.value === 'ajuste_positivo') {
                positivoCampos.style.display = 'block';
                negativoCampos.style.display = 'none';
                document.getElementById('product_id').required = false;
                document.getElementById('articulo_id').required = true;
                document.getElementById('quantity').required = false;
            } else if (this.value === 'ajuste_negativo') {
                positivoCampos.style.display = 'none';
                negativoCampos.style.display = 'block';
                document.getElementById('product_id').required = true;
                document.getElementById('articulo_id').required = false;
                document.getElementById('quantity').required = true;
            } else {
                positivoCampos.style.display = 'none';
                negativoCampos.style.display = 'none';
                document.getElementById('product_id').required = false;
                document.getElementById('articulo_id').required = false;
                document.getElementById('quantity').required = false;
            }
        });
        adjustmentType.dispatchEvent(new Event('change'));

        // ===== CÁLCULO DE m² PARA AJUSTE POSITIVO =====
        const largoM = document.getElementById('largo_m');
        const anchoMM = document.getElementById('ancho_mm');
        const cantidadM2 = document.getElementById('cantidad_m2');
        const quantityPositive = document.getElementById('quantity_positive');

        function calcularM2() {
            const largo = parseFloat(largoM.value) || 0;
            const ancho = parseFloat(anchoMM.value) || 0;
            if (largo > 0 && ancho > 0) {
                const m2 = (largo * (ancho / 1000)).toFixed(2);
                cantidadM2.value = m2;
                quantityPositive.value = m2;
            } else {
                cantidadM2.value = '';
                quantityPositive.value = '';
            }
        }

        largoM.addEventListener('input', calcularM2);
        anchoMM.addEventListener('input', calcularM2);

        // ===== SELECCIÓN DE PRODUCTO (para ajuste negativo) =====
        const productSelect = document.getElementById('product_id');
        const rolloInfo = document.getElementById('rollo-info');
        const rolloLargo = document.getElementById('rollo-largo');
        const rolloAncho = document.getElementById('rollo-ancho');
        const rolloStock = document.getElementById('rollo-stock');

        const largoAjuste = document.getElementById('largo_ajuste');
        const anchoAjuste = document.getElementById('ancho_ajuste');
        const quantityInput = document.getElementById('quantity');
        const stockWarning = document.getElementById('stock-warning');

        let currentStock = 0;

        function actualizarInfoRollo() {
            const selected = productSelect.options[productSelect.selectedIndex];
            if (selected && selected.value) {
                const largo = parseFloat(selected.dataset.largo) || 0;
                const ancho = parseFloat(selected.dataset.ancho) || 0;
                const stock = parseFloat(selected.dataset.stock) || 0;
                currentStock = stock;

                rolloLargo.textContent = largo.toFixed(2) + ' m';
                rolloAncho.textContent = ancho.toFixed(0) + ' mm';
                rolloStock.textContent = stock.toFixed(2) + ' m²';
                rolloInfo.style.display = 'block';
            } else {
                rolloInfo.style.display = 'none';
                currentStock = 0;
            }
            calcularCantidad();
        }

        function calcularCantidad() {
            const largo = parseFloat(largoAjuste.value) || 0;
            const ancho = parseFloat(anchoAjuste.value) || 0;
            const tipo = adjustmentType.value;

            if (tipo === 'ajuste_negativo' && largo > 0 && ancho > 0) {
                const m2 = largo * (ancho / 1000);
                quantityInput.value = m2.toFixed(2);

                // Validar stock solo para ajustes negativos
                if (m2 > currentStock) {
                    stockWarning.style.display = 'block';
                    quantityInput.style.borderColor = '#dc3545';
                } else {
                    stockWarning.style.display = 'none';
                    quantityInput.style.borderColor = '';
                }
            } else {
                quantityInput.value = '';
                stockWarning.style.display = 'none';
                quantityInput.style.borderColor = '';
            }
        }

        productSelect.addEventListener('change', actualizarInfoRollo);
        largoAjuste.addEventListener('input', calcularCantidad);
        anchoAjuste.addEventListener('input', calcularCantidad);

        // Ejecutar al cargar si hay un producto seleccionado
        actualizarInfoRollo();
    });
</script>

@endsection