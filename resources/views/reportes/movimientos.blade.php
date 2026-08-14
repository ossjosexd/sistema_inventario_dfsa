@extends('layouts.app')

@section('titulo_pagina', 'Reporte de Movimientos')
@section('contenido')

<style>
    .card-premium {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        background: white;
    }
    .btn-premium {
        background: #1a4a3a;
        color: white;
        border: none;
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 500;
        font-size: 0.85rem;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-premium:hover {
        background: #0d2b21;
        color: white;
    }
    .btn-outline-premium {
        background: transparent;
        border: 1.5px solid #1a4a3a;
        color: #1a4a3a;
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 500;
        font-size: 0.85rem;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-outline-premium:hover {
        background: #1a4a3a;
        color: white;
    }
    .badge-success-custom { background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 30px; font-weight: 500; font-size: 0.7rem; }
    .badge-danger-custom { background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 30px; font-weight: 500; font-size: 0.7rem; }
    .table-minimal { margin-bottom: 0; }
    .table-minimal thead th {
        background: transparent;
        color: #64748b;
        font-weight: 500;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 16px;
        border-bottom: 1px solid #eef2f0;
    }
    .table-minimal tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.85rem;
    }
    
    /* ===== PAGINACIÓN MODERNA (Estilo DataTables Premium) ===== */
    .pagination {
        display: flex;
        padding-left: 0;
        list-style: none;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: flex-end; /* Alinea a la derecha */
        margin-bottom: 0;
    }
    .pagination .page-item .page-link {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0;
        color: #475569;
        padding: 6px 14px;
        transition: all 0.2s ease;
        font-size: 0.85rem;
        font-weight: 500;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        background: white;
    }
    .pagination .page-item.active .page-link {
        background: #1a4a3a !important;
        border-color: #1a4a3a !important;
        color: white !important;
        box-shadow: 0 4px 6px rgba(26, 74, 58, 0.2);
    }
    .pagination .page-item .page-link:hover:not(.active) {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #1a4a3a;
        transform: translateY(-1px);
    }
    .pagination .page-item.disabled .page-link {
        opacity: 0.4;
        cursor: not-allowed;
        background: white;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">
            <i class="fas fa-exchange-alt me-2" style="color: #1a4a3a;"></i>Reporte de Movimientos
        </h2>
        <p class="text-muted">Historial completo de entradas y salidas de inventario</p>
    </div>
    <div>
        <a href="{{ route('reportes.export.movimientos.excel', request()->all()) }}" class="btn btn-success btn-sm" style="border-radius: 30px; padding: 8px 16px;">
            <i class="fas fa-file-excel me-1"></i> Excel
        </a>
        <a href="{{ route('reportes.export.movimientos.pdf', request()->all()) }}" class="btn btn-danger btn-sm" style="border-radius: 30px; padding: 8px 16px;">
            <i class="fas fa-file-pdf me-1"></i> PDF
        </a>
        <a href="{{ route('reportes.index') }}" class="btn btn-outline-premium btn-sm ms-1">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

<!-- Filtros y búsqueda -->
<div class="card-premium mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.movimientos') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="fecha_desde" class="form-label text-muted small fw-semibold">Fecha desde</label>
                <input type="date" id="fecha_desde" name="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-3">
                <label for="fecha_hasta" class="form-label text-muted small fw-semibold">Fecha hasta</label>
                <input type="date" id="fecha_hasta" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}" style="border-radius: 8px;">
            </div>
            <div class="col-md-2">
                <label for="tipo" class="form-label text-muted small fw-semibold">Tipo</label>
                <select id="tipo" name="tipo" class="form-select" style="border-radius: 8px;">
                    <option value="">Todos</option>
                    <option value="entrada" {{ request('tipo') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                    <option value="salida" {{ request('tipo') == 'salida' ? 'selected' : '' }}>Salida</option>
                    <option value="ajuste" {{ request('tipo') == 'ajuste' ? 'selected' : '' }}>Ajuste</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="cliente_id" class="form-label text-muted small fw-semibold">Cliente</label>
                <select id="cliente_id" name="cliente_id" class="form-select" style="border-radius: 8px;">
                    <option value="">Todos</option>
                    @foreach($clientes as $id => $nombre)
                        <option value="{{ $id }}" {{ request('cliente_id') == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="articulo_id" class="form-label text-muted small fw-semibold">Artículo</label>
                <select id="articulo_id" name="articulo_id" class="form-select" style="border-radius: 8px;">
                    <option value="">Todos</option>
                    @foreach($articulos as $id => $nombre)
                        <option value="{{ $id }}" {{ request('articulo_id') == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-premium btn-sm">
                    <i class="fas fa-filter me-1"></i>Filtrar
                </button>
                <a href="{{ route('reportes.movimientos') }}" class="btn btn-outline-premium btn-sm">
                    <i class="fas fa-times me-1"></i>Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de resultados -->
<div class="card-premium">
    <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0 pt-4 pb-2 px-4">
        <span class="fw-bold" style="color: #1a4a3a; font-size: 1.1rem;">Historial Registrado</span>
        <span class="text-muted small">
            Mostrando {{ $movimientos->firstItem() ?? 0 }} a {{ $movimientos->lastItem() ?? 0 }} de {{ $movimientos->total() }} registros
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-minimal table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Producto</th>
                        <th>Rollo</th>
                        <th class="text-center">Cant. (m²)</th>
                        <th>Usuario</th>
                        <th>Cliente</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $mov)
                    <tr>
                        <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $mov->tipo_movimiento == 'entrada' ? 'badge-success-custom' : 'badge-danger-custom' }}">
                                {{ ucfirst($mov->tipo_movimiento) }}
                            </span>
                        </td>
                        <td class="fw-bold text-dark">{{ optional($mov->rollo->articulo)->nombre ?? 'N/A' }}</td>
                        <td>{{ optional($mov->rollo)->codigo ?? 'N/A' }}</td>
                        <td class="text-center fw-semibold">{{ number_format($mov->cantidad, 2) }}</td>
                        <td>{{ optional($mov->user)->name ?? 'N/A' }}</td>
                        <td>
                            @php
                                $cliente = null;
                                if ($mov->cliente) {
                                    $cliente = $mov->cliente->nombre;
                                } elseif ($mov->pedido && $mov->pedido->cliente) {
                                    $cliente = $mov->pedido->cliente->nombre;
                                }
                            @endphp
                            {{ $cliente ?? 'N/A' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No hay movimientos con los filtros aplicados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Paginación con Bootstrap 5 -->
    @if($movimientos->hasPages())
    <div class="card-footer bg-white border-top-0 p-4 d-flex justify-content-end">
        {{ $movimientos->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- PIE DE PÁGINA CON FECHA --}}
<div class="text-center text-muted small py-4 mt-2 border-top">
    <i class="fas fa-info-circle me-1"></i> Reporte histórico de trazabilidad de inventario. <br>
    Datos actualizados el {{ now()->format('d/m/Y \a \l\a\s H:i') }}
</div>

@endsection