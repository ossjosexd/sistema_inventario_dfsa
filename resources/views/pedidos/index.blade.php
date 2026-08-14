@extends('layouts.app')

@section('titulo_pagina', 'Pedidos')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/pedidos.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">Pedidos</h2>
        <p class="text-muted" style="font-size: 0.9rem;">Gestiona los pedidos de los clientes</p>
    </div>
    <a href="{{ route('pedidos.create') }}" class="btn btn-premium shadow-sm">
        <i class="fas fa-plus me-2"></i>Nuevo Pedido
    </a>
</div>

<!-- Tarjeta de pedidos -->
<div class="card-premium">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <span><i class="fas fa-clipboard-list me-2" style="color: #1a4a3a;"></i>Listado de Pedidos</span>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="buscador-container" style="position: relative;"></div>
            <span class="text-muted small" style="font-size: 0.75rem;">{{ $pedidos->count() }} pedidos</span>
            <div class="d-flex gap-1">
                <a href="{{ route('pedidos.index') }}" class="btn-filtro {{ request('estado') ? '' : 'active' }}">Todos</a>
                <a href="{{ route('pedidos.index', ['estado' => 'pendiente']) }}" class="btn-filtro {{ request('estado') == 'pendiente' ? 'active' : '' }}">Pendientes</a>
                <a href="{{ route('pedidos.index', ['estado' => 'cortado']) }}" class="btn-filtro {{ request('estado') == 'cortado' ? 'active' : '' }}">Cortados</a>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-compact" id="tablaPedidos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Artículo</th>
                        <th>Pieza</th>
                        <th>Cantidad</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th style="width: 120px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidos as $pedido)
                    <tr>
                        <td data-order="{{ $pedido->id }}"><strong>#{{ $pedido->id }}</strong></td>
                        
                        <td>{{ $pedido->cliente->nombre ?? 'N/A' }}</td>
                        <td>{{ $pedido->articulo->nombre ?? 'N/A' }}</td>
                        <td>{{ $pedido->largo_solicitado }}m × {{ $pedido->ancho_solicitado * 1000 }}mm</td>
                        <td>{{ $pedido->cantidad_piezas }}</td>
                        <td>
                            <span class="badge 
                                {{ $pedido->estado == 'pendiente' ? 'badge-warning' : '' }}
                                {{ $pedido->estado == 'cortado' ? 'badge-danger' : '' }}
                            ">
                                {{ ucfirst($pedido->estado) }}
                            </span>
                        </td>
                        <td data-order="{{ \Carbon\Carbon::parse($pedido->created_at)->format('YmdHis') }}">
                            {{ \Carbon\Carbon::parse($pedido->created_at)->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-outline-premium btn-sm" title="Ver detalles" data-bs-toggle="modal" data-bs-target="#modalPedido{{ $pedido->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-outline-premium btn-sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @can('delete', $pedido)
                                <button type="button" class="btn btn-outline-premium btn-sm text-danger" title="Eliminar" onclick="confirmDeletePedido({{ $pedido->id }}, '{{ $pedido->cliente->nombre ?? 'Pedido' }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                    </tr>

                    <!-- MODAL PARA CADA PEDIDO -->
                    <div class="modal fade modal-pedido" id="modalPedido{{ $pedido->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-clipboard-list me-2"></i>Detalles del Pedido #{{ $pedido->id }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="info-row">
                                        <div class="info-label">Cliente</div>
                                        <div class="info-value"><strong>{{ $pedido->cliente->nombre ?? 'N/A' }}</strong></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Artículo</div>
                                        <div class="info-value">{{ $pedido->articulo->nombre ?? 'N/A' }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Dimensiones</div>
                                        <div class="info-value">{{ $pedido->largo_solicitado }} m × {{ $pedido->ancho_solicitado * 1000 }} mm</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Cantidad</div>
                                        <div class="info-value">{{ $pedido->cantidad_piezas }} piezas</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Estado</div>
                                        <div class="info-value">
                                            <span class="badge 
                                                {{ $pedido->estado == 'pendiente' ? 'badge-warning' : '' }}
                                                {{ $pedido->estado == 'cortado' ? 'badge-danger' : '' }}
                                            ">
                                                {{ ucfirst($pedido->estado) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Observaciones</div>
                                        <div class="info-value">{{ $pedido->observaciones ?? 'Sin observaciones' }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Fecha creación</div>
                                        <div class="info-value">{{ \Carbon\Carbon::parse($pedido->created_at)->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Última actualización</div>
                                        <div class="info-value">{{ \Carbon\Carbon::parse($pedido->updated_at)->format('d/m/Y H:i') }}</div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-premium" data-bs-dismiss="modal">Cerrar</button>
                                    <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-premium">
                                        <i class="fas fa-edit me-1"></i>Editar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 1. PRIMERO SE  CARGAN TODAS LAS LIBRERÍAS (jQuery, DataTables y SweetAlert) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- 2. LUEGO EJECUTAMOS EL CÓDIGO -->
<script>
$(document).ready(function() {
    // === INICIALIZACIÓN DE DATATABLES ===
    var table = $('#tablaPedidos').DataTable({
        "order": [[ 0, "desc" ]], // Ordenar por la primera columna (ID) de forma descendente
        "language": {
            "sSearch": "",
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": `
                <div class="empty-state">
                    <i class="fas fa-clipboard-list"></i>
                    <h5>No hay pedidos registrados</h5>
                    <p>Comienza creando tu primer pedido</p>
                    <a href="{{ route('pedidos.create') }}" class="btn btn-premium btn-sm mt-2">
                        <i class="fas fa-plus me-1"></i>Crear pedido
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
            $('#tablaPedidos_filter').appendTo('.buscador-container');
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

    //  ALERTAS DE ÉXITO O ERROR (Manejadas dentro del document.ready) 
    @if(session('error_modal') || session('error'))
        Swal.fire({
            icon: 'error',
            title: '¡Operación no permitida!',
            text: "{{ session('error_modal') ?? session('error') }}",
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

    @if(session('success_modal') || session('success'))
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: "{{ session('success_modal') ?? session('success') }}",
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
});

//  ELIMINACIÓN 
function confirmDeletePedido(id, nombre) {
    Swal.fire({
        title: '¿Eliminar este pedido?',
        html: `Estás a punto de eliminar el pedido <strong>#${id}</strong> del cliente <strong>${nombre}</strong>.<br>Esta acción no se puede deshacer.`,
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
            form.action = `/pedidos/${id}`;
            form.innerHTML = `@csrf @method('DELETE')`;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection