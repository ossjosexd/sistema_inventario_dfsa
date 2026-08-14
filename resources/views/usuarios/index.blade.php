@extends('layouts.app')

@section('titulo_pagina', 'Gestión de Usuarios')
@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Usuarios del Sistema</h2>
        <p class="text-muted">Administra los usuarios y sus roles</p>
    </div>
    <a href="{{ route('usuarios.create') }}" class="btn btn-premium">
        <i class="fas fa-plus me-2"></i>Nuevo Usuario
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-responsive-custom">
    <table class="table table-premium">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->name }} {{ $usuario->id == auth()->id() ? '(Tú)' : '' }}</td>
                <td>{{ $usuario->email }}</td>
                <td>
                    @if($usuario->role == 'admin')
                        <span class="badge bg-success text-white">Administrador</span>
                    @else
                        <span class="badge bg-secondary text-white">Usuario</span>
                    @endif
                </td>
                <td>{{ $usuario->created_at ? $usuario->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                <td>
                    <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-sm btn-outline-premium" title="Editar">
                        <i class="fas fa-edit"></i>
                    </a>
                    @if($usuario->id != auth()->id())
                    <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar" onclick="return confirm('¿Eliminar este usuario?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">No hay usuarios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection