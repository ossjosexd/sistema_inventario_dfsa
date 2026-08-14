@extends('layouts.app')

@section('titulo_pagina', 'Detalle del Usuario')
@section('contenido')

    <div class="card-premium">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Usuario: {{ $user->name }}</h5>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-premium">Volver</a>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr><th>ID:</th><td>{{ $user->id }}</td></tr>
                <tr><th>Nombre:</th><td>{{ $user->name }}</td></tr>
                <tr><th>Email:</th><td>{{ $user->email }}</td></tr>
                <tr><th>Rol:</th>
                    <td>
                        @if($user->rol == 'admin')
                            <span class="badge bg-danger text-white">Administrador</span>
                        @else
                            <span class="badge bg-info text-white">Operador</span>
                        @endif
                    </td>
                </tr>
                <tr><th>Fecha de registro:</th><td>{{ $user->created_at->format('d/m/Y H:i') }}</td></tr>
                <tr><th>Última actualización:</th><td>{{ $user->updated_at->format('d/m/Y H:i') }}</td></tr>
            </table>
        </div>
    </div>

@endsection