@extends('layouts.app')

@section('titulo_pagina', 'Artículos')
@section('contenido')

<link rel="stylesheet" href="{{ asset('css/articulos.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black;">Artículos</h2>
        <p class="text-muted">Gestiona los artículos del sistema</p>
    </div>
    <a href="{{ route('articulos.create') }}" class="btn btn-premium shadow-sm">
        <i class="fas fa-plus me-2"></i>Nuevo Artículo
    </a>
</div>

<div class="card-premium">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <span><i class="fas fa-box me-2" style="color: #1a4a3a;"></i>Listado de Artículos</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">Total: {{ $articulos->count() }} artículos</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-compact" id="tablaArticulos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Unidad</th>
                        <th style="width: 120px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articulos as $articulo)
                    <tr>
                        <td><strong>{{ $articulo->codigo }}</strong></td>
                        <td>{{ $articulo->nombre }}</td>
                        <td>{{ ucfirst($articulo->unidad_medida) }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <!-- Botón eye -->
                                <button type="button" class="btn btn-outline-premium btn-sm" title="Ver detalles" data-bs-toggle="modal" data-bs-target="#modalArticulo{{ $articulo->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-outline-premium btn-sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Eliminación -->
                                @can('delete', $articulo)
                                <button type="button" class="btn btn-outline-premium btn-sm text-danger" title="Eliminar" onclick="confirmDeleteArticulo({{ $articulo->id }}, '{{ $articulo->nombre }}')">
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

@foreach($articulos as $articulo)
<div class="modal fade modal-articulo" id="modalArticulo{{ $articulo->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-box me-2"></i>Detalles del Artículo
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="info-row">
                    <div class="info-label">Código</div>
                    <div class="info-value"><strong>{{ $articulo->codigo }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Nombre</div>
                    <div class="info-value">{{ $articulo->nombre }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Descripción</div>
                    <div class="info-value">{{ $articulo->descripcion ?? 'Sin descripción' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Unidad de medida</div>
                    <div class="info-value">{{ ucfirst($articulo->unidad_medida) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha creación</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($articulo->created_at)->format('d/m/Y H:i') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Última actualización</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($articulo->updated_at)->format('d/m/Y H:i') }}</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-premium" data-bs-dismiss="modal">Cerrar</button>
                <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-premium">
                    <i class="fas fa-edit me-1"></i>Editar
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- SCRIPTS -->
<!-- jQuery y DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        var table = $('#tablaArticulos').DataTable({
            "language": {
                "sSearch": "", 
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados",
                "sEmptyTable": `
                    <div class="empty-state py-4 text-center">
                        <i class="fas fa-box-open fa-3x text-muted mb-3" style="display: block; color: #cbd5e1;"></i>
                        <h5 style="color: #64748b; font-weight: 500;">No hay artículos registrados</h5>
                        <p style="color: #94a3b8; font-size: 0.85rem;">Comienza creando tu primer artículo</p>
                        <a href="{{ route('articulos.create') }}" class="btn btn-premium btn-sm mt-2">
                            <i class="fas fa-plus me-1"></i>Crear artículo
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
                { "orderable": false, "targets": [3] }
            ],
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
            "dom": 'lrt<"d-flex justify-content-between align-items-center flex-wrap p-4 border-top"ip>',
            "initComplete": function() {
                $('#tablaArticulos_filter').appendTo('.card-header .d-flex');
                $('.dataTables_filter input').attr('placeholder', 'Buscar...');
            },
            "drawCallback": function(settings) {
                var api = this.api();
                var pageInfo = api.page.info();
                
                // Oculta la paginación si hay 1 página o menos
                if (pageInfo.pages <= 1) {
                    $(api.table().container()).find('.dataTables_info, .dataTables_paginate').hide();
                } else {
                    $(api.table().container()).find('.dataTables_info, .dataTables_paginate').show();
                }
            }
        });
    });

    // eliminación
    function confirmDeleteArticulo(id, nombre) {
        Swal.fire({
            title: '¿Eliminar este artículo?',
            html: `Estás a punto de eliminar el artículo <strong>${nombre}</strong>.<br>Esta acción no se puede deshacer.`,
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
                form.action = `/articulos/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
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
@endsection