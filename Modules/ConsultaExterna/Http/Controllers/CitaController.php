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
use Modules\ConsultaExterna\Http\Resources\CuposTempResource;
use Modules\ConsultaExterna\Models\CuposTemp;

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

    public function buscarCuposOcupados(Request $request){ // cargar en la vista de citacupos
        $data = DB::connection('sigh')
                    ->table('CuposTemp')
                    ->where('IdProgramacion',$request->IdProgramacion)
                    ->get();
        return response()->json(['data' => $data]);
    }

    public function listarCuposOcupados(Request $request){ // reporte de cupos ocupados

        $data = CuposTemp::with(['programacion',
                                    'programacion.especialidades',
                                    'programacion.servicios',
                                    'programacion.medico'])
                        ->when($request->Fecha, function($q, $value){
                            $q->where('Fecha',$value);
                        })
                        ->when($request->MedicoId, function($q, $value){
                            $q->whereHas('programacion.medico', function($q) use($value){
                                $q->where('IdMedico',$value);
                            });
                            
                        })
                        ->when($request->EspecialidadId, function($q, $value){
                            $q->whereHas('programacion.especialidades', function($q) use($value){
                                $q->where('IdEspecialidad',$value);
                            });
                        })
                        ->paginate($request->itemsPerPage);

        return CuposTempResource::collection($data);
    }

    public function cupoOcupadoDelete(Request $request){ // eliminar cupo ocupado del reporte

        $cupo = CuposTemp::find($request->id);
        if ($cupo) {
            $cupo->action='cerrar'; // agregamos accion para pasarle al fronted
            DB::connection('sigh')->beginTransaction();
            try {
                $deleted = CuposTemp::find($request->id)->delete();
                event(new CupoEvent($cupo,$request->user()->id, null));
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
            if($this->verificarCruceCita($cupo, $cita)) 
                return response()->json(['message' => 'Ya tiene cita que se cruza con este horario']);

            // que no tenga mas de una cita en el mismo servicio
            if($this->validarCitaUnicaEnElDia($cupo, $cita))
                return response()->json(['message' => 'El paciente ya tiene una cita para el servicio en este día']); 

            $citaActual = Cita::with(['atencion'])->find($cita['IdCita']);
            Auditoria::Agregar( auth()->id(), Auditoria::TRANSFERENCIA, $citaActual->IdCita, 'Citas', deviceName(), $citaActual->toArray());
            event(new CitaEvent(new BuscarCitaResource($citaActual), 'delete'));

            $citaActualizada = $citaActual->updateCitaTransferencia($cupo);
           
            (new AdmisionController())->deleteCupoOcupado($cupo['IdProgramacion'], $cupo['Fecha'], $cupo['HoraInicio'], $cupo['HoraFin'],$request->user()->id);
            event(new CitaEvent(new BuscarCitaResource( $citaActualizada)));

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
            ->where('IdCita','<>',$cita['IdCita'])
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

    public function validarCitaUnicaEnElDia($cupo, $cita)
    {
        $fechaCita = Carbon::parse($cupo['Fecha']);
        $citas = Cita::whereDate('Fecha', $fechaCita->format('Y-m-d'))
            ->where('IdServicio', $cupo['IdServicio'])
            ->where('IdPaciente', $cita['IdPaciente'])
            ->where('IdCita','<>',$cita['IdCita'])
            ->get();

        if($citas->count()>0) {
            return true;
        }
        return false;
    }

    
}
