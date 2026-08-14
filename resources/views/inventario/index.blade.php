@extends('layouts.app')

@section('titulo_pagina', 'Inventario')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/inventario.css') }}">


<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">Inventario</h2>
        <p class="text-muted" style="font-size: 0.9rem;">Gestiona los rollos disponibles en almacén</p>
    </div>
    <a href="{{ route('inventario.create') }}" class="btn btn-premium shadow-sm">
        <i class="fas fa-plus me-2"></i>Nuevo Rollo
    </a>
</div>


@php
    $rollosMostrar = $rollos;
    if(request('mostrar_agotados') == 1) {
        $rollosMostrar = $rollos->where('stock_disponible_metros', '<=', 0);
    }
@endphp

<div class="card-premium">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <span><i class="fas fa-boxes me-2" style="color: #1a4a3a;"></i>Listado de Rollos</span>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="buscador-container" style="position: relative;"></div>
            <span class="text-muted small" style="font-size: 0.75rem;">{{ $rollosMostrar->count() }} rollos</span>
            <div class="d-flex gap-1">
                <a href="{{ route('inventario.index') }}" class="btn-filtro {{ !request('tipo') && !request('mostrar_agotados') ? 'active' : '' }}">Disponible</a>
                <a href="{{ route('inventario.index', ['tipo' => 'original']) }}" class="btn-filtro {{ request('tipo') == 'original' ? 'active' : '' }}">Originales</a>
                <a href="{{ route('inventario.index', ['tipo' => 'retazo']) }}" class="btn-filtro {{ request('tipo') == 'retazo' ? 'active' : '' }}">Retazos</a>
                <a href="{{ route('inventario.index', ['mostrar_agotados' => 1]) }}" class="btn-filtro {{ request('mostrar_agotados') ? 'active' : '' }}">Agotados</a>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-minimal" id="tablaInventario">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Tipo</th>
                        <th>Artículo</th>
                        <th>Dimensiones</th>
                        <th>Stock (m²)</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rollosMostrar as $rollo)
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
                        <td><strong style="font-weight: 600; color: #0f172a;">{{ $rollo->codigo }}</strong></td>
                        <td>
                            <span class="badge {{ $rollo->tipo_almacen == 'retazo' ? 'bg-warning text-dark' : 'bg-success text-white' }}" style="font-size: 0.65rem; padding: 3px 10px; border-radius: 30px;">
                                {{ ucfirst($rollo->tipo_almacen) }}
                            </span>
                        </td>
                        <td>{{ $rollo->articulo->nombre ?? 'N/A' }}<br><small class="text-muted" style="font-size: 0.65rem;">{{ $rollo->articulo->codigo ?? '' }}</small></td>
                        <td>
                            <div class="dimensiones">
                                {{ number_format($rollo->largo_metros, 2) }}m × {{ number_format($rollo->ancho_mm, 0) }}mm
                                <small>Área: {{ number_format($rollo->area_total ?? ($rollo->largo_metros * ($rollo->ancho_mm/1000)), 2) }} m²</small>
                            </div>
                        </td>
                        <td>
                            <span class="stock-valor {{ $rollo->stock_disponible_metros <= 0 ? 'agotado' : '' }}">
                                {{ number_format($rollo->stock_disponible_metros, 2) }}
                            </span>
                        </td>
                        <td><span class="badge-estado {{ $estadoClase }}">{{ $estadoTexto }}</span></td>
                        <td style="font-size: 0.75rem; color: #64748b;">{{ \Carbon\Carbon::parse($rollo->fecha_ingreso)->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                @if($rollo->stock_disponible_metros > 0)
                                <a href="{{ route('inventario.edit', $rollo) }}" class="btn btn-outline-premium btn-sm" title="Editar" style="padding: 4px 8px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @can('delete', $rollo)
                                <button type="button" class="btn btn-outline-premium btn-sm text-danger" title="Eliminar" onclick="confirmDelete({{ $rollo->id }}, '{{ $rollo->codigo }}')" style="padding: 4px 8px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#tablaInventario').DataTable({
        "language": {
            "sSearch": "",
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": `
                <div class="empty-state py-4">
                    <i class="fas fa-boxes fa-3x text-muted mb-3" style="display: block; color: #cbd5e1;"></i>
                    <h5 style="color: #64748b; font-weight: 500;">No hay rollos registrados</h5>
                    <p style="color: #94a3b8; font-size: 0.85rem;">Comienza creando tu primer rollo</p>
                    <a href="{{ route('inventario.create') }}" class="btn btn-premium btn-sm mt-2">
                        <i class="fas fa-plus me-1"></i>Crear rollo
                    </a>
                </div>
            `,
            "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando 0 a 0 de 0 registros",
            "sInfoFiltered": "(filtrado de _MAX_ registros totales)",
            "sInfoPostFix": "",
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Sig <i class='fas fa-chevron-right ms-1 text-xs'></i>",
                "sPrevious": "<i class='fas fa-chevron-left me-1 text-xs'></i> Ant"
            }
        },
        "columnDefs": [
            { "orderable": false, "targets": [7] }
        ],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        "dom": 'rt<"d-flex justify-content-between align-items-center flex-wrap p-4 border-top"ip>',
        "initComplete": function() {
            $('#tablaInventario_filter').appendTo('.buscador-container');
            $('.dataTables_filter input').attr('placeholder', 'Buscar...');
        },
        "drawCallback": function(settings) {
            var api = this.api();
            var pageInfo = api.page.info();
            
            if (pageInfo.pages <= 1) {
                $(api.table().container()).find('.dataTables_info, .dataTables_paginate').hide();
            } else {
                $(api.table().container()).find('.dataTables_info, .dataTables_paginate').show();
            }
        }
    });
});

function confirmDelete(id, codigo) {
    Swal.fire({
        title: '¿Eliminar este rollo?',
        html: `Estás a punto de eliminar el retazo <strong>${codigo}</strong>.<br>Esta acción no se puede deshacer.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: false,
        width: '500px',
        padding: '2em',
        customClass: {
            popup: 'custom-swal-popup',
            title: 'custom-swal-title',
            htmlContainer: 'custom-swal-html',
            confirmButton: 'custom-swal-confirm-btn',
            cancelButton: 'custom-swal-cancel-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/inventario/${id}`;
            form.innerHTML = `@csrf @method('DELETE')`;
            document.body.appendChild(form);
            form.submit();
        }
    });
}

@if(session('error_modal'))
    Swal.fire({
        icon: 'error',
        title: '¡Operación no permitida!',
        text: "{{ session('error_modal') }}",
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Entendido',
        width: '500px',
        padding: '2em',
        customClass: {
            popup: 'custom-swal-popup',
            title: 'custom-swal-title',
            htmlContainer: 'custom-swal-html',
            confirmButton: 'custom-swal-confirm-btn'
        }
    });
@endif

@if(session('success_modal'))
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: "{{ session('success_modal') }}",
        confirmButtonColor: '#28a745',
        confirmButtonText: 'Aceptar',
        width: '500px',
        padding: '2em',
        timer: 3000,
        timerProgressBar: true,
        customClass: {
            popup: 'custom-swal-popup',
            title: 'custom-swal-title',
            confirmButton: 'custom-swal-confirm-btn-success'
        }
    });
@endif
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection