<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Validator;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('users.login');
    }

    public function store(LoginRequest $request)
    {
        if($request->ajax())
        {
            if(Auth::attempt(['username' => $request['username'], 'password' => $request['password']] ))
            {
                return Redirect::route('dashboard');
            }
            else
            {
                return response()->json([
                    'message' => 'error'
                ]);
            }
        }
    }

    public function changePassword()
    {
        return view('users.change_password');
    }

    public function postChangePassword(ChangePasswordRequest $request)
    {
        $validator = Validator::make(
            $request->all(),
            $request->rules(),
            $request->messages()
        );

        if ($validator->valid()){
            if($request->ajax())
            {
                if(Auth::attempt(['password' => $request['password_actual']]))
                {
                    $user = User::find(Auth::user()->id);
                    $user->fill([
                        'password'   => bcrypt($request['password'])
                    ]);
                    $user->save();

                    return response()->json([
                        'message' => 'correcto'
                    ]);
                }
                else
                {
                    return response()->json([
                        'message' => 'error'
                    ]);
                }
            }
        }

    }

    public function logout()
    {
        Auth::logout();
        return Redirect::route('login.index');
    }
}
