@extends('layouts.app')

@section('titulo_pagina', 'Movimientos de Inventario')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/movimientos.css') }}">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: black; font-weight: 700;">
            <i class="fas fa-history me-2" style="color: #1a4a3a;"></i>Historial de Movimientos
        </h2>
        <p class="text-muted">Registro de todas las entradas, salidas y ajustes del inventario</p>
    </div>
    <div>
        <a href="{{ route('movements.create') }}" class="btn btn-premium shadow-sm" style="margin-right: 5px;">
            <i class="fas fa-plus me-2"></i>Nueva Entrada
        </a>
        <a href="{{ route('movements.createSalida') }}" class="btn" style="background: #ffc107; color: #333; border: none; border-radius: 30px; padding: 10px 20px; font-weight: 500; margin-right: 5px;">
            <i class="fas fa-minus me-2"></i>Nueva Salida
        </a>
    </div>
</div>

<!-- Tarjeta de movimientos -->
<div class="card-premium">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-history me-2" style="color: #1a4a3a;"></i>Listado de Movimientos</span>
        <span class="text-muted small">Total: {{ $movements->total() }} movimientos</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-minimal">
                <thead>
                    <tr>
                        <th style="width: 80px;">Fecha</th>
                        <th style="width: 70px;">Tipo</th>
                        <th style="width: 150px;">Cliente</th>
                        <th>Producto / Rollo</th>
                        <th style="width: 80px; text-align: center;">Cant.M2</th>
                        <th style="width: 100px;">Usuario</th>
                        <th style="width: 60px; text-align: center;">Notas</th>
                        <th style="width: 110px; text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($movement->created_at)->format('d/m/y') }}</td>
                        <td>
                            <span class="badge {{ $movement->tipo_movimiento == 'entrada' ? 'badge-success-custom' : '' }} 
                                          {{ $movement->tipo_movimiento == 'salida' ? 'badge-danger-custom' : '' }}
                                          {{ in_array($movement->tipo_movimiento, ['ajuste_positivo', 'ajuste_negativo']) ? 'badge-warning-custom' : '' }}">
                                @switch($movement->tipo_movimiento)
                                    @case('entrada') Entrada @break
                                    @case('salida') Salida @break
                                    @case('ajuste_positivo') Ajuste + @break
                                    @case('ajuste_negativo') Ajuste - @break
                                    @default {{ $movement->tipo_movimiento }}
                                @endswitch
                            </span>
                        </td>
                        <td>
                            @php
                                $cliente = null;
                                if ($movement->cliente) {
                                    $cliente = $movement->cliente->nombre;
                                } elseif ($movement->pedido && $movement->pedido->cliente) {
                                    $cliente = $movement->pedido->cliente->nombre;
                                } elseif (!empty($movement->observaciones) && preg_match('/Cliente:\s*([^\|]+)/', $movement->observaciones, $matches)) {
                                    $cliente = trim($matches[1]);
                                }
                            @endphp
                            @if($cliente && $cliente != 'Cliente sin registrar')
                                <span style="font-weight: 400; font-size: 0.85rem;">{{ $cliente }}</span>
                            @else
                                <span class="text-muted" style="font-size: 0.8rem;">N/A</span>
                            @endif
                        </td>
                        <td>
                            <div>
                                <span style="font-weight: 500;">{{ optional($movement->rollo->articulo)->nombre ?? 'N/A' }}</span>
                                <br>
                                <small class="text-muted" style="font-size: 0.7rem;">
                                    Rollo: {{ optional($movement->rollo)->codigo ?? 'N/A' }}
                                </small>
                            </div>
                        </td>
                        <td style="text-align: center;"><strong>{{ number_format($movement->cantidad, 2) }}</strong></td>
                        <td>{{ explode(' ', optional($movement->user)->name)[0] ?? 'N/A' }}</td>
                        <td style="text-align: center;">
                            @php
                                // Limpiar el marcador interno de las observaciones para mostrarlas al usuario
                                $notaMostrar = $movement->observaciones ?? '';
                                $notaMostrar = preg_replace('/\[DIMENSIONES_ORIGINALES:\s*{[^}]+}\]/', '', $notaMostrar);
                                $notaMostrar = trim($notaMostrar);
                            @endphp
                            @if (!empty($notaMostrar))
                                <button onclick="showNotes('{{ addslashes($notaMostrar) }}')" 
                                        class="btn btn-sm btn-outline-premium" 
                                        title="Ver nota completa"
                                        style="border: none; color: #007bff; padding: 2px 8px;">
                                    <i class="fas fa-file-alt"></i>
                                </button>
                            @else
                                <span class="text-muted" style="font-size: 0.7rem;">N/A</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div class="d-flex gap-1 justify-content-end">
                                <!-- Mostrar editar solo si tiene permiso -->
@can('update', $movement)
    <a href="{{ route('movements.edit', $movement) }}" class="btn btn-outline-premium btn-sm" title="Editar">
        <i class="fas fa-edit"></i>
    </a>
@endcan

@can('delete', $movement)
    <form action="{{ route('movements.destroy', $movement) }}" method="POST" style="display: inline-block;" class="delete-form">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-premium btn-sm text-danger" title="Eliminar" onclick="return confirm('¿Eliminar este movimiento?')">
            <i class="fas fa-trash"></i>
        </button>
    </form>
@endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="fas fa-history"></i>
                                <h5>No hay movimientos registrados</h5>
                                <p>Comienza registrando una entrada, salida o ajuste</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0" style="padding: 12px 16px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="text-muted small" style="font-size: 0.85rem;">
                @if ($movements->total() > 0)
                    Mostrando 
                    <strong>{{ $movements->firstItem() }}</strong> 
                    a 
                    <strong>{{ $movements->lastItem() }}</strong> 
                    de 
                    <strong>{{ $movements->total() }}</strong> 
                    resultados
                @else
                    No hay resultados
                @endif
            </div>
            <div>
                {{ $movements->appends(request()->query())->links('pagination::bootstrap-5', ['class' => 'pagination-sm justify-content-end']) }}
            </div>
        </div>
    </div>
</div>

<!-- Modal para ver notas -->
<div class="modal fade" id="notesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header" style="background: #1a4a3a; color: white; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title"><i class="fas fa-file-alt me-2"></i>Nota del Movimiento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body" id="notesContent">
                <p style="white-space: pre-wrap;"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-premium" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showNotes(notes) {
        document.getElementById('notesContent').querySelector('p').textContent = notes;
        new bootstrap.Modal(document.getElementById('notesModal')).show();
    }
</script>

<script>
    @if(session('error_modal'))
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: "{{ session('error_modal') }}",
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Entendido'
        });
    @endif

    @if(session('success_modal'))
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: "{{ session('success_modal') }}",
            confirmButtonColor: '#28a745',
            confirmButtonText: 'Aceptar',
            timer: 3000,
            timerProgressBar: true
        });
    @endif
</script>

@endsection