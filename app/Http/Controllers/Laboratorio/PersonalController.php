<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;

use App\Http\Requests\PersonalStoreRequest;
use App\Http\Requests\PersonalUpdateRequest;
use App\Models\Auditoria;
use App\Models\Personal;
use App\User;
use Illuminate\Support\Facades\DB;

class PersonalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index()
    {
        $personal = Personal::get();

        if (!$personal->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'personal' => $personal];
        } else {
            return ['status' => 200, 'message' => 'OK', 'personal' => $personal];
        }
    }
    /**
     * Muestre una lista del personal para el registro de personal que toma muestra.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarSelect()
    {
        //$personal = Personal::select('IdPersonal',DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS ApellidosNombres"))->get();

        $personal = User::select('Empleados.IdEmpleado', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS ApellidosNombres"))
            ->leftJoin('UsuariosRoles', 'Empleados.IdEmpleado', '=', 'UsuariosRoles.IdEmpleado')
            ->leftJoin('Roles', 'UsuariosRoles.IdRol', '=', 'Roles.IdRol')
            //->where("Roles.Nombre","Anatomía Patológica")
            ->orderBy("ApellidosNombres")
            ->get();

        if (!$personal->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'personal' => $personal];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran personal registrado', 'personal' => $personal];
        }
    }
    public function listarAllSelect()
    {
        //$personal = Personal::select('IdPersonal',DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS ApellidosNombres"))->get();

        $personal = User::select('Empleados.IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS ApellidosNombres"))
            ->get();

        return ['status' => 200, 'message' => 'OK', 'personal' => $personal];
    }

    /**
     * Crea un unevo registro en base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PersonalStoreRequest $request)
    {
        $personal = Personal::create($request->all());
        Auditoria::Registrar($request->IdEmpleado, 'Personal', 'Registrar', $personal->IdPersonal);
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    /**
     * Edita un registro de base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(PersonalUpdateRequest $request)
    {
        Personal::where('IdPersonal', $request['IdPersonal'])->update([
                'ApellidoPaterno' => $request['ApellidoPaterno'],
                'ApellidoMaterno' => $request['ApellidoMaterno'],
                'Nombres'         => $request['Nombres'],
                'TipoDocumento'   => $request['TipoDocumento'],
                'NumeroDocumento' => $request['NumeroDocumento'],
                'Telefono'        => $request['Telefono'],
                'Profesion'       => $request['Profesion'],
                'FechaNacimiento' => $request['FechaNacimiento'],
                'FechaIngreso'    => $request['FechaIngreso'],
            ]);

        Auditoria::Registrar($request->IdEmpleado, 'Personal', 'Actualizar', $request['IdPersonal']);
        return ['status' => 200, 'message' => 'Editado con exito'];
    }
}
