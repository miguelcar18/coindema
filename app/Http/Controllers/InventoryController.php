<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Inventory;
use Illuminate\Support\Facades\Session;
use App;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;

class InventoryController extends Controller implements HasMiddleware
{
    protected $inventario;
    public static function middleware(): array
    {
        return ['auth'];
    }
    private function findModel($id): void
    {
        $this->inventario = Inventory::findOrFail($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $inventarios = Inventory::All();
        return view('inventarios.index', compact('inventarios'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departamentos = array('' => __('app.common.select')) + \DB::table('departamentos')->orderBy('nombre', 'asc')->lists('nombre','id');
        return view('inventarios.new', compact('departamentos'));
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
                'producto'      => $request['producto'], 
                'modelo'        => $request['modelo'], 
                'marca'         => $request['marca'], 
                'cantidad'      => $request['cantidad'], 
                'serial'        => $request['serial'], 
                'observaciones' => $request['observaciones'], 
                'departamento'  => $request['departamento']
            ];
            Inventory::create($campos);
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
        return view('inventarios.show', ['inventario' => $this->inventario]);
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
        return view('inventarios.edit', ['inventario' => $this->inventario, 'departamentos' => $departamentos]);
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
                'producto'      => $request['producto'], 
                'modelo'        => $request['modelo'], 
                'marca'         => $request['marca'], 
                'cantidad'      => $request['cantidad'], 
                'serial'        => $request['serial'], 
                'observaciones' => $request['observaciones'], 
                'departamento'  => $request['departamento']
            ];
            $this->inventario->fill($campos);
            $this->inventario->save();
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
        if (is_null ($this->inventario))
            abort(404);

        $this->inventario->delete();

        if (request()->ajax())
        {
            return Response::json(array (
                'success' => true,
                'msg'     => __('app.modules.inventory.deleted', ['product' => $this->inventario->producto, 'serial' => $this->inventario->serial]),
                'id'      => $this->inventario->id
            ));
    }
        else
        {
            $mensaje = __('app.modules.inventory.deleted', ['product' => $this->inventario->producto, 'serial' => $this->inventario->serial]);
            Session::flash('message-alert', $mensaje);
            return Redirect::route('inventarios.index');
        }
    }

    public function consulta()
    {
        $departamentos = array('' => __('app.common.select')) + \DB::table('departamentos')->orderBy('nombre', 'asc')->lists('nombre','id');
        return view('inventarios.consulta', compact('departamentos'));
    }

    public function resultados(Request $request)
    {
        $producto       = $request['producto']; 
        $modelo         = $request['modelo']; 
        $marca          = $request['marca']; 
        $cantidad       = $request['cantidad']; 
        $serial         = $request['serial']; 
        $departamento   = $request['departamento'];

        if($producto == "" && $modelo == "" && $marca == "" && $cantidad == "" && $serial == "" && $departamento == "")
        {
            $inventarios = Inventory::All();
        }
        else
        {
            $inventarios = Inventory::with(array('department'));
            $nombreDep = "";

            if($producto != "")
            {
                $inventarios = $inventarios->where('producto', $producto);
            }
            if($modelo != "")
            {
                $inventarios = $inventarios->where('modelo', 'like', '%'. $modelo.'%');
            }
            if($marca != "")
            {
                $inventarios = $inventarios->where('marca', 'like', '%'. $marca.'%');
            }
            if($cantidad != "")
            {
                $inventarios = $inventarios->where('cantidad', 'like', '%'. $cantidad.'%');
            }
            if($serial != "")
            {
                $inventarios = $inventarios->where('serial', 'like', '%'. $serial.'%');
            }
            if($departamento != "")
            {
                $inventarios = $inventarios->where('departamento', $departamento);
                $buscarNombreDep = Department::find($departamento);
                $nombreDep = $buscarNombreDep->nombre;
            }
            $inventarios = $inventarios->get();
        }
        return view('inventarios.resultados', compact('inventarios', 'producto', 'modelo', 'marca', 'cantidad', 'serial', 'departamento', 'nombreDep'));
    }

    public function pdfResultados(Request $request)
    {
        $producto       = $request['producto']; 
        $modelo         = $request['modelo']; 
        $marca          = $request['marca']; 
        $cantidad       = $request['cantidad']; 
        $serial         = $request['serial']; 
        $departamento   = $request['departamento'];

        if($producto == "" && $modelo == "" && $marca == "" && $cantidad == "" && $serial == "" && $departamento == "")
        {
            $inventarios = Inventory::All();
        }
        else
        {
            $inventarios = Inventory::with(array('department'));
            $nombreDep = "";

            if($producto != "")
            {
                $inventarios = $inventarios->where('producto', $producto);
            }
            if($modelo != "")
            {
                $inventarios = $inventarios->where('modelo', 'like', '%'.$modelo.'%');
            }
            if($marca != "")
            {
                $inventarios = $inventarios->where('marca', 'like', '%'.$marca.'%');
            }
            if($cantidad != "")
            {
                $inventarios = $inventarios->where('cantidad', 'like', '%'.$cantidad.'%');
            }
            if($serial != "")
            {
                $inventarios = $inventarios->where('serial', 'like', '%'.$serial.'%');
            }
            if($departamento != "")
            {
                $inventarios = $inventarios->where('departamento', $departamento);
                $buscarNombreDep = Department::find($departamento);
                $nombreDep = $buscarNombreDep->nombre;
            }
            $inventarios = $inventarios->get();
        }
        $view =  view('pdf.resultadoInventario', compact('inventarios', 'producto', 'modelo', 'marca', 'cantidad', 'serial', 'departamento', 'nombreDep'))->render();
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream();
    }
}
