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
    <link rel="stylesheet" href="{{ asset('css/layouts_simple.css') }}">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-area">
                <div class="logo-icon">
                    <i class="fas fa-conveyor-belt"></i>
                </div>
                <div class="logo-text">
                    <span class="company">Díaz Frontado S.A.</span>
                    <span class="slogan">Bandas Transportadoras<br>y Transmisión de Fuerza</span>
                </div>
            </div>
        </div>

        <div class="nav-section">
            <a href="{{ route('inventario.index') }}" class="nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i>
                <span>Inventario</span>
            </a>
            <a href="{{ route('pedidos.index') }}" class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i>
                <span>Pedidos</span>
            </a>
            <a href="{{ route('articulos.index') }}" class="nav-link {{ request()->routeIs('articulos.*') ? 'active' : '' }}">
                <i class="fas fa-cube"></i>
                <span>Artículos</span>
            </a>
            <a href="{{ route('clientes.index') }}" class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Clientes</span>
            </a>
            <a href="{{ route('optimizar.index') }}" class="nav-link {{ request()->routeIs('optimizar.*') ? 'active' : '' }}">
                <i class="fas fa-cut"></i>
                <span>Optimizar Cortes</span>
            </a>
            <a href="{{ route('configuraciones.empresa') }}" class="nav-link {{ request()->routeIs('configuraciones.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Configuración</span>
            </a>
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
            <div class="user-info">
                <span class="badge-premium">
                    <i class="fas fa-user me-1"></i> Modo Pruebas
                </span>
            </div>
        </div>

        <!-- Contenido dinámico -->
        <div class="content-wrapper">
            @yield('contenido')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        
        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('visible');
            });
        }
    </script>
</body>
</html>