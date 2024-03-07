<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Cita;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\CitaRequest;
use Modules\ConsultaExterna\Http\Resources\CitaResource;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Events\CupoEvent;
use Modules\ConsultaExterna\Http\Resources\BuscarCitaResource;
use Modules\ConsultaExterna\Http\Resources\CitaShowResource;

class CitaController extends Controller
{
    public function store(CitaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cita = (new Cita())->saveData($request);
            // return new CitaShowResource($cita);
            DB::connection('sigh')->commit();
            return new CitaShowResource($cita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Cita $cita)
    {
        return new CitaShowResource($cita);
    }

    public function update(CitaRequest $request, Cita $cita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cita->saveData($request);
            // return new CitaResource($cita);
            DB::connection('sigh')->commit();
            return new CitaResource($cita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Cita $cita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $cita->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscar(Request $request)
    {
        $data = Cita::where('IdProgramacion', $request->IdProgramacion)
            ->with(['Paciente', 'Atencion.TipoFinanciamiento', 'Atencion.Cuenta' => function ($query) {
                $query->with(['UsuarioCrea']);
            }])
            ->orderBy('HoraInicio', 'ASC')
            ->get();


        return BuscarCitaResource::collection($data);
    }

    public function buscarCuposOcupados(Request $request){
        $data = DB::connection('sigh')
                    ->table('CuposTemp')
                    ->where('IdProgramacion',$request->IdProgramacion)
                    ->get();
        return response()->json(['data' => $data]);
    }

    public function listarCuposOcupados(Request $request){
        $data = DB::connection('sigh')
                    ->table('CuposTemp as c')
                    ->join('ProgramacionMedica as pm','pm.IdProgramacion','=','c.IdProgramacion')
                    ->join('Especialidades as esp','esp.IdEspecialidad','=','pm.IdEspecialidad')
                    ->join('Medicos as m','m.IdMedico','=','pm.IdMedico')
                    ->join('Empleados as e','e.IdEmpleado','=','m.IdEmpleado')
                    ->join('Empleados as eu','eu.IdEmpleado','=','c.IdEmpleado')
                    ->select('c.Id','pm.IdProgramacion','esp.Nombre as Especialidad',
                            DB::raw("concat(e.ApellidoPaterno,' ',e.ApellidoMaterno,' ',e.Nombres) as medico "),
                            DB::raw("concat(eu.ApellidoPaterno,' ',eu.ApellidoMaterno,' ',eu.Nombres) as empleado "),
                            'c.Fecha','c.HoraInicio','c.HoraFin','c.FechaRegistro','c.HoraRegistro')
                    ->when($request->Fecha, function($q, $value){
                        $q->where('c.Fecha',$value);
                    })
                    ->when($request->MedicoId, function($q, $value){
                        $q->where('pm.IdMedico',$value);
                    })
                    ->when($request->EspecialidadId, function($q, $value){
                        $q->where('pm.IdEspecialidad',$value);
                    })
                    ->paginate($request->itemsPerPage);
        
        return response()->json(['data' => $data]);
    }

    public function cupoOcupadoDelete(Request $request){
        $result = DB::connection('sigh')->table('CuposTemp')
                                        ->where('id',$request->id)->first();
        if ($result) {
            $data = $result;
            $data->action='cerrar';
            DB::connection('sigh')->beginTransaction();
            try {
                $deleted = DB::connection('sigh')->table('CuposTemp')
                                                ->where('id',$request->id)
                                                ->delete();
                event(new CupoEvent($data,$request->user()->id, null));
                DB::connection('sigh')->commit();
                return response()->json(['data' => $deleted]);
            } catch (\Exception $e) {
                DB::connection('sigh')->rollBack();
                return response()->json($e->getMessage(), 500);
            }
    
        }                                
        
    }
}
