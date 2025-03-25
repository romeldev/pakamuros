<?php

namespace Modules\OAuth\Http\Controllers;

use App\SIGH\Models\Common\Empleado;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\OAuth\Http\Resources\LegacyUserResource;
use Modules\OAuth\Http\Resources\UserResource;
use Modules\Repo\Models\Repo;

class AccountController extends Controller
{
    public function user(Request $request)
    {
        $data = new UserResource($request->user());
        return response()->json($data);
    }

    public function legacyUser(Request $request)
    {
        $user = $request->user();
        return response()->json($this->getLegacyDataUser($user));
    }

    private function getLegacyDataUser($user)
    {
        $user->append(['ApellidosNombres','ApiTokenAuthorization']);
        $user->IdMedico = $user->medico? $user->medico->IdMedico: null;

        $empleado = \Modules\Common\Models\Empleado::find($user->IdEmpleado);

        $roles = $empleado->roles->map(function($x) {
            return [
                'IdRol' => $x->IdRol,
                'Nombre' => $x->Nombre,
            ];
        });

        return [
            'roles' => $roles->toJson(),
            'user' => $user,
            'items' => $user->BarItems()->get(),
            'groups' => $user->BarGroups()->pluck('Clave')->toArray(),
            'cargos' => $user->cargos->pluck('Cargo')->toArray(),
            'specials' => $user->SpecialPermissions()->get(),
            'reportes' => $user->ReportPermissions()->get(),
            'env' => config("app.env"),
            'config' => \App\System::config(),
        ];
    }
}
