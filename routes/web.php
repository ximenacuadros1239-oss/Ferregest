<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ReporteVentaController;
use App\Http\Controllers\VendedorController;
use App\Models\Producto;
use App\Models\Categoria;
use App\Http\Controllers\ArbolAVLController;

Route::get('/', function () {
    $categorias = Categoria::take(4)->get();

    $productos = Producto::with('categoria')
        ->where('estado', 'activo')
        ->latest()
        ->take(4)
        ->get();

    return view('welcome', compact('categorias', 'productos'));
})->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // SOLO ADMINISTRADOR

    Route::resource('categorias', CategoriaController::class)
        ->middleware('role:1');

    Route::resource('proveedores', ProveedorController::class)
        ->middleware('role:1');

    Route::resource('vendedores', VendedorController::class)
        ->middleware('role:1');

    Route::get('/reportes/ventas', [ReporteVentaController::class, 'index'])
        ->middleware('role:1')
        ->name('reportes.ventas');

    Route::get('/reportes/ventas/{id}', [ReporteVentaController::class, 'show'])
        ->middleware('role:1')
        ->name('reportes.ventas.show');
    
    Route::patch('/reportes/ventas/pedido/{id}/estado', [ReporteVentaController::class, 'actualizarEstado'])
    ->middleware('role:1')
    ->name('reportes.ventas.estado');

    // PRODUCTOS

    Route::resource('productos', ProductoController::class);

    // SOLO CLIENTE

    Route::get('/carrito', [CarritoController::class, 'index'])
        ->middleware('role:3')
        ->name('carrito.index');

    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])
        ->middleware('role:3')
        ->name('carrito.agregar');

    Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])
        ->middleware('role:3')
        ->name('carrito.eliminar');

    Route::post('/carrito/confirmar', [CarritoController::class, 'confirmar'])
        ->middleware('role:3')
        ->name('carrito.confirmar');

    Route::get('/pagos/{id}', [PagoController::class, 'checkout'])
        ->middleware('role:3')
        ->name('pagos.checkout');

    Route::post('/pagos/{id}/crear-intento', [PagoController::class, 'crearIntento'])
        ->middleware('role:3')
        ->name('pagos.crearIntento');
    
    Route::post('/pagos/{id}/confirmar-stripe', [PagoController::class, 'confirmarStripe'])
        ->middleware('role:3')
        ->name('pagos.confirmarStripe');

    Route::get('/mis-pedidos', [PedidoController::class, 'index'])
        ->middleware('role:3')
        ->name('pedidos.index');
    
    Route::get('/mis-pedidos/{id}', [PedidoController::class, 'show'])
    ->middleware('role:3')
    ->name('pedidos.show');
    
    Route::get('/mis-pedidos/{id}/comprobante-pdf', [PedidoController::class, 'comprobantePdf'])
    ->middleware('role:3')
    ->name('pedidos.comprobante.pdf');

    Route::put('/mis-pedidos/{id}/cancelar', [PedidoController::class, 'cancelar'])
    ->middleware('role:3')
    ->name('pedidos.cancelar');
    
    Route::post('/carrito/{id}/sumar', [CarritoController::class, 'sumar'])
    ->middleware('role:3')
    ->name('carrito.sumar');
    
    Route::post('/carrito/{id}/restar', [CarritoController::class, 'restar'])
    ->middleware('role:3')
    ->name('carrito.restar');

    Route::get('/admin/pedidos', [PedidoController::class, 'adminIndex'])
    ->middleware('role:1')
    ->name('admin.pedidos');

    Route::patch('/admin/pedidos/{id}/estado', [PedidoController::class, 'actualizarEstado'])
    ->middleware('role:1')
    ->name('admin.pedidos.estado');

    Route::get('/vendedor/ventas/create', [VendedorController::class, 'createVenta'])
    ->middleware('role:2')
    ->name('vendedor.ventas.create');
    
    Route::post('/vendedor/ventas', [VendedorController::class, 'storeVenta'])
    ->middleware('role:2')
    ->name('vendedor.ventas.store');

    Route::get('/admin/arbol-avl', [ArbolAVLController::class, 'index'])
    ->middleware('role:1')
    ->name('admin.arbol.avl');

    Route::get('/admin/productos-mas-vendidos', [DashboardController::class, 'productosMasVendidos'])
    ->middleware(['auth', 'role:1'])
    ->name('admin.heapsort');

    Route::get('/admin/stock-critico', [DashboardController::class, 'stockCritico'])
    ->middleware(['auth', 'role:1'])
    ->name('admin.stock.critico');

});

require __DIR__.'/auth.php';