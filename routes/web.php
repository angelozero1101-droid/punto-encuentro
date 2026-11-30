<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminRestaurantSettingsController;
use App\Http\Controllers\AdminCouponController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminInventoryController;
use App\Http\Controllers\AdminDeliveryZoneController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UbicacionController;
use Illuminate\Support\Facades\Response;

// Público
Route::get('/', [MenuController::class, 'index'])->name('menu');
Route::get('/ubicacion', [UbicacionController::class, 'index'])->name('ubicacion');
Route::view('/privacidad', 'privacidad')->name('privacidad');
Route::get('/sitemap.xml', function () {
    $urls = [
        route('menu'),
        route('ubicacion'),
        route('privacidad'),
    ];

    $items = collect($urls)->map(fn (string $url) =>
        '<url><loc>'.e($url).'</loc></url>'
    )->implode('');

    return Response::make(
        '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$items.'</urlset>',
        200,
        ['Content-Type' => 'application/xml; charset=UTF-8']
    );
})->name('sitemap');
Route::post('/carrito/agregar/{plato}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito', [CarritoController::class, 'ver'])->name('carrito.ver');
Route::post('/carrito/actualizar', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::post('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
Route::get('/checkout', [CheckoutController::class, 'mostrar'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'procesar'])->name('pedido.guardar');
Route::post('/pedido/{pedido}/comprobante', [CheckoutController::class, 'subirComprobante'])
    ->middleware(['signed', 'throttle:5,10'])
    ->name('pedido.comprobante');
Route::get('/pedido/{pedido}/gracias', [PedidoController::class, 'gracias'])
    ->middleware('signed')
    ->name('pedido.gracias');
Route::get('/seguimiento/{pedido}/{token}', [PedidoController::class, 'seguimiento'])
    ->middleware('throttle:30,1')
    ->name('pedido.seguimiento');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'kitchen'])->prefix('admin')->group(function () {
    Route::get('/cocina', [AdminController::class, 'cocina'])->name('admin.cocina');
    Route::post('/cocina/pedidos/{pedido}/estado', [AdminController::class, 'cambiarEstadoCocina'])->name('admin.cocina.estado');
});

// Admin (protegido con login)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/pedidos', [AdminController::class, 'pedidos'])->name('admin.pedidos');
    Route::get('/pedidos/nuevos', [AdminController::class, 'pedidosNuevos'])->middleware('throttle:30,1')->name('admin.pedidos.nuevos');
    Route::get('/pedidos/{pedido}', [AdminController::class, 'detallePedido'])->name('admin.pedidos.show');
    Route::get('/pagos', [AdminController::class, 'pagos'])->name('admin.pagos');
    Route::get('/reportes', [AdminController::class, 'reportes'])->name('admin.reportes');
    Route::get('/reportes/exportar', [AdminController::class, 'exportarReportes'])->name('admin.reportes.exportar');
    Route::get('/actividad', [AdminController::class, 'actividad'])->name('admin.actividad');
    Route::get('/usuarios', [AdminUserController::class, 'index'])->name('admin.usuarios');
    Route::put('/usuarios/{user}', [AdminUserController::class, 'update'])->name('admin.usuarios.update');
    Route::get('/promociones', [AdminCouponController::class, 'index'])->name('admin.promociones');
    Route::post('/promociones', [AdminCouponController::class, 'store'])->name('admin.promociones.store');
    Route::delete('/promociones/{coupon}', [AdminCouponController::class, 'destroy'])->name('admin.promociones.destroy');
    Route::get('/inventario', [AdminInventoryController::class, 'index'])->name('admin.inventario');
    Route::post('/ingredientes', [AdminInventoryController::class, 'store'])->name('admin.ingredientes.store');
    Route::put('/ingredientes/{ingredient}', [AdminInventoryController::class, 'update'])->name('admin.ingredientes.update');
    Route::put('/platos/{plato}/receta', [AdminInventoryController::class, 'updateRecipe'])->name('admin.recetas.update');
    Route::get('/zonas-delivery', [AdminDeliveryZoneController::class, 'index'])->name('admin.delivery-zones');
    Route::post('/zonas-delivery', [AdminDeliveryZoneController::class, 'store'])->name('admin.delivery-zones.store');
    Route::put('/zonas-delivery/{zone}', [AdminDeliveryZoneController::class, 'update'])->name('admin.delivery-zones.update');
    Route::get('/pedidos/{pedido}/comprobante', [AdminController::class, 'verComprobante'])->name('admin.pagos.comprobante');
    Route::post('/pedidos/{pedido}/pago', [AdminController::class, 'verificarPago'])->name('admin.pagos.verificar');
    Route::post('/pedidos/{pedido}/estado', [AdminController::class, 'cambiarEstado'])->name('admin.estado');
    Route::get('/configuracion', [AdminRestaurantSettingsController::class, 'edit'])->name('admin.configuracion');
    Route::put('/configuracion', [AdminRestaurantSettingsController::class, 'update'])->name('admin.configuracion.update');
    Route::resource('platos', AdminController::class)->except(['show']);
});

require __DIR__.'/auth.php';