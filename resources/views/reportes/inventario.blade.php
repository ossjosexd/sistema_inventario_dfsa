@extends('layouts.app')

@section('titulo_pagina', 'Reporte de Inventario')
@section('contenido')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
        <h2 class="mb-1" style="color: #111827; font-weight: 700;">
            <i class="fas fa-warehouse me-2" style="color: #1a4a3a;"></i>Reporte de Inventario
        </h2>
        <p class="text-muted mb-3 mb-md-0">Listado completo de rollos disponibles en almacén</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.export.inventario.excel', request()->all()) }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel me-1"></i> Excel
        </a>
        <a href="{{ route('reportes.export.inventario.pdf', request()->all()) }}" class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf me-1"></i> PDF
        </a>
        <a href="{{ route('reportes.index') }}" class="btn btn-outline-premium btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card-premium mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('reportes.inventario') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Tipo</label>
                <select name="tipo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="original" {{ request('tipo') == 'original' ? 'selected' : '' }}>Originales</option>
                    <option value="retazo" {{ request('tipo') == 'retazo' ? 'selected' : '' }}>Retazos</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-center pt-3">
                <div class="form-check">
                    <input type="checkbox" name="mostrar_agotados" value="1" class="form-check-input" id="mostrar_agotados" {{ request('mostrar_agotados') ? 'checked' : '' }}>
                    <label class="form-check-label small" for="mostrar_agotados">Mostrar agotados</label>
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-premium btn-sm w-100 py-2">Filtrar</button>
                <a href="{{ route('reportes.inventario') }}" class="btn btn-outline-premium btn-sm w-100 py-2">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Listado -->
<div class="card-premium">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
        <span class="fw-bold" style="color: #1a4a3a; font-size: 1.1rem;">
            Listado de Rollos
            <span class="badge rounded-pill bg-light text-secondary ms-2 border">{{ $rollos->total() }}</span>
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-minimal table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Código</th>
                        <th>Tipo</th>
                        <th>Artículo</th>
                        <th>Dimensiones</th>
                        <th class="text-center">Stock (m²)</th>
                        <th>Estado</th>
                        <th class="pe-4">Fecha Ingreso</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rollos as $rollo)
                    @php
                        $estadoClase = 'disponible';
                        $estadoTexto = 'Disponible';
                        if($rollo->stock_disponible_metros <= 0) {
                            $estadoClase = 'agotado';
                            $estadoTexto = 'Agotado';
                        } elseif($rollo->stock_disponible_metros < 5) {
                            $estadoClase = 'bajo-stock';
                            $estadoTexto = 'Bajo stock';
                        }
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark">{{ $rollo->codigo }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $rollo->tipo_almacen == 'retazo' ? 'bg-warning text-dark' : 'bg-success' }}">
                                {{ ucfirst($rollo->tipo_almacen) }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $rollo->articulo->nombre ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <span class="text-muted">{{ number_format($rollo->largo_metros, 2) }}m × {{ number_format($rollo->ancho_mm, 0) }}mm</span>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold {{ $rollo->stock_disponible_metros <= 0 ? 'text-danger' : '' }}">
                                {{ number_format($rollo->stock_disponible_metros, 2) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-estado {{ $estadoClase }}">{{ $estadoTexto }}</span>
                        </td>
                        <td class="pe-4 text-muted small">
                            {{ \Carbon\Carbon::parse($rollo->fecha_ingreso)->format('d/m/Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                            <p class="mb-0">No se encontraron rollos registrados.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($rollos->hasPages())
    <div class="card-footer bg-white border-top-0 p-4">
        {{ $rollos->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
<style>
        .card-premium {
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        background: white;
        overflow: hidden;
    }
    .btn {
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 500;
        font-size: 0.85rem;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
    }
    .btn-premium {
        background: #1a4a3a;
        color: white;
        border: 1.5px solid #1a4a3a;
    }
    .btn-premium:hover {
        background: #0f2d23;
        border-color: #0f2d23;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(26, 74, 58, 0.2);
    }
    .btn-outline-premium {
        background: transparent;
        border: 1.5px solid #1a4a3a;
        color: #1a4a3a;
    }
    .btn-outline-premium:hover {
        background: #1a4a3a;
        color: white;
    }
    .table-minimal { 
        margin-bottom: 0; 
        font-size: 0.9rem;
    }
    .table-minimal thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px;
        border-bottom: 1px solid #e2e8f0;
        border-top: 1px solid #e2e8f0;
    }
    .table-minimal tbody td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }
    .table-hover tbody tr:hover td {
        background-color: #f8fafc;
    }
    .badge-estado {
        padding: 4px 10px;
        border-radius: 30px;
        font-weight: 500;
        font-size: 0.7rem;
        display: inline-block;
    }
    .badge-estado.disponible { background: #dcfce7; color: #15803d; }
    .badge-estado.bajo-stock { background: #fef3c7; color: #b45309; }
    .badge-estado.agotado { background: #fee2e2; color: #b91c1c; }

    .pagination {
        display: flex;
        padding-left: 0;
        list-style: none;
        border-radius: 0.375rem;
        gap: 4px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .pagination .page-item .page-link {
        position: relative;
        display: block;
        padding: 0.5rem 0.75rem;
        line-height: 1.25;
        color: #1a4a3a;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 30px !important;
        transition: all 0.2s;
        text-decoration: none;
        font-size: 0.9rem;
    }
    .pagination .page-item .page-link:hover {
        z-index: 2;
        color: #fff;
        background-color: #1a4a3a;
        border-color: #1a4a3a;
    }
    .pagination .page-item.active .page-link {
        z-index: 3;
        color: #fff;
        background-color: #1a4a3a;
        border-color: #1a4a3a;
        border-radius: 30px !important;
    }
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        cursor: auto;
        background-color: #fff;
        border-color: #dee2e6;
    }
    .pagination .page-item:first-child .page-link {
        border-top-left-radius: 30px !important;
        border-bottom-left-radius: 30px !important;
    }
    .pagination .page-item:last-child .page-link {
        border-top-right-radius: 30px !important;
        border-bottom-right-radius: 30px !important;
    }

</style>

@endsection