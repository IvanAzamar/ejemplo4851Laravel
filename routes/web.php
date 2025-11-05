<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Micontrol;
use App\Http\Controllers\VariosDatos;
use App\Http\Controllers\formulario;
use App\Http\Controllers\usuarios;
use App\Http\Controllers\Ejemplo2Controller;
use App\Http\Controllers\Ejemplo03\Ejemplo03Controller;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/prueba', function () {
    $nombre="Ivan";
    return view('hola',['nombre'=>$nombre]);
});

Route::get('/controlador', [Micontrol::class,'index']);

Route::get('/Datos',[VariosDatos::class,'index']);


    Route::get('/formulario', [formulario::class, 'showForm'])->name('form.show');
    Route::post('/formulario', [formulario::class, 'handleForm'])->name('form.submit');

    Route::get('/formulario_us', [usuarios::class, 'mostrarFormulario']);
    Route::post('/resultado', [usuarios::class, 'procesarFormulario'])->name('formulario.resultado');

    Route::get('/fecha', [Ejemplo2Controller::class, 'formulario']);
    Route::post('/fecha', [Ejemplo2Controller::class, 'procesar'])->name('fecha.procesar');

    Route::get('/ejemplo03/formulario', [Ejemplo03Controller::class, 'create']);
Route::post('/ejemplo03/formulario',[Ejemplo03Controller::class,'store'])->name('ejemplo03.store');





Route::get('/crear', [UsuarioController::class, 'crearUsuarioConHerramientas']);
Route::get('/ver', [UsuarioController::class, 'verUsuario']);


use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [AuthController::class, 'dashboard']);
Route::get('/logout', [AuthController::class, 'logout']);
