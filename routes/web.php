<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackController;
use App\Http\Controllers\ComunicacionController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehiculoController;

Route::get('/', [BackController::class, 'index'])->name('dashboard');

/***********************Login y User***********************/
Route::resource('login', LoginController::class)->only(['index', 'store']);
Route::get('logout', [LoginController::class, 'logout'])->name('logout');
Route::resource('users', UserController::class);
Route::get('password/email', 'Auth\PasswordController@getEmail');
Route::post('password/email', 'Auth\PasswordController@postEmail');
Route::get('password/reset/{token}', 'Auth\PasswordController@getReset');
Route::post('password/reset', 'Auth\PasswordController@postReset');
Route::get('profile/change-password', [LoginController::class, 'changePassword'])->name('change_password');
Route::post('profile/change-password', [LoginController::class, 'postChangePassword'])->name('change_password_post');

/*********************Departamentos************************/
Route::resource('departamentos', DepartamentoController::class);

/***********************Vehiculos**************************/
Route::resource('vehiculos', VehiculoController::class);
Route::get('vehiculos/consultar/formulario', [VehiculoController::class, 'consulta'])->name('vehiculos.consulta');
Route::post('vehiculos/consultar/resultados', [VehiculoController::class, 'resultados'])->name('vehiculos.resultados');
Route::post('vehiculos/pdf/resultados', [VehiculoController::class, 'pdfResultados'])->name('vehiculos.pdfResultados');

/*********************Inventarios**************************/
Route::resource('inventarios', InventarioController::class);
Route::get('inventarios/consultar/formulario', [InventarioController::class, 'consulta'])->name('inventarios.consulta');
Route::post('inventarios/consultar/resultados', [InventarioController::class, 'resultados'])->name('inventarios.resultados');
Route::post('inventarios/pdf/resultados', [InventarioController::class, 'pdfResultados'])->name('inventarios.pdfResultados');

/*********************Comunicaciones***********************/
Route::resource('comunicaciones', ComunicacionController::class);
Route::get('comunicaciones/consultar/formulario', [ComunicacionController::class, 'consulta'])->name('comunicaciones.consulta');
Route::post('comunicaciones/consultar/resultados', [ComunicacionController::class, 'resultados'])->name('comunicaciones.resultados');
Route::post('comunicaciones/pdf/resultados', [ComunicacionController::class, 'pdfResultados'])->name('comunicaciones.pdfResultados');

/*********************Permisos*****************************/
Route::resource('permisos', PermisoController::class);
Route::get('permisos/consultar/formulario', [PermisoController::class, 'consulta'])->name('permisos.consulta');
Route::post('permisos/consultar/resultados', [PermisoController::class, 'resultados'])->name('permisos.resultados');
Route::post('permisos/pdf/resultados', [PermisoController::class, 'pdfResultados'])->name('permisos.pdfResultados');

/*********************Reportes*****************************/
Route::get('reporte/permiso/{id}', [PermisoController::class, 'reportePermiso'])->name('reportePermiso');
