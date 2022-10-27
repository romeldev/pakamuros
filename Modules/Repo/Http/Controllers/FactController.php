<?php

namespace Modules\Repo\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ProcedureSIS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\MedicoEspecialidad;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHCommon\TipoFinanciamiento;
use App\SIGH\SIGHSis\ReglasFacturacion;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Resources\PacienteShowResource;

class FactController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->resource;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deudasAnterioresAtenciones(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPaciente' => 'required',
        ]);

        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $data = ReglasFacturacion::DevuelveDeudaPacienteDeAntencionesAnteriores($request->IdPaciente, $request->IdAtencion);

        return response()->json(['data' => $data]);
    }
}
