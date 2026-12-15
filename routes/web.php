<?php

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;


// -- ACÁ SE DEFINEN LAS RUTAS 
// --- Array con FQN: \App\Http\Controllers\InicioController y el nombre del Método, (ej. index)

Route::get('/', [\App\Http\Controllers\InicioController::class, 'index'])
    ->name('home');

Route::get('/productos', [\App\Http\Controllers\ProductoController::class, 'index'])
    ->name('productos');

Route::get('/productos/{producto}', [\App\Http\Controllers\ProductoController::class, 'show'])
    ->whereNumber('producto')
    ->name('productos.show');

//Autenticación usuario
Route::get('/ingresar', [\App\Http\Controllers\AuthController::class, 'loginForm'])
    ->name('auth.login.form');

Route::post('/ingresar', [\App\Http\Controllers\AuthController::class, 'loginProcess'])
    ->name('auth.login.process');

Route::post('/cerrar-sesion', [\App\Http\Controllers\AuthController::class, 'logout'])
    ->name('auth.logout');

//Registrarse
Route::get('/registro', [\App\Http\Controllers\AuthController::class, 'registerForm'])
    ->name('auth.register.form');

Route::post('/registro', [\App\Http\Controllers\AuthController::class, 'registerProcess'])
    ->name('auth.register.process');

//blog
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])
    ->name('blog');


Route::get('/admin/entradas', [\App\Http\Controllers\EntradaController::class, 'index'])
->name('entradas.index')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);


Route::get('/contacto', [\App\Http\Controllers\ContactoController::class, 'index'])
    ->name('contacto');

Route::post('/contacto', [\App\Http\Controllers\ContactoController::class, 'store'])
    ->name('contacto.store');


Route::get('/blog/{id}', [\App\Http\Controllers\BlogController::class, 'show'])
    -> whereNumber('id')
    ->name('blog.show');

//Crear una entrada
Route::get('/admin/entradas/crear', [\App\Http\Controllers\EntradaController::class, 'create'])
    ->name('admin.entradas.create')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);
Route::post('/admin/entradas/crear', [\App\Http\Controllers\EntradaController::class, 'store'])
    ->name('admin.entradas.store')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);

//Editar
Route::get('/admin/entradas/{id}/editar', [\App\Http\Controllers\EntradaController::class, 'edit'])
    ->whereNumber('id')
    ->name('admin.entradas.editar')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);

Route::post('/admin/entradas/{id}/editar', [\App\Http\Controllers\EntradaController::class, 'update'])
    ->whereNumber('id')
    ->name('admin.entradas.modificar')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);

//eliminar
Route::get('/admin/entradas/{id}/eliminar', [\App\Http\Controllers\EntradaController::class, 'delete'])
    ->whereNumber('id')
    ->name('admin.entradas.delete')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);

Route::post('/admin/entradas/{id}/eliminar', [\App\Http\Controllers\EntradaController::class, 'destroy'])
    ->whereNumber('id')
    ->name('admin.entradas.destroy')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);

//administración de usuarios
Route::get('/admin/usuarios', [\App\Http\Controllers\UsuarioController::class, 'index'])
    ->name('admin.usuarios.index')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);    

Route::get('/admin/usuarios/{usuario}', [\App\Http\Controllers\UsuarioController::class, 'show'])
    ->whereNumber('usuario')
    ->name('admin.usuarios.show')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);    

//Dashboard del admin
Route::get('/admin/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('auth')
    ->middleware(\App\Http\Middleware\RequerirAdministrador::class);    

//Carrito
Route::post('/carrito/agregar/{producto}', [\App\Http\Controllers\CarritoController::class, 'add'])
    ->whereNumber('producto')
    ->name('carrito.add')
    ->middleware('auth');

Route::get('/carrito', [\App\Http\Controllers\CarritoController::class, 'index'])
    ->name('carrito.index')
    ->middleware('auth');    

Route::post('/carrito/quitar/{producto}', [\App\Http\Controllers\CarritoController::class, 'remove'])
    ->whereNumber('producto')
    ->name('carrito.remove')
    ->middleware('auth');    

//Pedidos
Route::post('/pedidos', [\App\Http\Controllers\PedidoController::class, 'store'])
    ->name('pedidos.store')
    ->middleware('auth');    

//Detalle pedidos
Route::get('/mis-pedidos', [\App\Http\Controllers\PedidoController::class, 'index'])
    ->name('pedidos.index')
    ->middleware('auth');    

//perfil de usuario
Route::get('/perfil', [\App\Http\Controllers\PerfilController::class, 'show'])
    ->name('perfil.show')
    ->middleware('auth');    

//editar perfil 
Route::get('/perfil/editar', [\App\Http\Controllers\PerfilController::class, 'edit'])
    ->name('perfil.edit')
    ->middleware('auth');

Route::post('/perfil/editar', [\App\Http\Controllers\PerfilController::class, 'update'])
    ->name('perfil.update')
    ->middleware('auth');

//Mercado Pago
Route::get('/pedidos/{pedido}/pagar', [\App\Http\Controllers\MercadoPagoController::class, 'checkout'])
    ->whereNumber('pedido')
    ->name('mp.checkout')
    ->middleware('auth');   

//Ruta pago exitoso    
Route::get('/pedidos/{pedido}/pago/exito', [\App\Http\Controllers\MercadoPagoController::class, 'success'])
    ->whereNumber('pedido')
    ->name('mp.checkout.success')
    ->middleware('auth');

//webhook de Mercado Pago
Route::post('/mercadopago/confirmacion-pago', [\App\Http\Controllers\MercadoPagoController::class, 'paymentConfirmation'])
    ->withoutMiddleware(PreventRequestForgery::class)
    ->name('mp.checkout.paymentConfirmation');