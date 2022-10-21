<?php

namespace Modules\Repo\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\MedicoEspecialidad;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\Servicio;
use Modules\Emergencia\Http\Resources\PacienteShowResource;

class MainController extends Controller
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

    public function paciente(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPaciente' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $paciente = Paciente::where([
            'IdPaciente' => $request->IdPaciente,
        ])->first();

        return new PacienteShowResource($paciente);
    }

    public function pacientePorDocumento(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $paciente = Paciente::where([
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'NroDocumento' => $request->NroDocumento,
        ])->first();

        if($paciente) {
            return new PacienteShowResource($paciente);
        }else {
            return response()->json(['data' => null]);
        }
    }

    public function medicosPorServicio(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdServicio' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        if($servicio = Servicio::find($request->IdServicio)) {
            $request->request->add(['IdEspecialidad' => $servicio->IdEspecialidad]);
            return $this->medicosPorEspecialidad($request);
        }else {
            return response()->json(['data' => []]);
        }
    }

    public function medicosPorEspecialidad(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdEspecialidad' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $medicosEspecialidad = MedicoEspecialidad::where('IdEspecialidad', $request->IdEspecialidad)
                ->with(['medico.empleado', 'especialidad'])
                ->get();

        $items = $medicosEspecialidad->map(function($me) {
            return [
                'IdEmpleado' => $me->medico->empleado->IdEmpleado,
                'Empleado' => $me->medico->empleado->ApellidosNombres,
                'EsActivo' => $me->medico->empleado->esActivo,
                'CodigoPlanilla' => $me->medico->empleado->CodigoPlanilla,
                'IdMedico' => $me->IdMedico,
                'Colegiatura' => $me->medico->Colegiatura,
                'Especialidad' => $me->especialidad->Nombre,
            ];
        });

        return response()->json(['data' => $items]);
    }

    public function camasPorServicio($request)
    {
        $validator = Validator::make($request->all(), [
            'IdServicio' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $query = Cama::with(['estadoCama', 'tipoCama', 'paciente']);

        if($request->IdServicio) $query->where('IdServicioPropietario', $request->IdServicio);

        $items = $query->get();

        $items = $items->map(function($cama) {
            return [
                'IdCama' => $cama->IdCama,
                'Codigo' => $cama->Codigo,
                'IdEstadoCama' => $cama->IdEstadoCama,
                'Estado' => $cama->estadoCama->Descripcion,
                'Descripcion' => $cama->tipoCama->Descripcion,
                'IdPaciente' => $cama->IdPaciente,
                'ApellidoPaterno' => needle($cama->paciente)->ApellidoPaterno,
                'ApellidoMaterno' => needle($cama->paciente)->ApellidoMaterno,
                'PrimerNombre' => needle($cama->paciente)->PrimerNombre,
                'SegundoNombre' => needle($cama->paciente)->SegundoNombre,
                'NroHistoriaClinica' => needle($cama->paciente)->NroHistoriaClinica,
            ];
        });
        return response()->json(['data' => $items]);
    }
}
