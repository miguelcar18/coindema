<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Session;
use App;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;

class VehicleController extends Controller implements HasMiddleware
{
    protected $vehiculo;
    public static function middleware(): array
    {
        return ['auth'];
    }
    private function findModel($id): void
    {
        $this->vehiculo = Vehicle::findOrFail($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vehiculos = Vehicle::All();
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departamentos = array('' => __('app.common.select')) + \DB::table('departamentos')->orderBy('nombre', 'asc')->lists('nombre','id');
        return view('vehiculos.new', compact('departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->ajax())
        {
            $campos = [
                'unidad'        => $request['unidad'], 
                'marca'         => $request['marca'], 
                'modelo'        => $request['modelo'], 
                'placa'         => $request['placa'], 
                'serial'        => $request['serial'], 
                'carroceria'    => $request['carroceria'], 
                'serial_motor'  => $request['serial_motor'], 
                'color'         => $request['color'], 
                'departamento'  => $request['departamento'], 
                'estado'        => $request['estado']
            ];
            Vehicle::create($campos);
            return response()->json([
                'nuevoContenido' => $request->all()
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $this->findModel($id);
        return view('vehiculos.show', ['vehiculo' => $this->vehiculo]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->findModel($id);
        $departamentos = array('' => __('app.common.select')) + \DB::table('departamentos')->orderBy('nombre', 'asc')->lists('nombre','id');
        return view('vehiculos.edit', ['vehiculo' => $this->vehiculo, 'departamentos' => $departamentos]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->findModel($id);
        if($request->ajax())
        {
            $campos = [
                'unidad'        => $request['unidad'], 
                'marca'         => $request['marca'], 
                'modelo'        => $request['modelo'], 
                'placa'         => $request['placa'], 
                'serial'        => $request['serial'], 
                'carroceria'    => $request['carroceria'], 
                'serial_motor'  => $request['serial_motor'], 
                'color'         => $request['color'], 
                'departamento'  => $request['departamento'], 
                'estado'        => $request['estado']
            ];
            $this->vehiculo->fill($campos);
            $this->vehiculo->save();
            return response()->json([
                'nuevoContenido' => $campos           
            ]);
    }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->findModel($id);
        if (is_null ($this->vehiculo))
            abort(404);

        $this->vehiculo->delete();

        if (request()->ajax())
        {
            return Response::json(array (
                'success' => true,
                'msg'     => __('app.modules.vehicles.deleted', ['plate' => $this->vehiculo->placa]),
                'id'      => $this->vehiculo->id
            ));
    }
        else
        {
            $mensaje = __('app.modules.vehicles.deleted', ['plate' => $this->vehiculo->placa]);
            Session::flash('message-alert', $mensaje);
            return Redirect::route('vehiculos.index');
        }
    }

    public function consulta()
    {
        $departamentos = array('' => __('app.common.select')) + \DB::table('departamentos')->orderBy('nombre', 'asc')->lists('nombre','id');
        return view('vehiculos.consulta', compact('departamentos'));
    }

    public function resultados(Request $request)
    {
        $unidad         = $request['unidad']; 
        $marca          = $request['marca']; 
        $modelo         = $request['modelo']; 
        $placa          = $request['placa']; 
        $serial         = $request['serial']; 
        $carroceria     = $request['carroceria']; 
        $serial_motor   = $request['serial_motor']; 
        $color          = $request['color']; 
        $departamento   = $request['departamento']; 
        $estado         = $request['estado'];

        if($unidad == "" && $marca == "" && $modelo == "" && $placa == "" && $serial == "" && $carroceria == "" && $serial_motor == "" && $color == "" && $departamento == "" && $estado == "")
        {
            $vehiculos = Vehicle::All();
        }
        else
        {
            $vehiculos = Vehicle::with(array('department'));
            $nombreDep = "";

            if($unidad != "")
            {
                $vehiculos = $vehiculos->where('unidad', 'like', '%'. $unidad.'%');
            }
            if($marca != "")
            {
                $vehiculos = $vehiculos->where('marca', 'like', '%'. $marca.'%');
            }
            if($modelo != "")
            {
                $vehiculos = $vehiculos->where('modelo', 'like', '%'. $modelo.'%');
            }
            if($placa != "")
            {
                $vehiculos = $vehiculos->where('placa', 'like', '%'. $placa.'%');
            }
            if($serial != "")
            {
                $vehiculos = $vehiculos->where('serial', 'like', '%'. $serial.'%');
            }
            if($carroceria != "")
            {
                $vehiculos = $vehiculos->where('carroceria', 'like', '%'. $carroceria.'%');
            }
            if($serial_motor != "")
            {
                $vehiculos = $vehiculos->where('serial_motor', 'like', '%'. $serial_motor.'%');
            }
            if($color != "")
            {
                $vehiculos = $vehiculos->where('color', 'like', '%'. $color.'%');
            }
            if($departamento != "")
            {
                $vehiculos = $vehiculos->where('departamento', $departamento);
                $buscarNombreDep = Department::find($departamento);
                $nombreDep = $buscarNombreDep->nombre;
            }
            if($estado != "")
            {
                $vehiculos = $vehiculos->where('estado', 'like', '%'. $estado.'%');
            }
            $vehiculos = $vehiculos->get();
        }
        return view('vehiculos.resultados', compact('vehiculos', 'unidad', 'marca', 'modelo', 'placa', 'serial', 'carroceria', 'serial_motor', 'color', 'departamento', 'estado', 'nombreDep'));
    }

    public function pdfResultados(Request $request)
    {
        $unidad         = $request['unidad']; 
        $marca          = $request['marca']; 
        $modelo         = $request['modelo']; 
        $placa          = $request['placa']; 
        $serial         = $request['serial']; 
        $carroceria     = $request['carroceria']; 
        $serial_motor   = $request['serial_motor']; 
        $color          = $request['color']; 
        $departamento   = $request['departamento']; 
        $estado         = $request['estado'];

        if($unidad == "" && $marca == "" && $modelo == "" && $placa == "" && $serial == "" && $carroceria == "" && $serial_motor == "" && $color == "" && $departamento == "" && $estado == "")
        {
            $vehiculos = Vehicle::All();
        }
        else
        {
            $vehiculos = Vehicle::with(array("department"));
            $nombreDep = "";

            if($unidad != "")
            {
                $vehiculos = $vehiculos->where('unidad', 'like', '%'. $unidad.'%');
            }
            if($marca != "")
            {
                $vehiculos = $vehiculos->where('marca', 'like', '%'. $marca.'%');
            }
            if($modelo != "")
            {
                $vehiculos = $vehiculos->where('modelo', 'like', '%'. $modelo.'%');
            }
            if($placa != "")
            {
                $vehiculos = $vehiculos->where('placa', 'like', '%'. $placa.'%');
            }
            if($serial != "")
            {
                $vehiculos = $vehiculos->where('serial', 'like', '%'. $serial.'%');
            }
            if($carroceria != "")
            {
                $vehiculos = $vehiculos->where('carroceria', 'like', '%'. $carroceria.'%');
            }
            if($serial_motor != "")
            {
                $vehiculos = $vehiculos->where('serial_motor', 'like', '%'. $serial_motor.'%');
            }
            if($color != "")
            {
                $vehiculos = $vehiculos->where('color', 'like', '%'. $color.'%');
            }
            if($departamento != "")
            {
                $vehiculos = $vehiculos->where('departamento', $departamento);
                $buscarNombreDep = Department::find($departamento);
                $nombreDep = $buscarNombreDep->nombre;
            }
            if($estado != "")
            {
                $vehiculos = $vehiculos->where('estado', 'like', '%'. $estado.'%');
            }
            $vehiculos = $vehiculos->get();
        }
        $view =  view('pdf.resultadoVehiculo', compact('vehiculos', 'unidad', 'marca', 'modelo', 'placa', 'serial', 'carroceria', 'serial_motor', 'color', 'departamento', 'estado', 'nombreDep'))->render();
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream();
    }
}
