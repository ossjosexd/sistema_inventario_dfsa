@extends('layouts.app')

@section('titulo_pagina', 'Reporte de Clientes')
@section('contenido')

<style>
        .card-premium {
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        background: white;
        overflow: hidden;
    }
    .input-group-premium .form-control,
    .input-group-premium .input-group-text {
        border-color: #e2e8f0;
        padding-top: 0.6rem;
        padding-bottom: 0.6rem;
    }
    .input-group-premium .form-control:focus {
        border-color: #1a4a3a;
        box-shadow: none;
    }
    .input-group-premium {
        border-radius: 30px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: border-color 0.2s;
    }
    .input-group-premium:focus-within {
        border-color: #1a4a3a;
    }
    .input-group-premium .input-group-text, 
    .input-group-premium .form-control {
        border: none;
        background: transparent;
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
    .badge-premium-count {
        background-color: #eff6ff;
        color: #1e40af;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
    }


</style>

<!-- Encabezado -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
        <h2 class="mb-1" style="color: #111827; font-weight: 700; letter-spacing: -0.5px;">
            <i class="fas fa-users me-2" style="color: #1a4a3a;"></i>Reporte de Clientes
        </h2>
        <p class="text-muted mb-3 mb-md-0" style="font-size: 0.9rem;">Listado completo e historial de clientes del sistema</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.export.clientes.excel', request()->all()) }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel me-1"></i> Excel
        </a>
        <a href="{{ route('reportes.export.clientes.pdf', request()->all()) }}" class="btn btn-danger btn-sm">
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
        <form method="GET" action="{{ route('reportes.clientes') }}" class="m-0">
            <div class="row align-items-center">
                <div class="col-md-9 mb-3 mb-md-0">
                    <div class="input-group input-group-premium">
                        <span class="input-group-text bg-white border-end-0 text-muted ps-4">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="search" name="search" class="form-control border-start-0 shadow-none ps-2" placeholder="Buscar por nombre, código o email..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-premium btn-sm w-100 py-2">
                        Buscar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Listado -->
<div class="card-premium">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
        <span class="fw-bold" style="color: #1a4a3a; font-size: 1.1rem;">
            Directorio de Clientes 
            <span class="badge rounded-pill bg-light text-secondary ms-2 border">{{ $clientes->total() }}</span>
        </span>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-minimal table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Código</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th class="text-center">Pedidos</th>
                        <th class="pe-4">Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark">{{ $cliente->codigo }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $cliente->nombre }}</div>
                        </td>
                        <td>
                            <span class="text-muted">{{ $cliente->email ?? 'Sin correo' }}</span>
                        </td>
                        <td>
                            <span class="text-muted">{{ $cliente->telefono ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="text-muted text-truncate d-inline-block" style="max-width: 150px;" title="{{ $cliente->direccion }}">
                                {{ $cliente->direccion ?? '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($cliente->pedidos_count > 0)
                                <span class="badge-premium-count">{{ $cliente->pedidos_count }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="pe-4 text-muted small">
                            {{ $cliente->created_at->format('d M, Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                            <p class="mb-0">No se encontraron clientes registrados en el sistema.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($clientes->hasPages())
    <div class="card-footer bg-white border-top-0 p-4">
        {{ $clientes->appends(request()->query())->links() }}
    </div>
    @endif
</div>


@endsection