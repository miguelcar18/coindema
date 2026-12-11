<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Communication;
use App\Models\Department;
use App\Models\Inventory;
use App\Models\Permission;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BackController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth'];
    }

    public function index()
    {
        $cantidadComunicacion = Communication::count();
        $cantidadDepartamento = Department::count();
        $cantidadEquipo = Inventory::where('product', 'equipos')->count();
        $cantidadHerramienta = Inventory::where('product', 'herramientas')->count();
        $cantidadMaquinaria = Inventory::where('product', 'maquinarias')->count();
        $cantidadMaterial = Inventory::where('product', 'materiales')->count();
        $cantidadPermiso = Permission::count();
        $cantidadUsuario = User::count();
        $cantidadVehiculo = Vehicle::count();

        return view('layouts.base', compact('cantidadComunicacion', 'cantidadDepartamento', 'cantidadEquipo', 'cantidadHerramienta', 'cantidadMaquinaria', 'cantidadMaterial', 'cantidadPermiso', 'cantidadUsuario', 'cantidadVehiculo'));
    }
}
