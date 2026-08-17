@extends('layouts.app')

@section('titulo_pagina', 'Clientes')
@section('contenido')

<link rel="stylesheet" href="{{ asset('css/clientes.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black;">Clientes</h2>
        <p class="text-muted">Gestiona los clientes del sistema</p>
    </div>
    <a href="{{ route('clientes.create') }}" class="btn btn-premium shadow-sm">
        <i class="fas fa-plus me-2"></i>Nuevo Cliente
    </a>
</div>

<!-- Tarjeta de clientes -->
<div class="card-premium">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <span><i class="fas fa-users me-2" style="color: #1a4a3a;"></i>Listado de Clientes</span>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="buscador-container" style="position: relative;"></div>
            <span class="text-muted small" style="font-size: 0.75rem;">{{ $clientes->count() }} clientes</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-compact" id="tablaClientes"> <!-- ID -->
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th style="width: 120px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $cliente)
                    <tr>
                        <td><strong>{{ $cliente->codigo }}</strong></td>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->email ?? '-' }}</td>
                        <td>{{ $cliente->telefono ?? '-' }}</td>
                        <td>
                            <span class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $cliente->direccion ?? '' }}">
                                {{ $cliente->direccion ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-outline-premium btn-sm" title="Ver detalles" data-bs-toggle="modal" data-bs-target="#modalCliente{{ $cliente->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-outline-premium btn-sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @can('delete', $cliente)
                                <button type="button" class="btn btn-outline-premium btn-sm text-danger" title="Eliminar" onclick="confirmDelete({{ $cliente->id }}, '{{ addslashes($cliente->nombre) }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                    </tr>

                    <!-- MODAL PARA CADA CLIENTE -->
                    <div class="modal fade modal-client-info" id="modalCliente{{ $cliente->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-user-circle me-2"></i>Información del Cliente
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="info-row">
                                        <div class="info-label">Código</div>
                                        <div class="info-value"><strong>{{ $cliente->codigo }}</strong></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Nombre</div>
                                        <div class="info-value">{{ $cliente->nombre }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Email</div>
                                        <div class="info-value">{{ $cliente->email ?? 'No registrado' }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Teléfono</div>
                                        <div class="info-value">{{ $cliente->telefono ?? 'No registrado' }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Dirección</div>
                                        <div class="info-value">{{ $cliente->direccion ?? 'No registrada' }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Fecha creación</div>
                                        <div class="info-value">{{ \Carbon\Carbon::parse($cliente->created_at)->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Última actualización</div>
                                        <div class="info-value">{{ \Carbon\Carbon::parse($cliente->updated_at)->format('d/m/Y H:i') }}</div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-premium" data-bs-dismiss="modal">Cerrar</button>
                                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-premium">
                                        <i class="fas fa-edit me-1"></i>Editar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-users"></i>
                                <h5>No hay clientes registrados</h5>
                                <p>Comienza creando tu primer cliente</p>
                                <a href="{{ route('clientes.create') }}" class="btn btn-premium btn-sm mt-2">
                                    <i class="fas fa-plus me-1"></i>Crear cliente
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <!-- Paginación de Laravel (se oculta cuando la DataTables está activa) -->
    <div class="card-footer bg-white border-0 d-none">
        {{ $clientes->links() }}
    </div>
</div>

<!-- 1. PRIMERO SE CARGAN TODAS LAS LIBRERÍAS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- 2. LUEGO EJECUTAMOS EL CÓDIGO -->
<script>
$(document).ready(function() {
    // === INICIALIZACIÓN DE DATATABLES ===
    var table = $('#tablaClientes').DataTable({
        "language": {
            "sSearch": "",
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": `
                <div class="empty-state py-4 text-center">
                    <i class="fas fa-users fa-3x text-muted mb-3" style="display: block; color: #cbd5e1;"></i>
                    <h5 style="color: #64748b; font-weight: 500;">No hay clientes registrados</h5>
                    <p style="color: #94a3b8; font-size: 0.85rem;">Comienza creando tu primer cliente</p>
                    <a href="{{ route('clientes.create') }}" class="btn btn-premium btn-sm mt-2">
                        <i class="fas fa-plus me-1"></i>Crear cliente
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
            { "orderable": false, "targets": [-1] }
        ],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        "dom": 'rt<"d-flex justify-content-between align-items-center flex-wrap p-4 border-top"ip>',
        "initComplete": function() {
            $('#tablaClientes_filter').appendTo('.buscador-container');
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

    // === ALERTAS DE ÉXITO O ERROR ===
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
</script>

<!-- 3. FUNCIÓN DE ELIMINACIÓN (fuera del document.ready) -->
<script>
function confirmDelete(id, nombre) {
    Swal.fire({
        title: '¿Eliminar este cliente?',
        html: `Estás a punto de eliminar el cliente <strong>${nombre}</strong>.<br>Esta acción no se puede deshacer.`,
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
            form.action = `/clientes/${id}`;
            form.innerHTML = `@csrf @method('DELETE')`;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

@endsection