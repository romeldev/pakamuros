<?php

namespace App\Http\Controllers;

use App\Http\Resources\PacienteResource;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use App\Models\Auditoria;
use App\Models\Paciente;
use App\Models\TipoSexo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Models\TiposDonante;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getMetaCRUDDonacion(Request $request)
    {
        $meta['estados_civil'] = TipoEstadoCivil::DisplaySelect();
        $meta['sexos'] = TipoSexo::DisplaySelect();
        $meta['ocupaciones'] = TipoOcupacion::DisplaySelect();
        $meta['tipos_donante'] = TiposDonante::DisplaySelect();
        return response()->json($meta);
    }
    private function getPacientes(Request $request)
    {
        $paramBusqueda = $request->parametro;

        $pacienteQuery = Paciente::query();
        switch ($request->tipo) {
            case 'ApeNom':
                $pacienteQuery->LikeFullName($paramBusqueda);
                break;
            case 'NroHistoriaClinica':
                $pacienteQuery->where('NroHistoriaClinica', $paramBusqueda);
                break;
            case 'IdPaciente':
                $pacienteQuery->where('IdPaciente', $paramBusqueda);
                break;
            default:
                $pacienteQuery->whereRaw("upper(" . $request->tipo . ") like upper('%'+'" . $paramBusqueda . "' + '%')");
                break;
        }

        $meta = isset($request->per_page) ? $pacienteQuery->paginate($request->per_page) : $pacienteQuery->get();
        return PacienteResource::collection($meta);
    }
    private function getMetaSeries()
    {
        $meta['series'] = TipoEstadoCivil::DisplaySelect();
        return response()->json($meta);
    }
    private function printLog(Request $request)
    {
        $table = $request->table;
        $action = $request->action;
        $idref = $request->idref;
        $detail = $request->detail;
        Auditoria::Registrar(auth()->user()->IdEmpleado, $table, $action, $idref,  $detail);
        return response()->json("Registrado exitosamente");
    }
}
