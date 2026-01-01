<?php

use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolController;

// Página principal falta implementar
Route::get('/', [UserController::class, 'index'])->name('home');

//Vistas del menu
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/roles', [RolController::class, 'index'])->name('roles.index');
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
Route::get('/almacenes', [AlmacenController::class, 'index'])->name('almacenes.index');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');

//API Productos
Route::prefix('productos')->name('productos.')->group(function(){
    Route::get('/listar/{idAlmacen}', [ProductoController::class, 'listarProductos'])->name('listar');
    Route::get('/ver/{idProducto}', [ProductoController::class, 'verProducto'])->name('ver');
    Route::post('/agregar/{idAlmacen}', [ProductoController::class, 'agregarProducto'])->name('agregar');
    Route::put('/editar/{idProducto}', [ProductoController::class, 'editarProducto'])->name('editar');
    Route::delete('/eliminar/{idProducto}', [ProductoController::class, 'eliminarProducto'])->name('eliminar');
});

// API Usuarios
Route::prefix('users')->name('users.')->group(function(){
    Route::get('/listar', [UserController::class, 'listarUsuarios'])->name('listar');
    Route::get('/ver/{id}', [UserController::class, 'verUsuario'])->name('ver');
    Route::post('/agregar', [UserController::class, 'agregarUsuario'])->name('agregar');
    Route::put('/editar/{id}', [UserController::class, 'editarUsuario'])->name('editar');
    Route::delete('/eliminar/{id}', [UserController::class, 'eliminarUsuario'])->name('eliminar');
});

// API Roles
Route::prefix('roles')->name('roles.')->group(function(){
    Route::get('/listar', [RolController::class, 'listarRoles'])->name('listar');
    Route::get('/ver/{id}', [RolController::class, 'verRol'])->name('ver');
    Route::post('/agregar', [RolController::class, 'agregarRol'])->name('agregar');
    Route::put('/editar/{id}', [RolController::class, 'editarRol'])->name('editar');
    Route::delete('/eliminar/{id}', [RolController::class, 'eliminarRol'])->name('eliminar');
});

//API Clientes
Route::prefix('clientes')->name('clientes.')->group(function(){
    Route::get('/listar', [ClienteController::class, 'listarClientes'])->name('listar');
    Route::get('/ver/{id}', [ClienteController::class, 'verCliente'])->name('ver');
    Route::post('/agregar', [ClienteController::class, 'agregarCliente'])->name('agregar');
    Route::put('/editar/{id}', [ClienteController::class, 'editarCliente'])->name('editar');
    Route::delete('/eliminar/{id}', [ClienteController::class, 'eliminarCliente'])->name('eliminar');
});

//API Almacenes
Route::prefix('almacenes')->name('.almacenes')->group(function(){
    Route::get('/listar', [AlmacenController::class, 'listarAlmacenes'])->name('listar');
    Route::get('/ver/{id}', [AlmacenController::class, 'verAlmacen'])->name('ver');
    Route::post('/agregar', [AlmacenController::class, 'agregarAlmacen'])->name('agregar');
    Route::put('/editar/{id}', [AlmacenController::class, 'editarAlmacen'])->name('editar');
    Route::delete('/eliminar/{id}', [AlmacenController::class, 'eliminarAlmacen'])->name('eliminar');
});

