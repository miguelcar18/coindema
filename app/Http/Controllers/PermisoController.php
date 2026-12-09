<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Permiso;
use Illuminate\Support\Facades\Session;
use App;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;

class PermisoController extends Controller implements HasMiddleware
{
    protected $permiso;
    public static function middleware(): array
    {
        return ['auth'];
    }
    private function findModel($id): void
    {
        $this->permiso = Permiso::findOrFail($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $permisos = Permiso::All();
        return view('permisos.index', compact('permisos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('permisos.new');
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
            $suplente = $request->boolean('suplente') ? 1 : 0;
            $aprobacion = $request->boolean('aprobacion') ? 1 : 0;
            $campos = [
                'cedula'            => $request['cedula'], 
                'nombre'            => $request['nombre'], 
                'cargo'             => $request['cargo'],
                'tipo_personal'     => $request['tipo_personal'],
                'adscrito'          => $request['adscrito'],
                'tipo_permiso'      => $request['tipo_permiso'],
                'duracion'          => $request['duracion'],
                'desde'             => $request['desde_submit'],
                'hasta'             => $request['hasta_submit'],
                'suplente'          => $suplente,
                'aprobacion'        => $aprobacion
            ];
            Permiso::create($campos);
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
        return view('permisos.show', ['permiso' => $this->permiso]);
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
        return view('permisos.edit', ['permiso' => $this->permiso]);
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
            $suplente = $request->boolean('suplente') ? 1 : 0;
            $aprobacion = $request->boolean('aprobacion') ? 1 : 0;
            $campos = [
                'cedula'            => $request['cedula'], 
                'nombre'            => $request['nombre'], 
                'cargo'             => $request['cargo'],
                'tipo_personal'     => $request['tipo_personal'],
                'adscrito'          => $request['adscrito'],
                'tipo_permiso'      => $request['tipo_permiso'],
                'duracion'          => $request['duracion'],
                'desde'             => $request['desde_submit'],
                'hasta'             => $request['hasta_submit'],
                'suplente'          => $suplente,
                'aprobacion'        => $aprobacion
            ];
            $this->permiso->fill($campos);
            $this->permiso->save();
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
        if (is_null ($this->permiso))
            abort(404);

        $this->permiso->delete();

        if (request()->ajax())
        {
            return Response::json(array (
                'success' => true,
                'msg'     => 'Permiso de "' . $this->permiso->nombre . '" eliminado satisfactoriamente',
                'id'      => $this->permiso->id
            ));
    }
        else
        {
            $mensaje = 'Permiso de "'.$this->permiso->nombre.'" eliminado satisfactoriamente';
            Session::flash('message-alert', $mensaje);
            return Redirect::route('permisos.index');
        }
    }

    public function reportePermiso($id)
    {
        $permiso = Permiso::findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.permiso', compact('permiso'));
        return $pdf->stream();
    }

    public function consulta()
    {
        return view('permisos.consulta');
    }

    public function resultados(Request $request)
    {
        $tipo_permiso   = $request['tipo_permiso'];
        $desde          = $request['desde'];
        $desdeSql       = $request['desde_submit'];
        $hasta          = $request['hasta'];
        $hastaSql       = $request['hasta_submit'];
        $suplente       = $request['suplente'];
        $aprobacion     = $request['aprobacion'];

        if($tipo_permiso == "" && $desde == "" && $hasta == "" && $suplente == "" && $aprobacion == "")
        {
            $permisos = Permiso::All();
        }
        else
        {
            $permisos = Permiso::with(array());

            if($tipo_permiso != "")
            {
                $permisos = $permisos->where('tipo_permiso', $tipo_permiso);
            }
            if($suplente != "")
            {
                $permisos = $permisos->where('suplente', $suplente);
            }
            if($aprobacion != "")
            {
                $permisos = $permisos->where('aprobacion', $aprobacion);
            }
            if($request['desde'] != "")
            {
                $permisos = $permisos->where('desde', '>=',$request['desde_submit']);
            }
            if($request['hasta'] != "")
            {
                $permisos = $permisos->where('hasta', '<=', $request['hasta_submit']);
            }
            $permisos = $permisos->get();
        }
        return view('permisos.resultados', compact('permisos', 'tipo_permiso', 'desdeSql', 'hastaSql', 'suplente', 'aprobacion'));
    }

    public function pdfResultados(Request $request)
    {
        $tipo_permiso   = $request['tipo_permiso'];
        $desde          = $request['desde'];
        $hasta          = $request['hasta'];
        $suplente       = $request['suplente'];
        $aprobacion     = $request['aprobacion'];

        if($tipo_permiso == "" && $desde == "" && $hasta == "" && $suplente == "" && $aprobacion == "")
        {
            $permisos = Permiso::All();
        }
        else
        {
            $permisos = Permiso::with(array());

            if($tipo_permiso != "")
            {
                $permisos = $permisos->where('tipo_permiso', $tipo_permiso);
            }
            if($suplente != "")
            {
                $permisos = $permisos->where('suplente', $suplente);
            }
            if($aprobacion != "")
            {
                $permisos = $permisos->where('aprobacion', $aprobacion);
            }
            if($request['desde'] != "")
            {
                $permisos = $permisos->where('desde', '>=',$request['desde']);
            }
            if($request['hasta'] != "")
            {
                $permisos = $permisos->where('hasta', '<=', $request['hasta']);
            }
            $permisos = $permisos->get();
        }
        $view =  view('pdf.resultadoPermiso', compact('permisos', 'tipo_permiso', 'desde', 'hasta', 'suplente', 'aprobacion'))->render();
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream();
    }

}
