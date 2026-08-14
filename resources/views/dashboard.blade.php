@extends('layouts.app')

@section('titulo_pagina', 'Dashboard')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-0" style="color: #1a4a3a; font-weight: 700;">
                    👋 Hola, {{ Auth::user()->name }}
                </h3>
                <p class="text-muted small mb-0">
                    {{ now()->format('l, d \d\e F \d\e Y') }}
                </p>
            </div>
            <div>
            </div>
        </div>
    </div>
</div>

<!-- Tarjetas principales -->
<div class="row g-4">
    @php
        $totalRollos = \App\Models\Rollo::count();
        $totalPedidos = \App\Models\Pedido::count();
        $pedidosPendientes = \App\Models\Pedido::where('estado', 'pendiente')->count();
        $totalClientes = \App\Models\Cliente::count();
        $totalCortes = \App\Models\CorteOptimizado::count();
        $areaTotal = \App\Models\Rollo::sum('stock_disponible_metros');
    @endphp

    <!-- Inventario -->
    <div class="col-md-3 col-6">
        <a href="{{ route('inventario.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 transition-hover">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Inventario</span>
                        <h3 class="mb-0 fw-bold" style="color: #1a4a3a;">{{ $totalRollos }}</h3>
                        <small class="text-muted">rollos</small>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-boxes fa-2x" style="color: #1a4a3a;"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="badge bg-light text-dark rounded-pill">
                        <i class="fas fa-arrow-up text-success me-1"></i> 
                        {{ number_format($areaTotal, 0) }} m² disponibles
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Pedidos -->
    <div class="col-md-3 col-6">
        <a href="{{ route('pedidos.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 transition-hover">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Pedidos</span>
                        <h3 class="mb-0 fw-bold" style="color: #1a4a3a;">{{ $totalPedidos }}</h3>
                        <small class="text-muted">registrados</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-clipboard-list fa-2x" style="color: #0d6efd;"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">
                        <i class="fas fa-clock me-1"></i> 
                        {{ $pedidosPendientes }} pendientes
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Clientes -->
    <div class="col-md-3 col-6">
        <a href="{{ route('clientes.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 transition-hover">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Clientes</span>
                        <h3 class="mb-0 fw-bold" style="color: #1a4a3a;">{{ $totalClientes }}</h3>
                        <small class="text-muted">activos</small>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-users fa-2x" style="color: #0dcaf0;"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="badge bg-light text-dark rounded-pill">
                        <i class="fas fa-user-check text-success me-1"></i> 
                        {{ $totalClientes > 0 ? '+ ' . $totalClientes : 'Sin' }} clientes
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Cortes Optimizados -->
    <div class="col-md-3 col-6">
        <a href="{{ route('optimizar.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 transition-hover">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Cortes</span>
                        <h3 class="mb-0 fw-bold" style="color: #1a4a3a;">{{ $totalCortes }}</h3>
                        <small class="text-muted">optimizados</small>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-cut fa-2x" style="color: #dc3545;"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="badge bg-light text-dark rounded-pill">
                        <i class="fas fa-check-circle text-success me-1"></i> 
                        {{ $totalCortes > 0 ? 'Último corte hoy' : 'Sin cortes' }}
                    </span>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Accesos rápidos -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="text-muted mb-3"><i class="fas fa-bolt me-2"></i>Acciones rápidas</h6>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('inventario.create') }}" class="btn btn-outline-premium rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i>Nuevo Rollo
                </a>
                <a href="{{ route('pedidos.create') }}" class="btn btn-outline-premium rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i>Nuevo Pedido
                </a>
                <a href="{{ route('optimizar.index') }}" class="btn btn-outline-premium rounded-pill px-4">
                    <i class="fas fa-calculator me-2"></i>Optimizar Corte
                </a>
            </div>
        </div>
    </div>
</div>


@endsection