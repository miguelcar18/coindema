<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Comunicacion;
use App\Departamento;
use App\Inventario;
use App\Permiso;
use App\User;
use App\Vehiculo;

class BackController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth'];
    }

    public function index()
    {
    	$cantidadComunicacion 	= Comunicacion::count();
    	$cantidadDepartamento 	= Departamento::count();
    	$cantidadEquipo 		= Inventario::where('producto', 'equipos')->count();
    	$cantidadHerramienta 	= Inventario::where('producto', 'herramientas')->count();
    	$cantidadMaquinaria 	= Inventario::where('producto', 'maquinarias')->count();
    	$cantidadMaterial 		= Inventario::where('producto', 'materiales')->count();
    	$cantidadPermiso 		= Permiso::count();
    	$cantidadUsuario 		= User::count();
    	$cantidadVehiculo 		= Vehiculo::count();

    	return view('layouts.base', compact('cantidadComunicacion', 'cantidadDepartamento', 'cantidadEquipo', 'cantidadHerramienta', 'cantidadMaquinaria', 'cantidadMaterial', 'cantidadPermiso', 'cantidadUsuario', 'cantidadVehiculo'));
    }
}