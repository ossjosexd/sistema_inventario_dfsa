@extends('layouts.app')

@section('titulo_pagina', 'Optimización de Cortes')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/optimizacion.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: #000000; font-weight: 700;">
            <i class="fas fa-cubes me-2" style="color: #1a4a3a;"></i>Optimización de Cortes
        </h2>
        <p class="text-muted">Selecciona los parámetros para generar el plan de corte perfecto</p>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
        <i class="fas fa-check-circle me-2"></i>{!! nl2br(e(session('success'))) !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card seleccion-card mb-5">
    <div class="card-body">
        <form action="{{ route('optimizar.calcular') }}" method="POST" id="optimizacionForm">
            @csrf
            
            <div class="row g-4 align-items-start">
                <div class="col-md-5">
                    <div class="d-flex align-items-center mb-2">
                        <div class="icon-box">
                            <i class="fas fa-clipboard-list fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0 ms-2 text-dark">1. Selecciona el Pedido</h6>
                    </div>
                    <div class="form-floating">
                        <select name="pedido_id" id="pedido_id" class="form-select" required>
                            <option value="">-- Selecciona un pedido --</option>
                            @foreach($pedidos as $pedido)
                                @php
                                    $cortadas = $pedido->cantidad_cortada ?? 0;
                                    $pendientes = $pedido->cantidad_piezas - $cortadas;
                                @endphp
                                <option value="{{ $pedido->id }}" 
                                        data-articulo-id="{{ $pedido->articulo_id }}"
                                        data-articulo-nombre="{{ $pedido->articulo->nombre ?? 'Sin material' }}"
                                        {{ old('pedido_id') == $pedido->id ? 'selected' : '' }}>
                                    {{ $pedido->cliente->nombre ?? 'Cliente' }} 
                                    ({{ $pedido->largo_solicitado }}m × {{ number_format($pedido->ancho_solicitado*1000,0) }}mm, {{ $pedido->cantidad_piezas }} pzas)
                                    @if($cortadas > 0) - [✂️ {{ $cortadas }}/{{ $pedido->cantidad_piezas }}] @endif
                                </option>
                            @endforeach
                        </select>
                        <label for="pedido_id">Pedido Pendiente</label>
                    </div>
                    <div id="pedido-material-nota" class="mt-2 nota-material d-none">
                        <i class="fas fa-tag me-1"></i> Material: <strong id="material-texto">-</strong>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="d-flex align-items-center mb-2">
                        <div class="icon-box">
                            <i class="fas fa-roll fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0 ms-2 text-dark">2. Selecciona el Rollo</h6>
                    </div>
                    <div class="form-floating">
                        <select name="rollo_id" id="rollo_id" class="form-select" required>
                            <option value="">-- Selecciona un rollo --</option>
                        </select>
                        <label for="rollo_id">Rollo Disponible</label>
                    </div>
                    <div id="rollo-loader" class="mt-2 loader">
                        <i class="fas fa-spinner fa-spin"></i> Cargando rollos disponibles...
                    </div>
                </div>

                <div class="col-md-2 d-flex align-items-center justify-content-md-end">
                    <button type="submit" class="btn btn-moderno w-100" id="btnCalcular">
                        <i class="fas fa-calculator me-2"></i>Calcular
                    </button>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="form-check p-3 bg-light rounded-3 border border-1 border-light-subtle">
                        <input type="checkbox" class="form-check-input" id="permitir_rotacion" name="permitir_rotacion" value="1" checked>
                        <label class="form-check-label fw-medium" for="permitir_rotacion">
                            <i class="fas fa-rotate me-1 text-muted"></i> Permitir rotación de piezas (optimiza el aprovechamiento del material)
                        </label>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pedidoSelect = document.getElementById('pedido_id');
        const rolloSelect = document.getElementById('rollo_id');
        const loader = document.getElementById('rollo-loader');
        const notaMaterial = document.getElementById('pedido-material-nota');
        const materialTexto = document.getElementById('material-texto');

        function cargarRollos() {
            let pedidoId = pedidoSelect.value;
            
            // Resetear select
            rolloSelect.innerHTML = '<option value="">-- Selecciona un rollo --</option>';
            
            if (!pedidoId) {
                notaMaterial.classList.add('d-none');
                return;
            }

            // Usar el atributo data-articulo-nombre en lugar de parsear el texto
            let selectedOption = pedidoSelect.options[pedidoSelect.selectedIndex];
            let articuloNombre = selectedOption.getAttribute('data-articulo-nombre') || 'Sin material';
            materialTexto.textContent = articuloNombre;
            notaMaterial.classList.remove('d-none');

            // Mostrar loader
            loader.style.display = 'block';

            // Fetch usando la URL con el ID directamente
            fetch(`/optimizar/rollos-por-pedido/${pedidoId}`)
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw new Error(err.error || 'Error en el servidor'); });
                    }
                    return response.json();
                })
                .then(data => {
                    loader.style.display = 'none';
                    
                    if (data.length > 0) {
                        data.forEach(rollo => {
                            let opt = document.createElement('option');
                            opt.value = rollo.id;
                            let stock = parseFloat(rollo.stock_disponible_metros) || 0;
                            opt.textContent = `${rollo.codigo} (${rollo.largo_metros}m × ${rollo.ancho_mm}mm) - Stock: ${stock.toFixed(2)} m²`;
                            rolloSelect.appendChild(opt);
                        });
                    } else {
                        let opt = document.createElement('option');
                        opt.value = '';
                        opt.textContent = '⚠️ No hay rollos de este material con stock';
                        opt.disabled = true;
                        opt.style.color = '#dc3545';
                        opt.style.fontWeight = 'bold';
                        rolloSelect.appendChild(opt);
                    }
                })
                .catch(error => {
                    loader.style.display = 'none';
                    console.error('Error al cargar rollos:', error);
                    let opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = '⚠️ Error al cargar el inventario';
                    opt.disabled = true;
                    opt.style.color = '#dc3545';
                    opt.style.fontWeight = 'bold';
                    rolloSelect.appendChild(opt);
                });
        }

        // Cargar si ya hay un pedido seleccionado
        if (pedidoSelect.value) {
            cargarRollos();
        }

        pedidoSelect.addEventListener('change', cargarRollos);
    });
</script>

@endsection