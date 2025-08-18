<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Jobs\CitaAsignadaJob;
use Modules\ConsultaExterna\Events\CitaEvent;
use Modules\ConsultaExterna\Events\CupoEvent;
use Modules\ConsultaExterna\Http\Requests\AdmisionDestroyRequest;
use Modules\ConsultaExterna\Http\Resources\AdmisionResource;
use Modules\ConsultaExterna\Http\Requests\AdmisionRequest;
use Modules\ConsultaExterna\Http\Requests\RecetaVinculadaRequest;
use Modules\ConsultaExterna\Http\Resources\AdmisionHistorialResource;
use Modules\ConsultaExterna\Http\Resources\BuscarCitaResource;
use Modules\ConsultaExterna\Models\Admision;
use Modules\ConsultaExterna\Models\CuposTemp;
use Modules\Laboratorio\Models\v1\Orden;

class AdmisionController extends Controller
{

    public function store(AdmisionRequest $request)
    {

        DB::connection('sigh')->beginTransaction();
        try {
            $admision = (new Admision())->saveAdmision($request);
            // dd($admision);
            $cita = $admision->Cita->load('Atencion.Cuenta');
            CitaAsignadaJob::dispatch($cita->IdCita);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $cita->IdCita, $cita->getTable(), deviceName(), $cita->toArray() );
            $this->deleteCupoOcupado($admision->Cita->IdProgramacion, $admision->Cita->Fecha, $admision->Cita->HoraInicio, $admision->Cita->HoraFin, $request->user()->id); // elimino el cupoOcupado
            event(new CitaEvent(new BuscarCitaResource($admision->Cita)));
            DB::connection('sigh')->commit();
            if ($admision->servicioIngreso->SincronizaLab) {
                Orden::storeInCita($admision->IdCuentaAtencion, $admision->IdRecetaV, $cita->IdEmpleadoPrueba, $cita->EsPrograma);
            }
            return new AdmisionResource($admision);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Admision $admision)
    {
        return new AdmisionResource($admision);
    }

    public function update(AdmisionRequest $request, Admision $admision)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $admision->saveAdmision($request);
            // return new AdmisionResource($admision);
            DB::connection('sigh')->commit();
            return new AdmisionResource($admision);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AdmisionDestroyRequest $request, Admision $admision)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cita = $admision->Cita->load('Atencion.Cuenta','Atencion.AdmisionDiagnosticos','Atencion.AdmisionProcedimientos', 'Atencion.procedimientos');

            
            // 1. Validación para servicios de Triaje
            if ($admision->servicioIngreso->Triaje == 1) {
                // $tieneTriaje = DB::connection('sigh_externa')
                //     ->table('atencionesCE')
                //     ->where('IdAtencion', $cita->Atencion->IdAtencion)
                //     ->whereNotNull('TriajeFecha')
                //     ->exists();
                $tieneTriaje = AtencionCe::where('IdAtencion', $cita->Atencion->IdAtencion)
                    ->whereNotNull('TriajeFecha')
                    ->exists();
                
                if ($tieneTriaje) {
                    throw new \Exception("No se puede eliminar la admisión porque tiene triaje registrado");
                }
            }
            // 2. Validación para procedimientos en servicios no-Triaje
            else {
                // Considerar el estado de $beforeIdTipoFinanciamiento si es necesario
                $procedimientos = $cita->Atencion->procedimientos;
                
                // Verificar si hay procedimientos ejecutados
                $tieneEjecuciones = $procedimientos->contains('CantidadEjecutada', '>', 0);
                
                // Verificar si hay procedimientos pendientes
                $tieneSolicitados = $procedimientos->contains('CantidadSolicitada', '>', 0);
                // dd($tieneEjecuciones);
                if ($tieneEjecuciones) {
                    throw new \Exception("No se puede eliminar la admisión porque tiene procedimientos ejecutados");
                }
            }

            // 3. Eliminar órdenes de laboratorio asociadas
            if ($admision->servicioIngreso->SincronizaLab) {
                $orden = Orden::where('id_atencion', $admision->IdCuentaAtencion)->first();
                if ($orden) {
                    // Validar estado de la orden antes de anular
                    if ($orden->Estado === 'Completado') {
                        throw new \Exception("No se puede anular órdenes de laboratorio completadas");
                    }
                    $orden->anular();
                }
            }

            // 4. Continuar con eliminación normal
            $data['success'] = $admision->deleteAdmision($request);

            $a = Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $cita->IdCita, $cita->getTable(), deviceName(), $cita->toArray() );

            event(new CitaEvent(new BuscarCitaResource($admision->Cita),'delete'));
            DB::connection('sigh')->commit();
            return response(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function pacienteHistorial(Paciente $paciente)
    {
        $data = Admision::where('IdPaciente', $paciente->IdPaciente)
            ->with('ServicioIngreso')
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            //->orderBy('FechaEgreso', 'desc')
            ->get();

        return AdmisionHistorialResource::collection($data);
    }

    public function eventoCita(Request $request){

        DB::connection('sigh')->beginTransaction();
        $nombreEmpleado = $request->user()->ApellidoPaterno.' '.$request->user()->Nombres;
        try {
            if ($request->action == 'abrir') {
                $existe = CuposTemp::where('IdProgramacion',$request->IdProgramacion)
                                        ->where('Fecha',$request->Fecha)
                                        ->where('HoraInicio',$request->HoraInicio)
                                        ->where('HoraFin',$request->HoraFin)
                                        ->first();
                if ($existe) return response(['message' => false]);

                (new CuposTemp())->saveData($request);
            }else if($request->action == 'cerrar'){
                $this->deleteCupoOcupado($request->IdProgramacion ,$request->Fecha, $request->HoraInicio, $request->HoraFin, userId());
            }
            event(new CupoEvent($request, userId(),$nombreEmpleado));
            DB::connection('sigh')->commit();
            return response(['message' => true]);
        }catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function deleteCupoOcupado($idProgramacion, $fecha, $horaInicio, $horaFin, $idEmpleado){

        $cupo = CuposTemp::where('IdProgramacion', $idProgramacion)
                            ->where('Fecha',$fecha)
                            ->where('HoraInicio',$horaInicio)
                            ->where('HoraFin',$horaFin)
                            ->where('IdEmpleado',$idEmpleado)
                            ->first();

        if($cupo) $cupo->delete();
    }

    public function listarRecetaVinculada(RecetaVinculadaRequest $request){

        try {
            $data = (new Admision())->getRecetaAtencionVinculada($request);
            return  response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
