<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;

class PermissionController extends Controller implements HasMiddleware
{
    protected $permission;

    public static function middleware(): array
    {
        return ['auth'];
    }

    private function findModel($id): void
    {
        $this->permission = Permission::findOrFail($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $permissions = Permission::all();
        return view('permissions.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('permissions.new');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            $substitute = $request->boolean('substitute') ? 1 : 0;
            $approval = $request->boolean('approval') ? 1 : 0;
            $fields = [
                'id_card' => $request['id_card'],
                'name' => $request['name'],
                'position' => $request['position'],
                'staff_type' => $request['staff_type'],
                'assigned_to' => $request['assigned_to'],
                'permission_type' => $request['permission_type'],
                'duration' => $request['duration'],
                'since' => $request['since_submit'],
                'until' => $request['until_submit'],
                'substitute' => $substitute,
                'approval' => $approval,
            ];
            Permission::create($fields);
            return response()->json([
                'nuevoContenido' => $request->all(),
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
        return view('permissions.show', ['permission' => $this->permission]);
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
        return view('permissions.edit', ['permission' => $this->permission]);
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
        if ($request->ajax()) {
            $substitute = $request->boolean('substitute') ? 1 : 0;
            $approval = $request->boolean('approval') ? 1 : 0;
            $fields = [
                'id_card' => $request['id_card'],
                'name' => $request['name'],
                'position' => $request['position'],
                'staff_type' => $request['staff_type'],
                'assigned_to' => $request['assigned_to'],
                'permission_type' => $request['permission_type'],
                'duration' => $request['duration'],
                'since' => $request['since_submit'],
                'until' => $request['until_submit'],
                'substitute' => $substitute,
                'approval' => $approval,
            ];
            $this->permission->fill($fields);
            $this->permission->save();
            return response()->json([
                'nuevoContenido' => $fields,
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
        if (is_null($this->permission)) {
            abort(404);
        }

        $this->permission->delete();

        if (request()->ajax()) {
            return Response::json([
                'success' => true,
                'msg' => __('app.modules.permissions.deleted', ['name' => $this->permission->name]),
                'id' => $this->permission->id,
            ]);
        } else {
            $message = __('app.modules.permissions.deleted', ['name' => $this->permission->name]);
            Session::flash('message-alert', $message);
            return Redirect::route('permissions.index');
        }
    }

    public function permissionReport($id)
    {
        $permission = Permission::findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.permission', compact('permission'));
        return $pdf->stream();
    }

    public function query()
    {
        return view('permissions.query');
    }

    public function results(Request $request)
    {
        $permission_type = $request['permission_type'];
        $since = $request['since'];
        $sinceSql = $request['since_submit'] ?? $request['since'];
        $until = $request['until'];
        $untilSql = $request['until_submit'] ?? $request['until'];
        $substitute = $request['substitute'];
        $approval = $request['approval'];

        if ($permission_type == "" && $since == "" && $until == "" && $substitute == "" && $approval == "") {
            $permissions = Permission::all();
        } else {
            $permissions = Permission::query();

            if ($permission_type != "") {
                $permissions = $permissions->where('permission_type', $permission_type);
            }
            if ($substitute != "") {
                $permissions = $permissions->where('substitute', $substitute);
            }
            if ($approval != "") {
                $permissions = $permissions->where('approval', $approval);
            }
            if ($since != "") {
                $permissions = $permissions->where('since', '>=', $sinceSql);
            }
            if ($until != "") {
                $permissions = $permissions->where('until', '<=', $untilSql);
            }
            $permissions = $permissions->get();
        }
        return view('permissions.results', compact('permissions', 'permission_type', 'sinceSql', 'untilSql', 'substitute', 'approval'));
    }

    public function pdfResults(Request $request)
    {
        $permission_type = $request['permission_type'];
        $since = $request['since'];
        $until = $request['until'];
        $substitute = $request['substitute'];
        $approval = $request['approval'];

        if ($permission_type == "" && $since == "" && $until == "" && $substitute == "" && $approval == "") {
            $permissions = Permission::all();
        } else {
            $permissions = Permission::query();

            if ($permission_type != "") {
                $permissions = $permissions->where('permission_type', $permission_type);
            }
            if ($substitute != "") {
                $permissions = $permissions->where('substitute', $substitute);
            }
            if ($approval != "") {
                $permissions = $permissions->where('approval', $approval);
            }
            if ($since != "") {
                $permissions = $permissions->where('since', '>=', $since);
            }
            if ($until != "") {
                $permissions = $permissions->where('until', '<=', $until);
            }
            $permissions = $permissions->get();
        }
        $view = view('pdf.permissionResult', compact('permissions', 'permission_type', 'since', 'until', 'substitute', 'approval'))->render();
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream();
    }
}
