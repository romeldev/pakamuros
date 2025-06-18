<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\Models\Configuracion\SubclasificacionDiagnostico;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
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
use Modules\ConsultaExterna\Models\CuposTemp;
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

        $receta = Receta::find($request->IdRecetaV);
        //dd($receta->Diagnosticos);

        $data['Diagnosticos'] = $receta->Diagnosticos->map(function($item){
                                    return [
                                        'IdDiagnostico' => $item->IdDiagnostico,
                                        'Nombre' => $item->Codigo.' '.$item->Descripcion
                                    ];
                                });
        
        $atencion = Atencion::firstWhere('IdCuentaAtencion',$receta->idCuentaAtencion);
        $atencionCodigosPrestacion = $atencion->ServicioIngreso->CodigosPrestacionales->pluck('FuaCodigoPrestacion')->toArray();
        $aplicaRC24 = count(array_intersect($atencionCodigosPrestacion, ['056', '906', '908'])) > 0;
        if ($aplicaRC24) {

                // Obtengo los productos que no esten en la tabla Rc24
                $detalle = RecetaDetalle::where('idReceta',$request->IdRecetaV)
                                            ->whereHas('producto', function($q){
                                                $q->whereNotIn('Codigo',Rc24::pluck('CodigoCpms')->toArray());
                                            });

                $data['Procedimientos'] = $detalle->get()->map(function($item){
                    return [
                        'IdProducto' => $item->idItem,
                        'IdDiagnostico' => $item->idDiagnostico,
                        'CantidadSolicitada' => $item->CantidadPedida,
                        'Nombre' => $item->Producto->Codigo.' '.$item->Producto->Nombre
                    ];
                });

                // obtengo solo los diagnosticos del detalle
                $diagnosticos = AtencionDiagnostico::where('IdAtencion',$atencion->IdAtencion)
                                ->whereIn('IdDiagnostico',$detalle->distinct()->pluck('idDiagnostico')->toArray())
                                ->get();

                $data['Diagnosticos'] = $diagnosticos->map(function($item){

                            $subClasificacionDx   = $item->subClasificacionDx;
                            // si DX es Definitivo pasa a Repetitivo
                            if(trim($item->subClasificacionDx->Codigo) == 'D'){
                                $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx',$item->IdClasificacionDx)
                                                                ->where('Codigo','R')
                                                                ->first();
                                if($subClasificacion) $subClasificacionDx = $subClasificacion;
                            }
                                return [
                                    'IdDiagnostico' => $item->IdDiagnostico,
                                    'IdSubClasificacionDx' => $subClasificacionDx->IdSubclasificacionDx,
                                    'Nombre' => $item->Diagnostico->Codigo.' '.$item->Diagnostico->Descripcion
                                ];
                            });

        }
        
        /*$paciente = Paciente::find($receta->Atencion->IdPaciente);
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
            $data['Detalle'] = RecetaVinculadaResource::collection($detalle);

        }*/

        return $data;
    }

}
