<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalle;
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
use Modules\ConsultaExterna\Http\Resources\RecetaVinculadaResource;
use Modules\ConsultaExterna\Models\Admision;
use Modules\ConsultaExterna\Models\AdmisionProcedimiento;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\SISPRO\Models\Rc\Rc24;

class AdmisionController extends Controller
{

    public function store(AdmisionRequest $request)
    {

        DB::connection('sigh')->beginTransaction();
        try {
            $admision = (new Admision())->saveAdmision($request);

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
            $cita = $admision->Cita->load('Atencion.Cuenta','Atencion.AdmisionDiagnosticos','Atencion.AdmisionProcedimientos');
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

        $nombreEmpleado = $request->user()->ApellidoPaterno.' '.$request->user()->Nombres;
        $data = $request->formData;
        try {
            if ($data['action']=='abrir') {
                $existe = DB::connection('sigh')->table('CuposTemp')
                                        ->where('IdProgramacion',$data['IdProgramacion'])
                                        ->where('Fecha',$data['Fecha'])
                                        ->where('HoraInicio',$data['HoraInicio'])
                                        ->where('HoraFin',$data['HoraFin'])
                                        ->first();
                if ($existe) {
                    return response(['message' => false]);
                }

                DB::connection('sigh')->table('CuposTemp')->insert([
                    'IdProgramacion'    => $data['IdProgramacion'],
                    'Fecha'             => $data['Fecha'],
                    'HoraInicio'        => $data['HoraInicio'],
                    'HoraFin'           => $data['HoraFin'],
                    'IdEmpleado'        => $request->user()->id,
                    'NombreEmpleado'    => $nombreEmpleado,
                    'FechaRegistro'    => now()->format('Y-m-d'),
                    'HoraRegistro'     => now()->format('H:i'),
                ]);

            }else if($data['action']=='cerrar'){
                $this->deleteCupoOcupado($data['IdProgramacion'],$data['Fecha'],$data['HoraInicio'],$data['HoraFin'],$request->user()->id);
            }
            event(new CupoEvent($data,$request->user()->id,$nombreEmpleado));
            DB::connection('sigh')->commit();
            return response(['message' => true]);
        }catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function deleteCupoOcupado($idProgramacion, $fecha, $horaInicio, $horaFin, $idEmpleado){
        return DB::connection('sigh')->table('CuposTemp')
                                    ->where('IdProgramacion', $idProgramacion)
                                    ->where('Fecha',$fecha)
                                    ->where('HoraInicio',$horaInicio)
                                    ->where('HoraFin',$horaFin)
                                    ->where('IdEmpleado',$idEmpleado)
                                    ->delete();
    }

    public function listarRecetaVinculada(RecetaVinculadaRequest $request){

        $receta = Receta::find($request->IdRecetaV);
        $paciente = Paciente::find($receta->Atencion->IdPaciente);
        $data['Paciente'] = $paciente->NombreCompleto;
        $data['Cuenta'] = $receta->idCuentaAtencion;

        if($request->action =='ver'){

            $detalle = AdmisionProcedimiento::where('IdAtencion',$request->IdAtencion)->get();
            $data['Detalle'] = RecetaVinculadaResource::collection($detalle);

        }else {
            $atencion = Atencion::firstWhere('IdCuentaAtencion',$receta->idCuentaAtencion);
            $atencionCodigosPrestacion = $atencion->ServicioIngreso->CodigosPrestacionales->pluck('FuaCodigoPrestacion')->toArray();
            $aplicaRC24 = count(array_intersect($atencionCodigosPrestacion, ['056', '906', '908'])) > 0;
            if ($aplicaRC24) {

                 // Obtengo los productos que no esten en la tabla Rc24
                 $detalle = RecetaDetalle::where('idReceta',$request->IdRecetaV)
                 ->whereHas('producto', function($q){
                     $q->whereNotIn('Codigo',Rc24::pluck('CodigoCpms')->toArray());
                 })->get();
                 
            } else $detalle = [];
            //$detalle = RecetaDetalle::where('idReceta',$request->IdRecetaV)->get();
            $data['Detalle'] = RecetaVinculadaResource::collection($detalle);
           
        }

        return $data;
    }

}
