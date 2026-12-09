<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Communication;
use Illuminate\Support\Facades\Session;
use App;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;

class CommunicationController extends Controller implements HasMiddleware
{
    protected $comunicacion;
    public static function middleware(): array
    {
        return ['auth'];
    }
    private function findModel($id): void
    {
        $this->comunicacion = Communication::findOrFail($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $comunicaciones = Communication::All();
        return view('comunicaciones.index', compact('comunicaciones'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('comunicaciones.new');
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
                'orden'         => $request['orden'], 
                'fecha'         => $request['fecha_submit'], 
                'numero_oficio' => $request['numero_oficio'],
                'de'            => $request['de'],
                'para'          => $request['para'],
                'asunto'        => $request['asunto']
            ];
            Communication::create($campos);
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
        return view('comunicaciones.show', ['comunicacion' => $this->comunicacion]);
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
        return view('comunicaciones.edit', ['comunicacion' => $this->comunicacion]);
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
                'orden'         => $request['orden'], 
                'fecha'         => $request['fecha_submit'], 
                'numero_oficio' => $request['numero_oficio'],
                'de'            => $request['de'],
                'para'          => $request['para'],
                'asunto'        => $request['asunto']
            ];
            $this->comunicacion->fill($campos);
            $this->comunicacion->save();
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
        if (is_null ($this->comunicacion))
            abort(404);

        $this->comunicacion->delete();

        if (request()->ajax())
        {
            return Response::json(array (
                'success' => true,
                'msg'     => __('app.modules.communications.deleted', ['number' => $this->comunicacion->numero_oficio]),
                'id'      => $this->comunicacion->id
            ));
    }
        else
        {
            $mensaje = __('app.modules.communications.deleted', ['number' => $this->comunicacion->numero_oficio]);
            Session::flash('message-alert', $mensaje);
            return Redirect::route('comunicaciones.index');
        }
    }

    public function consulta()
    {
        return view('comunicaciones.consulta');
    }

    public function resultados(Request $request)
    {
        $orden          = $request['orden']; 
        $fecha          = $request['fecha_submit']; 
        $numero_oficio  = $request['numero_oficio'];
        $de             = $request['de'];
        $para           = $request['para'];
        $asunto         = $request['asunto'];

        if($orden == "" && $fecha == "" && $numero_oficio == "" && $de == "" && $para == "" && $asunto == "")
        {
            $comunicaciones = Communication::All();
        }
        else
        {
            $comunicaciones = Communication::with(array());

            if($orden != "")
            {
                $comunicaciones = $comunicaciones->where('orden', $orden);
            }
            if($fecha != "")
            {
                $comunicaciones = $comunicaciones->where('fecha', 'like', '%'. $fecha.'%');
            }
            if($numero_oficio != "")
            {
                $comunicaciones = $comunicaciones->where('numero_oficio', 'like', '%'. $numero_oficio.'%');
            }
            if($de != "")
            {
                $comunicaciones = $comunicaciones->where('de', 'like', '%'. $de.'%');
            }
            if($para != "")
            {
                $comunicaciones = $comunicaciones->where('para', 'like', '%'. $para.'%');
            }
            if($asunto != "")
            {
                $comunicaciones = $comunicaciones->where('asunto', 'like', '%'. $asunto.'%');
            }
            $comunicaciones = $comunicaciones->get();
        }
        return view('comunicaciones.resultados', compact('comunicaciones', 'orden', 'fecha', 'numero_oficio', 'de', 'para', 'asunto'));
    }

    public function pdfResultados(Request $request)
    {
        $orden          = $request['orden']; 
        $fecha          = $request['fecha_submit']; 
        $numero_oficio  = $request['numero_oficio'];
        $de             = $request['de'];
        $para           = $request['para'];
        $asunto         = $request['asunto'];

        if($orden == "" && $fecha == "" && $numero_oficio == "" && $de == "" && $para == "" && $asunto == "")
        {
            $comunicaciones = Communication::All();
        }
        else
        {
            $comunicaciones = Communication::with(array());

            if($orden != "")
            {
                $comunicaciones = $comunicaciones->where('orden', $orden);
            }
            if($fecha != "")
            {
                $comunicaciones = $comunicaciones->where('fecha', 'like', '%'. $fecha.'%');
            }
            if($numero_oficio != "")
            {
                $comunicaciones = $comunicaciones->where('numero_oficio', 'like', '%'. $numero_oficio.'%');
            }
            if($de != "")
            {
                $comunicaciones = $comunicaciones->where('de', 'like', '%'. $de.'%');
            }
            if($para != "")
            {
                $comunicaciones = $comunicaciones->where('para', 'like', '%'. $para.'%');
            }
            if($asunto != "")
            {
                $comunicaciones = $comunicaciones->where('asunto', 'like', '%'. $asunto.'%');
            }
            $comunicaciones = $comunicaciones->get();
        }
        $view =  view('pdf.resultadoComunicacion', compact('comunicaciones', 'orden', 'fecha', 'numero_oficio', 'de', 'para', 'asunto'))->render();
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream();
    }
}
