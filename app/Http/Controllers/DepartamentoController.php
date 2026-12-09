<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Departamento;
use Illuminate\Support\Facades\Session;
use App;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;

class DepartamentoController extends Controller implements HasMiddleware
{
    protected $departamento;
    public static function middleware(): array
    {
        return ['auth'];
    }
    private function findModel($id): void
    {
        $this->departamento = Departamento::findOrFail($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departamentos = Departamento::All();
        return view('departamentos.index', compact('departamentos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('departamentos.new');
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
                'nombre'    => $request['nombre'], 
                'notas'     => $request['notas']
            ];
            Departamento::create($campos);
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
        return Redirect::route('departamentos.index');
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
        return view('departamentos.edit', ['departamento' => $this->departamento]);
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
                'nombre'    => $request['nombre'], 
                'notas'     => $request['notas']
            ];
            $this->departamento->fill($campos);
            $this->departamento->save();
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
        if (is_null ($this->departamento))
            abort(404);

        $this->departamento->delete();

        if (request()->ajax())
        {
            return Response::json(array (
                'success' => true,
                'msg'     => 'Departamento "' . $this->departamento->nombre . '" eliminado satisfactoriamente',
                'id'      => $this->departamento->id
            ));
    }
        else
        {
            $mensaje = 'Departamento "'.$this->departamento->nombre.'" eliminado satisfactoriamente';
            Session::flash('message-alert', $mensaje);
            return Redirect::route('departamento.index');
        }
    }
}
