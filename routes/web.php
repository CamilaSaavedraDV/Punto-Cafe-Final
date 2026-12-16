<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CocinaController;
use App\Http\Controllers\EncargadoController;
use App\Http\Controllers\RecepcionController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return redirect(match (auth()->user()->rol) {
        'ADMINISTRADOR' => route('admin.index'),
        'COCINERO'      => route('cocina.index'),
        'RECEPCIONISTA' => route('recepcion.index'),
        'ENCARGADO'     => route('encargado.index'),
        'CLIENTE'       => route('cliente.index'),
        default         => route('login'),
    });
});


// Autenticación (resources/views/auth/)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');


    Route::get('/signup', [AuthController::class, 'showSignup'])
        ->name('signup');

    Route::post('/signup', [AuthController::class, 'signup'])
        ->name('signup.post');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Módulo Cliente (resources/views/cliente/)
Route::middleware(['auth', 'role:CLIENTE'])->prefix('cliente')->name('cliente.')->group(function () {

        Route::get('/menu', [ClienteController::class, 'index'])->name('index');

        Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');

        Route::prefix('carrito')->name('carrito.')->group(function () {
            Route::post('/agregar', [CarritoController::class, 'agregar'])->name('agregar');
            Route::post('/actualizar', [CarritoController::class, 'actualizar'])->name('actualizar');
            Route::post('/checkout', [CarritoController::class, 'checkout'])->name('checkout');
        });

        Route::get('/mis-pedidos', [ClienteController::class, 'misPedidos'])->name('mispedidos');

        Route::get('/reportes', [ClienteController::class, 'showReportes'])->name('reportes');
        Route::post('/reportes', [ClienteController::class, 'storeReporte'])->name('reportes.store');

    });

// Módulo Cocinero (resources/views/cocina/)
Route::middleware(['auth', 'role:COCINERO'])->prefix('cocina')->name('cocina.')->group(function () {

        Route::get('/', [CocinaController::class, 'index'])->name('index');

    });

// Módulo Encargado (resources/views/encargado/)
Route::middleware(['auth', 'role:ENCARGADO,ADMINISTRADOR'])->prefix('encargado')->name('encargado.')->group(function () {

        Route::get('/', [EncargadoController::class, 'index'])->name('index');

        Route::get('/menu', [EncargadoController::class, 'menu'])->name('menu');

        Route::post('/menu', [EncargadoController::class, 'storeProducto'])->name('menu.store');
        Route::put('/menu/{id}', [EncargadoController::class, 'updateProducto'])->name('menu.update');
        Route::delete('/menu/{id}', [EncargadoController::class, 'destroyProducto'])->name('menu.destroy');
        Route::patch('/reportes/{id}/atender', [EncargadoController::class, 'atenderReporte'])->name('reportes.atender');

    });

// Módulo Recepción (resources/views/recepcion/)
Route::middleware(['auth', 'role:RECEPCIONISTA'])->prefix('recepcion')->name('recepcion.')->group(function () {

        Route::get('/', [RecepcionController::class, 'index'])->name('index');

        Route::get('/pedidos/create', [RecepcionController::class, 'createPedido'])->name('pedidos.create');
        Route::post('/pedidos', [RecepcionController::class, 'storePedido'])->name('pedidos.store');

        Route::post('/carrito/sumar', [RecepcionController::class, 'sumarItem'])->name('carrito.sumar');
        Route::post('/carrito/restar', [RecepcionController::class, 'restarItem'])->name('carrito.restar');
        Route::post('/carrito/eliminar', [RecepcionController::class, 'eliminarItem'])->name('carrito.eliminar');

    });


// Administrador (resources/views/admin/)
Route::middleware(['auth', 'role:ADMINISTRADOR'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('index');

        Route::get('/create', [AdminController::class, 'create'])->name('create');
        Route::post('/', [AdminController::class, 'store'])->name('store');

        Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'update'])->name('update');

        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('destroy');

    });

// Estado de Pedidos (solo personal que gestiona pedidos)
Route::middleware(['auth', 'role:COCINERO,RECEPCIONISTA'])->group(function () {

    Route::patch('/pedidos/{id}/estado', [PedidoController::class, 'updateStatus'])
        ->name('pedidos.update-status');

});