<?php

namespace Modules\Repo\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ProcedureSIS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\Diagnostico;
use App\SIGH\SIGHCommon\MedicoEspecialidad;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHCommon\TipoFinanciamiento;
use App\SIGH\SIGHMaster\CatalogoPaquete;
use Modules\Emergencia\Http\Resources\PacienteShowResource;
use Modules\Repo\Http\Resources\CatalogoPaqueteResource;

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

    public function tiposFinanciamientoPorFuente($request)
    {
        $validator = Validator::make($request->all(), [
            'IdFuenteFinanciamiento' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $items = TipoFinanciamiento::whereHas('tarifas', function($query) use ($request){
            return $query->where('idFuenteFinanciamiento', $request->IdFuenteFinanciamiento);
        })->get();

        return response()->json(['data' => $items]);
    }

    public function serviciosSIS($request)
    {
        // $IdSexo = 2;
        // if($request['IdTipoSexo']==1) $IdSexo = 1;
        // if($request['IdTipoSexo']==2) $IdSexo = 0;
        // $Edad = $request['Edad']?? '00000000';

        // $query = DB::connection('sis')
        //     ->table('a_detallereglasconvenio')
        //     ->join('a_serviciosconvenio', 'a_serviciosconvenio.src_IdRCC', 'a_detallereglasconvenio.rcc_IdRCC')
        //     ->join('a_rc01 as rc', 'a_serviciosconvenio.src_IdRegla', 'rc.rc01_IdRegla')
        //     ->join('m_servicios', 'm_servicios.ser_IdServicio' , 'rc.rc01_IdServicio')
        //     ->where([
        //         'a_detallereglasconvenio.rcc_IdRCC' =>'001',
        //         'a_detallereglasconvenio.rcc_IdConvenio' => '0'
        //     ]);

        // $query->whereIn('rc01_idSexo', [2, $IdSexo]);
        // $query->where('rc01_edadMin', '<=', $Edad);
        // $query->where('rc01_edadMax', '>=', $Edad);

        // $data = $query->select([
        //     'm_servicios.ser_CodSer AS Codigo',
        //     'm_servicios.ser_Descripcion AS Servicio',
        //     'm_servicios.ser_Hosp AS Hosp',
        //     'rc.rc01_IdSexo AS IdSexo',
        //     'rc.rc01_EdadMin AS EdadMin',
        //     'rc.rc01_EdadMax AS EdadMax',
        // ])
        // ->orderBy('m_servicios.ser_CodSer')
        // ->get();

        // return response()->json(['data' => $data]);

        $idSexo = 0;
        if($request['IdTipoSexo']==1) $idSexo = 1;
        if($request['IdTipoSexo']==2) $idSexo = 0;
        $edad = $request['Edad']?? '00000000';

        $filtro = "and ser_Hosp='N'  and (rc01_idSexo='2' or rc01_idSexo='$idSexo') and ('$edad'>=rc01_edadMin  and '$edad'<= rc01_edadMax)";
        $data = ProcedureSIS::SisServiciosSeleccionarPorFiltro($filtro);
        return response()->json(['data' => $data]);
    }

    public function diagnosticoPorCodigo($request)
    {
        $validator = Validator::make($request->all(), [
            'Codigo' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $item = Diagnostico::where([
            'CodigoCIE10' => $request->Codigo,
            'EsActivo' => true,
        ])->first();

        return response()->json(['data' => $item]);
    }


    public function paquetes($request)
    {
        $data = CatalogoPaquete::with(['items'])->get()->append(['Precio', 'Importe']);
        return CatalogoPaqueteResource::collection($data);
    }


}
