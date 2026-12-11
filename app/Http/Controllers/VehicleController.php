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
        $departamentos = array('' => __('app.common.select')) + Department::orderBy('name', 'asc')->pluck('name', 'id')->toArray();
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
                'unit'        => $request['unit'], 
                'brand'         => $request['brand'], 
                'model'        => $request['model'], 
                'plate'         => $request['plate'], 
                'serial'        => $request['serial'], 
                'body'    => $request['body'], 
                'engine_serial'  => $request['engine_serial'], 
                'color'         => $request['color'], 
                'department_id'  => $request['department_id'], 
                'status'        => $request['status']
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
        $departamentos = array('' => __('app.common.select')) + Department::orderBy('name', 'asc')->pluck('name', 'id')->toArray();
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
                'unit'        => $request['unit'], 
                'brand'         => $request['brand'], 
                'model'        => $request['model'], 
                'plate'         => $request['plate'], 
                'serial'        => $request['serial'], 
                'body'    => $request['body'], 
                'engine_serial'  => $request['engine_serial'], 
                'color'         => $request['color'], 
                'department_id'  => $request['department_id'], 
                'status'        => $request['status']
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
                'msg'     => __('app.modules.vehicles.deleted', ['plate' => $this->vehiculo->plate]),
                'id'      => $this->vehiculo->id
            ));
    }
        else
        {
            $mensaje = __('app.modules.vehicles.deleted', ['plate' => $this->vehiculo->plate]);
            Session::flash('message-alert', $mensaje);
            return Redirect::route('vehiculos.index');
        }
    }

    public function consulta()
    {
        $departamentos = array('' => __('app.common.select')) + Department::orderBy('name', 'asc')->pluck('name', 'id')->toArray();
        return view('vehiculos.consulta', compact('departamentos'));
    }

    public function resultados(Request $request)
    {
        $unit         = $request['unit']; 
        $brand          = $request['brand']; 
        $model         = $request['model']; 
        $plate          = $request['plate']; 
        $serial         = $request['serial']; 
        $body     = $request['body']; 
        $engine_serial   = $request['engine_serial']; 
        $color          = $request['color']; 
        $department_id   = $request['department_id']; 
        $status         = $request['status'];

        if($unit == "" && $brand == "" && $model == "" && $plate == "" && $serial == "" && $body == "" && $engine_serial == "" && $color == "" && $department_id == "" && $status == "")
        {
            $vehiculos = Vehicle::All();
        }
        else
        {
            $vehiculos = Vehicle::with(array('department'));
            $nombreDep = "";

            if($unit != "")
            {
                $vehiculos = $vehiculos->where('unit', 'like', '%'. $unit.'%');
            }
            if($brand != "")
            {
                $vehiculos = $vehiculos->where('brand', 'like', '%'. $brand.'%');
            }
            if($model != "")
            {
                $vehiculos = $vehiculos->where('model', 'like', '%'. $model.'%');
            }
            if($plate != "")
            {
                $vehiculos = $vehiculos->where('plate', 'like', '%'. $plate.'%');
            }
            if($serial != "")
            {
                $vehiculos = $vehiculos->where('serial', 'like', '%'. $serial.'%');
            }
            if($body != "")
            {
                $vehiculos = $vehiculos->where('body', 'like', '%'. $body.'%');
            }
            if($engine_serial != "")
            {
                $vehiculos = $vehiculos->where('engine_serial', 'like', '%'. $engine_serial.'%');
            }
            if($color != "")
            {
                $vehiculos = $vehiculos->where('color', 'like', '%'. $color.'%');
            }
            if($department_id != "")
            {
                $vehiculos = $vehiculos->where('department_id', $department_id);
                $buscarNombreDep = Department::find($department_id);
                $nombreDep = $buscarNombreDep->name;
            }
            if($status != "")
            {
                $vehiculos = $vehiculos->where('status', 'like', '%'. $status.'%');
            }
            $vehiculos = $vehiculos->get();
        }
        return view('vehiculos.resultados', compact('vehiculos', 'unit', 'brand', 'model', 'plate', 'serial', 'body', 'engine_serial', 'color', 'department_id', 'status', 'nombreDep'));
    }

    public function pdfResultados(Request $request)
    {
        $unit         = $request['unit']; 
        $brand          = $request['brand']; 
        $model         = $request['model']; 
        $plate          = $request['plate']; 
        $serial         = $request['serial']; 
        $body     = $request['body']; 
        $engine_serial   = $request['engine_serial']; 
        $color          = $request['color']; 
        $department_id   = $request['department_id']; 
        $status         = $request['status'];

        if($unit == "" && $brand == "" && $model == "" && $plate == "" && $serial == "" && $body == "" && $engine_serial == "" && $color == "" && $department_id == "" && $status == "")
        {
            $vehiculos = Vehicle::All();
        }
        else
        {
            $vehiculos = Vehicle::with(array("department"));
            $nombreDep = "";

            if($unit != "")
            {
                $vehiculos = $vehiculos->where('unit', 'like', '%'. $unit.'%');
            }
            if($brand != "")
            {
                $vehiculos = $vehiculos->where('brand', 'like', '%'. $brand.'%');
            }
            if($model != "")
            {
                $vehiculos = $vehiculos->where('model', 'like', '%'. $model.'%');
            }
            if($plate != "")
            {
                $vehiculos = $vehiculos->where('plate', 'like', '%'. $plate.'%');
            }
            if($serial != "")
            {
                $vehiculos = $vehiculos->where('serial', 'like', '%'. $serial.'%');
            }
            if($body != "")
            {
                $vehiculos = $vehiculos->where('body', 'like', '%'. $body.'%');
            }
            if($engine_serial != "")
            {
                $vehiculos = $vehiculos->where('engine_serial', 'like', '%'. $engine_serial.'%');
            }
            if($color != "")
            {
                $vehiculos = $vehiculos->where('color', 'like', '%'. $color.'%');
            }
            if($department_id != "")
            {
                $vehiculos = $vehiculos->where('department_id', $department_id);
                $buscarNombreDep = Department::find($department_id);
                $nombreDep = $buscarNombreDep->name;
            }
            if($status != "")
            {
                $vehiculos = $vehiculos->where('status', 'like', '%'. $status.'%');
            }
            $vehiculos = $vehiculos->get();
        }
        $view =  view('pdf.resultadoVehiculo', compact('vehiculos', 'unit', 'brand', 'model', 'plate', 'serial', 'body', 'engine_serial', 'color', 'department_id', 'status', 'nombreDep'))->render();
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream();
    }
}
