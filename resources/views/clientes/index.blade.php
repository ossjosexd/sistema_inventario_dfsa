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
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2" style="color: #1a4a3a;"></i>Listado de Clientes</span>
        <span class="text-muted small">Total: {{ $clientes->total() }} clientes</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-compact">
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
                    @forelse($clientes as $cliente)
                    <tr>
                        <td><strong>{{ $cliente->codigo }}</strong></td>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->email ?? '-' }}</td>
                        <td>{{ $cliente->telefono ?? '-' }}</td>
                        <td>
                            <span class="text-truncate" title="{{ $cliente->direccion ?? '' }}">
                                {{ $cliente->direccion ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <!-- Botón OJO - abre modal con información completa -->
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
    <div class="card-footer bg-white border-0">
        {{ $clientes->links() }}
    </div>
</div>

<script>
    $(document).ready(function() {
        // Inicializar DataTables para Clientes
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
                { "orderable": false, "targets": [-1] } // Desactiva el orden en la última columna (acciones)
            ],
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
            "dom": 'lrt<"d-flex justify-content-between align-items-center flex-wrap p-4 border-top"ip>',
            "initComplete": function() {
                // Mueve el buscador al contenedor superior
                $('#tablaClientes_filter').appendTo('.buscador-container');
                $('.dataTables_filter input').attr('placeholder', 'Buscar...');
            },
            "drawCallback": function(settings) {
                var api = this.api();
                var pageInfo = api.page.info();
                
                // Ocultar paginación si hay 1 página o menos
                if (pageInfo.pages <= 1) {
                    $(api.table().container()).find('.dataTables_info, .dataTables_paginate').hide();
                } else {
                    $(api.table().container()).find('.dataTables_info, .dataTables_paginate').show();
                }
            }
        });
    });

    // Función para confirmar eliminación con SweetAlert2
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
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // Mostrar modal de error si existe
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

    // Mostrar modal de éxito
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
@endsection