<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Díaz Frontado S.A.')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/layouts_app.css') }}">
</head>
<body>
    <div class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="text-decoration-none" style="display: block; width: 100%; color: white !important;">
            <div class="sidebar-header">
                <div class="logo-text" style="text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 1px;">
                        <i class="fas fa-conveyor-belt" style="color: #ffc107;"></i>
                    </div>
                    <span class="company" style="font-size: 1.1rem;">Díaz Frontado S.A.</span>
                    <span class="slogan" style="font-size: 0.7rem; display: block;">Bandas Transportadoras</span>
                </div>
            </div>
        </a>

        <div class="nav-section">
            <a href="{{ route('inventario.index') }}" class="nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i> Inventario
            </a>
            <a href="{{ route('pedidos.index') }}" class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Pedidos
            </a>
            <a href="{{ route('articulos.index') }}" class="nav-link {{ request()->routeIs('articulos.*') ? 'active' : '' }}">
                <i class="fas fa-cube"></i> Artículos
            </a>
            <a href="{{ route('clientes.index') }}" class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Clientes
            </a>
            <a href="{{ route('optimizar.index') }}" class="nav-link {{ request()->routeIs('optimizar.*') ? 'active' : '' }}">
                <i class="fas fa-cut"></i> Optimizar Cortes
            </a>
            
            <a href="{{ route('movements.index') }}" class="nav-link {{ request()->routeIs('movements.*') ? 'active' : '' }}">
                <i class="fas fa-history"></i> Movimientos
            </a>

            <a href="{{ route('reportes.index') }}" class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                 <i class="fas fa-chart-bar"></i> Reportes
            </a>

            @if(Auth::check() && Auth::user()->role == 'admin')
            <a href="{{ route('usuarios.index') }}" class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> Gestión de Usuarios
            </a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="nav-link w-100 text-start" style="background: none; border: none;">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="top-bar">
            <div class="d-flex align-items-center">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">@yield('titulo_pagina', 'Dashboard')</h1>
            </div>
            <div class="user-info d-flex align-items-center gap-3">
                <span class="badge-premium">
                    <i class="fas fa-user me-1"></i> {{ Auth::user()->name ?? 'Usuario' }}
                </span>
            </div>
        </div>
        <div class="content-wrapper">
            @yield('contenido')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle del sidebar en móvil
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => sidebar.classList.toggle('visible'));
        }

        // Cerrar sidebar al hacer clic fuera en móvil
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = menuToggle.contains(event.target);
            if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth <= 768) {
                sidebar.classList.remove('visible');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>