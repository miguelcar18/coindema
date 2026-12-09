<?php

use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\BackController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BackController::class, 'index'])->name('dashboard');

/***********************Login y User***********************/
Route::resource('login', LoginController::class)->only(['index', 'store']);
Route::get('logout', [LoginController::class, 'logout'])->name('logout');
Route::resource('users', UserController::class);
Route::get('password/email', [PasswordController::class, 'getEmail']);
Route::post('password/email', [PasswordController::class, 'postEmail']);
Route::get('password/reset/{token}', [PasswordController::class, 'getReset']);
Route::post('password/reset', [PasswordController::class, 'postReset']);
Route::get('profile/change-password', [LoginController::class, 'changePassword'])->name('change_password');
Route::post('profile/change-password', [LoginController::class, 'postChangePassword'])->name('change_password_post');

/*********************Departamentos************************/
Route::resource('departamentos', DepartmentController::class);

/***********************Vehiculos**************************/
Route::resource('vehiculos', VehicleController::class);
Route::get('vehiculos/consultar/formulario', [VehicleController::class, 'consulta'])->name('vehiculos.consulta');
Route::post('vehiculos/consultar/resultados', [VehicleController::class, 'resultados'])->name('vehiculos.resultados');
Route::post('vehiculos/pdf/resultados', [VehicleController::class, 'pdfResultados'])->name('vehiculos.pdfResultados');

/*********************Inventarios**************************/
Route::resource('inventarios', InventoryController::class);
Route::get('inventarios/consultar/formulario', [InventoryController::class, 'consulta'])->name('inventarios.consulta');
Route::post('inventarios/consultar/resultados', [InventoryController::class, 'resultados'])->name('inventarios.resultados');
Route::post('inventarios/pdf/resultados', [InventoryController::class, 'pdfResultados'])->name('inventarios.pdfResultados');

/*********************Comunicaciones***********************/
Route::resource('comunicaciones', CommunicationController::class);
Route::get('comunicaciones/consultar/formulario', [CommunicationController::class, 'consulta'])->name('comunicaciones.consulta');
Route::post('comunicaciones/consultar/resultados', [CommunicationController::class, 'resultados'])->name('comunicaciones.resultados');
Route::post('comunicaciones/pdf/resultados', [CommunicationController::class, 'pdfResultados'])->name('comunicaciones.pdfResultados');

/*********************Permisos*****************************/
Route::resource('permisos', PermissionController::class);
Route::get('permisos/consultar/formulario', [PermissionController::class, 'consulta'])->name('permisos.consulta');
Route::post('permisos/consultar/resultados', [PermissionController::class, 'resultados'])->name('permisos.resultados');
Route::post('permisos/pdf/resultados', [PermissionController::class, 'pdfResultados'])->name('permisos.pdfResultados');

/*********************Reportes*****************************/
Route::get('reporte/permiso/{id}', [PermissionController::class, 'reportePermiso'])->name('reportePermiso');
