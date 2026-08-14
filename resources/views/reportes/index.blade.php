@extends('layouts.app')

@section('titulo_pagina', 'Reportes')
@section('contenido')

<style> 
    .card-premium {
        border: none;
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        background: white;
        transition: all 0.3s ease;
    }
    .hover-effect {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .hover-effect:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
    }
    .hover-effect:hover div {
        color: #0d2b21 !important;
    }

</style>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">
            <i class="fas fa-chart-pie me-2" style="color: #1a4a3a;"></i>Reportes
        </h2>
        <p class="text-muted">Selecciona el tipo de reporte que deseas generar</p>
    </div>
</div>

<div class="row g-4">
    <!-- Movimientos -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('reportes.movimientos') }}" class="text-decoration-none">
            <div class="card-premium p-4 text-center hover-effect">
                <div style="font-size: 3rem; color: #1a4a3a;">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <h5 class="fw-bold mt-3 mb-1" style="color: black;">Movimientos</h5>
                <p class="text-muted small mb-0">Entradas y salidas de inventario</p>
            </div>
        </a>
    </div>

    <!-- Clientes -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('reportes.clientes') }}" class="text-decoration-none">
            <div class="card-premium p-4 text-center hover-effect">
                <div style="font-size: 3rem; color: #1a4a3a;">
                    <i class="fas fa-users"></i>
                </div>
                <h5 class="fw-bold mt-3 mb-1" style="color: black;">Clientes</h5>
                <p class="text-muted small mb-0">Listado de clientes del sistema</p>
            </div>
        </a>
    </div>

    <!-- Pedidos -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('reportes.pedidos') }}" class="text-decoration-none">
            <div class="card-premium p-4 text-center hover-effect">
                <div style="font-size: 3rem; color: #1a4a3a;">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h5 class="fw-bold mt-3 mb-1" style="color: black;">Pedidos</h5>
                <p class="text-muted small mb-0">Historial de pedidos de clientes</p>
            </div>
        </a>
    </div>

    <!-- Artículos -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('reportes.articulos') }}" class="text-decoration-none">
            <div class="card-premium p-4 text-center hover-effect">
                <div style="font-size: 3rem; color: #1a4a3a;">
                    <i class="fas fa-cube"></i>
                </div>
                <h5 class="fw-bold mt-3 mb-1" style="color: black;">Artículos</h5>
                <p class="text-muted small mb-0">Catálogo de artículos disponibles</p>
            </div>
        </a>
    </div>

    <!-- Optimización -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('reportes.optimizacion') }}" class="text-decoration-none">
            <div class="card-premium p-4 text-center hover-effect">
                <div style="font-size: 3rem; color: #1a4a3a;">
                    <i class="fas fa-cut"></i>
                </div>
                <h5 class="fw-bold mt-3 mb-1" style="color: black;">Optimización</h5>
                <p class="text-muted small mb-0">Cortes y planes de optimización</p>
            </div>
        </a>
    </div>

    <!-- Inventario General (extra) -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('reportes.inventario') }}" class="text-decoration-none">
            <div class="card-premium p-4 text-center hover-effect">
                <div style="font-size: 3rem; color: #1a4a3a;">
                    <i class="fas fa-warehouse"></i>
                </div>
                <h5 class="fw-bold mt-3 mb-1" style="color: black;">Inventario</h5>
                <p class="text-muted small mb-0">Stock actual de rollos</p>
            </div>
        </a>
    </div>
</div>

@endsection