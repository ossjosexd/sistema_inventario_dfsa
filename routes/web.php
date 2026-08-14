<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\OptimizacionController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RetazoController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// MÓDULOS PRINCIPALES
Route::middleware('auth')->group(function () {
    
    // INVENTARIO 
    Route::resource('inventario', InventarioController::class)
        ->parameters(['inventario' => 'rollo'])
        ->names([
            'index'   => 'inventario.index',
            'create'  => 'inventario.create',
            'store'   => 'inventario.store',
            'show'    => 'inventario.show',
            'edit'    => 'inventario.edit',
            'update'  => 'inventario.update',
            'destroy' => 'inventario.destroy',
        ]);

    // PEDIDOS 
    Route::resource('pedidos', PedidoController::class)->names([
        'index'   => 'pedidos.index',
        'create'  => 'pedidos.create',
        'store'   => 'pedidos.store',
        'show'    => 'pedidos.show',
        'edit'    => 'pedidos.edit',
        'update'  => 'pedidos.update',
        'destroy' => 'pedidos.destroy',
    ]);

    // ARTÍCULOS
    Route::resource('articulos', ArticuloController::class)->names([
        'index'   => 'articulos.index',
        'create'  => 'articulos.create',
        'store'   => 'articulos.store',
        'show'    => 'articulos.show',
        'edit'    => 'articulos.edit',
        'update'  => 'articulos.update',
        'destroy' => 'articulos.destroy',
    ]);

    // CLIENTES 
    Route::resource('clientes', ClienteController::class)->names([
        'index'   => 'clientes.index',
        'create'  => 'clientes.create',
        'store'   => 'clientes.store',
        'show'    => 'clientes.show',
        'edit'    => 'clientes.edit',
        'update'  => 'clientes.update',
        'destroy' => 'clientes.destroy',
    ]);

    // RETAZOS 
        Route::get('retazos', [RetazoController::class, 'index'])->name('retazos.index');

    // OPTIMIZACIÓN 
    Route::get('/optimizar', [OptimizacionController::class, 'index'])->name('optimizar.index');
    Route::post('/optimizar/calcular', [OptimizacionController::class, 'calcular'])->name('optimizar.calcular');
    Route::get('/optimizar/resultado', [OptimizacionController::class, 'resultado'])->name('optimizar.resultado');
    Route::post('/optimizar/aplicar', [OptimizacionController::class, 'aplicar'])->name('optimizar.aplicar');
    Route::get('/optimizar/rollos-por-pedido/{pedido}', [OptimizacionController::class, 'getRollosPorPedido'])->name('optimizar.rollosPorPedido');

    // MOVIMIENTOS DE INVENTARIO 
    Route::prefix('movements')->name('movements.')->group(function () {
        Route::get('/', [MovimientoController::class, 'index'])->name('index');
        Route::get('/create', [MovimientoController::class, 'create'])->name('create');
        Route::post('/', [MovimientoController::class, 'store'])->name('store');
        Route::get('/create-salida', [MovimientoController::class, 'createSalida'])->name('createSalida');
        Route::post('/store-salida', [MovimientoController::class, 'storeSalida'])->name('storeSalida');
        // Ruta de ajustes (opcional, si se usa)
        Route::get('/create-ajuste', [MovimientoController::class, 'createAjuste'])->name('createAjuste');
        Route::post('/store-ajuste', [MovimientoController::class, 'storeAjuste'])->name('storeAjuste');
        Route::get('/{movement}/edit', [MovimientoController::class, 'edit'])->name('edit');
        Route::put('/{movement}', [MovimientoController::class, 'update'])->name('update');
        Route::delete('/{movement}', [MovimientoController::class, 'destroy'])->name('destroy');
    });

    // CONFIGURACIÓN 
    Route::prefix('configuraciones')->name('configuraciones.')->group(function () {
        Route::get('/empresa', [ConfiguracionController::class, 'empresa'])->name('empresa');
        Route::post('/empresa', [ConfiguracionController::class, 'guardarEmpresa'])->name('guardar.empresa');
        Route::get('/parametros', [ConfiguracionController::class, 'parametros'])->name('parametros');
        Route::post('/parametros', [ConfiguracionController::class, 'guardarParametros'])->name('guardar.parametros');
    });

    // USUARIOS 
    Route::resource('usuarios', UsuarioController::class)->names([
        'index'   => 'usuarios.index',
        'create'  => 'usuarios.create',
        'store'   => 'usuarios.store',
        'edit'    => 'usuarios.edit',
        'update'  => 'usuarios.update',
        'destroy' => 'usuarios.destroy',
    ]);

    // REPORTES 
      Route::middleware('auth')->prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('index');
        
        // Movimientos
        Route::get('/movimientos', [ReporteController::class, 'movimientos'])->name('movimientos');
        Route::get('/export/movimientos/csv', [ReporteController::class, 'exportMovimientosCsv'])->name('export.movimientos.csv');
        Route::get('/export/movimientos/pdf', [ReporteController::class, 'exportMovimientosPdf'])->name('export.movimientos.pdf');
        Route::get('/export/movimientos/excel', [ReporteController::class, 'exportMovimientosExcel'])->name('export.movimientos.excel');

        // Artículos
        Route::get('/articulos', [ReporteController::class, 'articulos'])->name('articulos');
        Route::get('/export/articulos/csv', [ReporteController::class, 'exportArticulosCsv'])->name('export.articulos.csv');
        Route::get('/export/articulos/pdf', [ReporteController::class, 'exportArticulosPdf'])->name('export.articulos.pdf');
        Route::get('/export/articulos/excel', [ReporteController::class, 'exportArticulosExcel'])->name('export.articulos.excel');

        // Clientes
        Route::get('/clientes', [ReporteController::class, 'clientes'])->name('clientes');
        Route::get('/export/clientes/csv', [ReporteController::class, 'exportClientesCsv'])->name('export.clientes.csv');
        Route::get('/export/clientes/pdf', [ReporteController::class, 'exportClientesPdf'])->name('export.clientes.pdf');
        Route::get('/export/clientes/excel', [ReporteController::class, 'exportClientesExcel'])->name('export.clientes.excel');

        // Pedidos
        Route::get('/pedidos', [ReporteController::class, 'pedidos'])->name('pedidos');
        Route::get('/export/pedidos/csv', [ReporteController::class, 'exportPedidosCsv'])->name('export.pedidos.csv');
        Route::get('/export/pedidos/pdf', [ReporteController::class, 'exportPedidosPdf'])->name('export.pedidos.pdf');
        Route::get('/export/pedidos/excel', [ReporteController::class, 'exportPedidosExcel'])->name('export.pedidos.excel');

        // Optimización
        Route::get('/optimizacion', [ReporteController::class, 'optimizacion'])->name('optimizacion');
        Route::get('/export/optimizacion/csv', [ReporteController::class, 'exportOptimizacionCsv'])->name('export.optimizacion.csv');
        Route::get('/export/optimizacion/pdf', [ReporteController::class, 'exportOptimizacionPdf'])->name('export.optimizacion.pdf');
        Route::get('/export/optimizacion/excel', [ReporteController::class, 'exportOptimizacionExcel'])->name('export.optimizacion.excel');

        // Inventario
        Route::get('/inventario', [ReporteController::class, 'inventario'])->name('inventario');
        Route::get('/export/inventario/csv', [ReporteController::class, 'exportInventarioCsv'])->name('export.inventario.csv');
        Route::get('/export/inventario/pdf', [ReporteController::class, 'exportInventarioPdf'])->name('export.inventario.pdf');
        Route::get('/export/inventario/excel', [ReporteController::class, 'exportInventarioExcel'])->name('export.inventario.excel');
    });
});

require __DIR__.'/auth.php';