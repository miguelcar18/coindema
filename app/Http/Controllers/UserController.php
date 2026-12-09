<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserCreateRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;

class UserController extends Controller implements HasMiddleware
{
    protected $user;
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
        ];
    }
    private function findModel($id): void
    {
        $this->user = User::findOrFail($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::user()->rol == 1)
        {
            $users = User::where('id', '!=', '9999')->get();
            return view('users.index', compact('users'));    
        }
        else
        {
            Session::flash('message-alert', __('app.common.no_privileges'));
            Session::flash('titulo', __('app.common.error'));
            Session::flash('alerta', 'error');
            return Redirect::route('dashboard');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('users.new');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserCreateRequest $request)
    {
        if(Auth::user()->rol == 1)
        {
            if($request->ajax())
            {
                if(!empty($request->file('file')))
                {
                    //obtenemos el campo file definido en el formulario
                    $file = $request->file('file');

                    //obtenemos el nombre del archivo
                    $nombre = Carbon::now()->toDateTimeString().$file->getClientOriginalName();

                    //indicamos que queremos guardar un nuevo archivo en el disco local
                    \Storage::disk('users')->put($nombre,  \File::get($file));
                }

                else
                {
                    $nombre = '';
                }
                //User::create($request->all());
                User::create([
                    'username'  => $request['username'], 
                    'name'      => $request['name'],
                    'email'     => $request['email'], 
                    'password'  => bcrypt($request['password']), 
                    'rol'       => $request['rol'], 
                    'details'   => $request['details'],
                    'path'      => $nombre
                ]);
                
                return response()->json([
                    'nuevoContenido'    => $request->all(),
                    'message'           => 'correcto'
                ]);
            }    
        }
        else
        {
            Session::flash('message-alert', __('app.common.no_privileges'));
            Session::flash('titulo', __('app.common.error'));
            Session::flash('alerta', 'error');
            return Redirect::route('dashboard');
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
        if(Auth::user()->rol == 1 || Auth::user()->id == $id)
        {
            return view('users.profile', ['user' => $this->user, 'id' => $id]);
    }
        else
        {
            Session::flash('message-alert', __('app.common.no_privileges'));
            Session::flash('titulo', __('app.common.error'));
            Session::flash('alerta', 'error');
            return Redirect::route('dashboard');
        }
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
        if(Auth::user()->rol == 1 || Auth::user()->id == $id)
        {
            return view('users.edit', ['user' => $this->user]);    
    }
        else
        {
            Session::flash('message-alert', __('app.common.no_privileges'));
            Session::flash('titulo', __('app.common.error'));
            Session::flash('alerta', 'error');
            return Redirect::route('dashboard');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, $id)
    {
        $this->findModel($id);
        if(Auth::user()->rol == 1 || Auth::user()->id == $id)
        {
            if(!empty($request->file('file')) and $request->file('file') != '')
            {
                \File::delete('uploads/users/'.$this->user->path);

                //obtenemos el campo file definido en el formulario
                $file = $request->file('file');

                //obtenemos el nombre del archivo
                $nombre = Carbon::now()->toDateTimeString().$file->getClientOriginalName();

                //indicamos que queremos guardar un nuevo archivo en el disco local
                \Storage::disk('users')->put($nombre,  \File::get($file));
    }   

            else
            {
                $nombre = $this->user->path;
            }

            $this->user->fill([
                'username'  => $request['username'], 
                'name'      => $request['name'],
                'email'     => $request['email'], 
                'rol'       => $request['rol'], 
                'details'   => $request['details'],
                'path'      => $nombre
                ]);
            $this->user->save();

            Session::flash('message-alert', __('app.modules.users.updated', ['username' => $request['username']]));
            Session::flash('titulo', __('app.common.success'));
            Session::flash('alerta', 'success');
            return Redirect::route('users.show', $id);
        }
        else
        {
            Session::flash('message-alert', __('app.common.no_privileges'));
            Session::flash('titulo', __('app.common.error'));
            Session::flash('alerta', 'error');
            return Redirect::route('dashboard');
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
        if(Auth::user()->rol == 1)
        {
            if (is_null ($this->user))
            {
                abort(404);
    }

            $this->user->delete();

            if (request()->ajax())
            {
                \File::delete('uploads/users/'.$this->user->path);
                return Response::json(array (
                    'success' => true,
                    'msg'     => __('app.modules.users.deleted', ['username' => $this->user->username]),
                    'id'      => $this->user->id,
                ));
            }
            else
            {
                Session::flash('message-alert', __('app.modules.users.deleted', ['username' => $this->user->username]));
                return Redirect::route('users.index');
            }   
        }
        else
        {
            Session::flash('message-alert', __('app.common.no_privileges'));
            Session::flash('titulo', __('app.common.error'));
            Session::flash('alerta', 'error');
            return Redirect::route('dashboard');
        }
    }
}