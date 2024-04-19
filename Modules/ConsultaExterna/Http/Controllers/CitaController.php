<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Cita;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\CitaRequest;
use Modules\ConsultaExterna\Http\Resources\CitaResource;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Events\CupoEvent;
use Modules\ConsultaExterna\Http\Resources\BuscarCitaResource;
use Modules\ConsultaExterna\Http\Resources\CitaShowResource;
use App\SIGH\Models\Common\Atencion;
use Modules\ConsultaExterna\Events\CitaEvent;
use Modules\Programacion\Models\Consultorio;
use App\SIGH\Models\Common\Auditoria;
use Modules\ConsultaExterna\Http\Resources\BuscarCitaTransferResource;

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
                    ->join('Servicios as serv','serv.IdServicio','=','pm.IdServicio')
                    ->join('Medicos as m','m.IdMedico','=','pm.IdMedico')
                    ->join('Empleados as e','e.IdEmpleado','=','m.IdEmpleado')
                    ->join('Empleados as eu','eu.IdEmpleado','=','c.IdEmpleado')
                    ->select('c.Id','pm.IdProgramacion','esp.Nombre as Especialidad','serv.Nombre as Servicio',
                            DB::raw("concat(e.ApellidoPaterno,' ',e.ApellidoMaterno,' ',e.Nombres) as Medico "),
                            DB::raw("concat(eu.ApellidoPaterno,' ',eu.ApellidoMaterno,' ',eu.Nombres) as Empleado "),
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

    public function listarCitaPeriodoServicio(Request $request){
        $citas = Cita::with(['atencionCe'])->where('IdEstadoCita',1)
                    ->whereDate('Fecha','>=',Carbon::today() )
                    ->when($request->buscarTexto,function($q, $value){
                        $q->where(function ($query) use ($value) {
                            $query->whereHas('paciente', function ($q) use ($value) {
                                $q->where('NroDocumento', $value);
                            })->orWhere('IdAtencion', $value);
                        });

                    })->paginate($request->itemsPerPage);

        return BuscarCitaTransferResource::collection($citas);
    }

    public function transferirCita(Request $request){
        
        $cita = $request->cita;
        $cupo = $request->cupo;
        
        if (!$cita['EstadoFecha'] || !$cita['EstadoEspecialidad'] || !$cita['EstadoCodigoServicioRenaes']  
                                    || !$cita['EstadoTiempoPromedioAtencion']  || $cita['FechaEgreso'] || $cita['Triaje']) {
            return response()->json(['message' => 'Cita no cumple con requisitos de Reprogramación']);
        }

        DB::connection('sigh')->beginTransaction();
        try {
            // verificar si transferencia no se cruza con otras citas
            if($this->verificarCruceCita($cupo, $cita)) {
                return response()->json(['message' => 'Ya tiene cita que se cruza con este horario']);
            }

            $citaActual = Cita::with(['atencion'])->find($cita['IdCita']);
            $auditoria = $citaActual->toArray();

            $this->updateCita($citaActual, $cupo);

            $atencion= Atencion::find($cita['IdAtencion']);

            $this->updateAtencion($atencion, $cupo);

            (new AdmisionController())->deleteCupoOcupado($cupo['IdProgramacion'], $cupo['Fecha'], $cupo['HoraInicio'], $cupo['HoraFin'],$request->user()->id);

            $citaActualizada =  Cita::find($cita['IdCita']);

            event(new CitaEvent(new BuscarCitaResource($citaActual), 'delete'));
            event(new CitaEvent(new BuscarCitaResource( $citaActualizada)));

            Auditoria::Agregar( auth()->id(), Auditoria::TRANSFERENCIA, $citaActual->IdCita, 'Citas', deviceName(), $auditoria);

            DB::connection('sigh')->commit();
            return response()->json(['message' => '']);

        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function verificarCruceCita($cupo, $cita){

        $fechaCita = Carbon::parse($cupo['Fecha']);
        $citas = Cita::whereDate('Fecha', $fechaCita->format('Y-m-d'))
            ->where('IdPaciente', $cita['IdPaciente'])
            ->get();

        $fechaInicio = Carbon::parse($cupo['Fecha'].' '.$cupo['HoraInicio']);
        $fechaFin = Carbon::parse($cupo['Fecha'].' '.$cupo['HoraFin']);

        $citasCruce = $citas->filter(function($cita) use ($fechaInicio, $fechaFin) {
            $fechaInicioCita = $cita->FechaInicio;
            $fechaFinCita = $cita->FechaFin;
            return $fechaInicio->between($fechaInicioCita, $fechaFinCita->addMinutes(-1)) || $fechaFin->between($fechaInicioCita->addMinutes(1), $fechaFinCita);
        });

        if($citasCruce->count()>0) {
            return true;
        }
            
        return false;
    }

    public function updateCita($cita, $cupo){
        Cita::find($cita->IdCita)->update([
            'IdProgramacion'=> $cupo['IdProgramacion'],
            'Fecha'         => $cupo['Fecha'],
            'HoraInicio'    => $cupo['HoraInicio'],
            'HoraFin'       => $cupo['HoraFin'],
            'IdMedico'      => $cupo['IdMedico'],
            'IdEspecialidad'=> $cupo['IdEspecialidad'],
            'IdServicio'    => $cupo['IdServicio'],
            'EsCitaAdicional' => 0
        ]);
    }

    public function updateAtencion($atencion, $cupo){
        Atencion::find($atencion->IdAtencion)->update([
            'FechaIngreso'      => $cupo['Fecha'],
            'HoraIngreso'       => $cupo['HoraInicio'],
            'IdMedicoIngreso'   => $cupo['IdMedico'],
            'IdEspecialidad'    => $cupo['IdEspecialidad'],
            'IdServicioIngreso' => $cupo['IdServicio'],

        ]);
    }
}
