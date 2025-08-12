<?php

namespace Modules\His\Http\Controllers;

use App\Models\Authorization\Rol;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\His\Http\Resources\AtencionHisResource;
use Modules\His\Models\HisAtencion;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\His\Http\Requests\AtencionProgramacionRequest;
use Modules\His\Http\Requests\HisAllRequest;
use Modules\His\Http\Requests\HisDestroyRequest;
use Modules\His\Http\Requests\HisProgramacionDestroyRequest;
use Modules\His\Http\Requests\HisRequest;
use Modules\His\Http\Requests\ProgramacionMedicaRequest;
use Modules\His\Http\Resources\ActividadResource;
use Modules\His\Http\Resources\AtencionProgramacionResource;
use Modules\His\Http\Resources\BuscarAtencionResource;
use Modules\His\Http\Resources\DetalleHisResource;
use Modules\His\Http\Resources\HisResource;
use Modules\His\Http\Resources\ProgramacionMedicaResource;
use Modules\His\Models\AtencionHis;
use Modules\His\Models\HisSend;
use Modules\Programacion\Models\ProgramacionMedica;

class HisController extends Controller
{
    public function index(Request $request)
    {   
        if($request->IdProgramacion){

            $programacion = ProgramacionMedica::find($request->IdProgramacion);
            $fecha = $programacion->Fecha->format('Y-m-d');
            $fechaInicio = Carbon::parse($fecha.' '.$programacion->HoraInicio);
            $fechaFin = Carbon::parse($fecha.' '.$programacion->HoraFin);

        }else{

            $fechaInicio = $request->FechaInicio ? Carbon::parse($request->FechaInicio)->setTime(00, 01) : null;
            $fechaFin = $request->FechaFin ? Carbon::parse($request->FechaFin)->setTime(23, 59) : null;

        }
        
        $his = HisAtencion::with(['UsuarioCrea','Atencion.Cita.Programacion.DocHojaHis'])
                                ->when($request->IdTipoServicio, function($q, $value){
                                    $q->whereHas('Servicio', function($query) use($value){
                                        $query->where('IdTipoServicio', $value);
                                    });
                                })
                                ->when($request->IdEspecialidad, function($q, $value){
                                    $q->whereHas('Servicio', function($query) use($value){
                                        $query->where('IdEspecialidad', $value);
                                    });
                                })
                                ->when($request->IdServicio, function($q, $value){
                                    $q->where('IdServicio', $value);
                                })
                                ->when($request->IdMedico, function($q, $value){
                                    $q->where('IdMedico', $value);
                                })
                                ->when($request->IdEstado, function($q, $value){
                                    $q->whereIn('IdEstado', $value);
                                })
                                ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query){
                                    $query->whereHas('Atencion', function($query){
                                        $query->where('IdCuentaAtencion', request()->BuscarTexto);
                                    });
                                })
                                ->when($request->BuscarPor=='NroHistoria' && $request->BuscarTexto, function($query){
                                    $query->where('NroDocumento', request()->BuscarTexto);
                                })
                                ->when($request->BuscarPor=='Paciente' && $request->BuscarTexto, function($query){
                                    $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
                                    return $query->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre) like '%$ApellidosNombres%'");
                                })
                                ->when($request->BuscarPor=='IdCitaMinsa' && $request->BuscarTexto, function($query){
                                    $query->where('IdCitaMinsa', request()->BuscarTexto);
                                })
                                ->when($fechaInicio, function($query) use($fechaInicio){
                                    $query->whereDate('FechaIngreso','>=', $fechaInicio->format('Y-m-d'))
                                    ->whereTime('HoraIngreso','>=', $fechaInicio->format('H:i'));
                                })
                                ->when($fechaFin, function($query) use($fechaFin){
                                    $query->whereDate('FechaIngreso','<=', $fechaFin->format('Y-m-d'))
                                    ->whereTime('HoraIngreso','<=', $fechaFin->format('H:i'));
                                })
                                ->orderBy('FechaIngreso','desc')
                                ->orderBy('HoraIngreso','desc')
                                ->paginate($request->itemsPerPage);

        return HisResource::collection($his);
    }

    public function store(HisRequest $request)
    {   
        DB::beginTransaction();
        try {
            $his = (new HisAtencion())->saveHis($request);
            Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $his->Id, $his->getTable(), deviceName(), $his->load(['Diagnosticos','Procedimientos'])->toArray() );
            DB::commit();
            return new HisResource($his);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e,500);
        }
        
    }

    public function update(HisRequest $request ,HisSend $his)
    {
        DB::beginTransaction();
        try {
            $data = $his->saveHis($request);
            if($request->Accion == HisAtencion::ACCION_ACTUALIZAR){
                $response = (new HisMinsaController)->update($his);
                if(!$response['success']){
                    DB::rollBack();
                    return response()->json($response);
                }
            }
            Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $his->Id, $his->getTable(), deviceName(), $his->load(['Diagnosticos','Procedimientos'])->toArray() );
            DB::commit();
            return new HisResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e,500);
        }
    }


    public function registrar(HisAllRequest $request){

        $data = $request->all();
        DB::beginTransaction();
        try{
            if (!$this->validaAcceso($data['registros'][0]['IdMedico'])) {
                return ['message' => false];
            }
            foreach ($data['registros'] as $data) {
                (new HisAtencion())->saveHis((object)$data);
            }
            DB::commit();
            return ['message' => True];
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
        

    }

    public function validaAcceso($IdMedico){
        
        $rol = hasRol(Rol::ID_ADMINISTRADOR);
        if(!$rol){ // si no es Administrador verifica si le pertenece al medico
            $medico = isMedico();
            if( !$medico || $medico->IdMedico != $IdMedico){
                return false;
            } else return true;
        } else return true;
    }

    public function hisearAtencion(Request $request) //HISEAR POR BLOQUE - PROGRAMACIÓN [DESACTIVADO]
    {  
       
        $request->validate([
            'IdProgramacion' => 'required'
        ]); 
        
        $programacion = ProgramacionMedica::with([
            'AtencionesHis' => function($query){
                $query->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
                    ->whereNotNull('FechaEgreso')
                    ->with([
                        'HisAtencion',
                        'DatosAdicionales.SisFiliacion',
                        'Paciente.DistritoProcedencia.Provincia.Departamento',
                        'Paciente.Etnia',
                        'AtencionDiagnosticos.Diagnostico',
                        'AtencionDiagnosticos.Diagnostico.TipoActividad',
                        'AtencionDiagnosticos.HisLab',
                        'AtencionDiagnosticos.HisLab2',
                        'AtencionDiagnosticos.HisLab3',
                        'AtencionDiagnosticos.SubClasificacionDx',

                        'Procedimientos.Producto',
                        'Procedimientos.Producto.TipoActividad',
                        'Procedimientos.HisLab',
                        'Procedimientos.HisLab2',
                        'Procedimientos.HisLab3',

                        'OtrasActividades.Producto',
                        'OtrasActividades.Producto.TipoActividad',
                        'OtrasActividades.HisLab',
                        'OtrasActividades.HisLab2',
                        'OtrasActividades.HisLab3',
                    ])
                    ->orderBy('FechaIngreso')
                    ->orderBy('HoraIngreso');
                }
            ])->find($request->IdProgramacion);
        
        $atenciones = $programacion->AtencionesHis;

        $atenciones = $atenciones->filter(function ($atencion) {
            return $atencion->HisAtencion->Id === null;
        });

        return AtencionHisResource::collection($atenciones);
    }

    public function atencionesProgramacion(ProgramacionMedica $programacion)
    {  

        $programacion->load([
            'AtencionesHis' => function($query){
                $query->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
                    ->whereNotNull('FechaEgreso')
                    ->with([
                        'HisAtencion',
                        'MedicoIngreso.Empleado',
                        'ServicioIngreso',
                        'Paciente',
                        'Paciente.Etnia',
                    ])
                    ->orderBy('FechaIngreso')
                    ->orderBy('HoraIngreso');
                }
            ]);
        
        $atenciones = $programacion->AtencionesHis;

        return AtencionProgramacionResource::collection($atenciones);
    }

    public function atencion(Request $request){

        $atencion = AtencionHis::where('IdAtencion',$request->idAtencion)
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
                'Paciente.Etnia',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.Diagnostico.ActividadHis',
                'AtencionDiagnosticos.HisLab',
                'AtencionDiagnosticos.HisLab2',
                'AtencionDiagnosticos.HisLab3',
                'AtencionDiagnosticos.SubClasificacionDx',

                'Procedimientos.Producto',
                'Procedimientos.Producto.ActividadHis',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3',

                'OtrasActividades.Producto',
                'OtrasActividades.Producto.ActividadHis',
                'OtrasActividades.HisLab',
                'OtrasActividades.HisLab2',
                'OtrasActividades.HisLab3',
            ])->first();

        return new AtencionHisResource($atencion);
    }

    public function show(HisAtencion $his){

            $his->load([
                'Atencion.Cita.Programacion.DocHojaHis',
                'DistritoProcedencia.Provincia.Departamento',
                'Etnia',
                'Diagnosticos',
                'Procedimientos',
                'Diagnosticos.HisLab',
                'Diagnosticos.HisLab2',
                'Diagnosticos.HisLab3',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3'
            ])->first();

        return new DetalleHisResource($his);
    }

    public function destroy(HisDestroyRequest $request,  HisAtencion $his){

        DB::beginTransaction();
        try{
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $his->IdAtencion, $his->getTable(), deviceName(), new DetalleHisResource($his));
            $his->delete();
            DB::commit();
            return ['success' => True, 'message' => 'Registro eliminado!!'];
            
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function generaHojaHis(ProgramacionMedica $programacion){

        DB::beginTransaction();
        try{
            $programacion->saveReporteHojaHis();
            DB::commit();
            return ['success' => True, 'message' => 'Registro generado!!'];
            
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /*public function destroyProgramacion(HisProgramacionDestroyRequest $request,  ProgramacionMedica $programacion){

        DB::beginTransaction();
        try{
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $programacion->IdProgramacion, 'HisAtenciones', deviceName(), DetalleHisResource::collection($programacion->HisAtenciones));
            $programacion->HisAtenciones()->delete();
            DB::commit();
            return ['success' => True, 'message' => 'Programacion His eliminada'];
            
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }*/

    public function searchProcedimiento(Request $request){
        $data = CatalogoServicio::where('CodigoHis','<>', null)
                                    //->where('EsCPT', 1)
                                    ->where('idEstado',1)
                                    ->where(function ($q) use ($request) {
                                        $q->where('Nombre', 'like', "%{$request->search}%")
                                        ->orWhere('Codigo','like', "%{$request->search}%");
                                    })
                                    ->orderBy('Nombre')
                                    ->paginate($request->itemsPerPage ?? 10);

        return ActividadResource::collection($data);
    }

    public function buildData(Request $request){
        $his = new HisAtencion([
            'IdAtencion' => $request->IdAtencion,
        ]);
        $his->build();

        return new DetalleHisResource($his);
    }


    public function buscarAtenciones(Request $request){

        $data = Atencion::with([
            'ServicioIngreso',
            'Paciente',
            'HisAtencion',
        ])
        ->when($request->IdCuenta, function($q) use($request) {
            return $q->where('IdCuentaAtencion', $request->IdCuenta);
        })
        ->when($request->IdServicio, function($q) use($request) {
            return $q->where('IdServicioIngreso', $request->IdServicio);
        })
        ->when($request->FechaAtencion, function($q) use($request) {
            return $q->whereDate('FechaIngreso', $request->FechaAtencion);
        })
        ->whereNotNull('FechaEgreso')
        ->where('idEstadoAtencion','<>', EstadoAtencion::ANULADO)
        ->where('IdTipoServicio',TipoServicio::CONSULTA_EXTERNA)
        ->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return BuscarAtencionResource::collection($data);
    }

    public function getProgramacionMedico(ProgramacionMedicaRequest $request){
       
        $data = ProgramacionMedica::with('Servicios','DocHojaHis')
                                    ->where('IdMedico', $request->IdMedico)
                                    ->whereDate('Fecha', $request->Fecha)
                                    ->get();
        
        return ProgramacionMedicaResource::collection($data);
    }

}
