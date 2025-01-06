<?php

namespace Modules\His\Http\Controllers;

use App\Models\Authorization\Rol;
use App\Services\ServicioHisMinsa;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\His\Http\Resources\AtencionHisResource;
use Modules\His\Models\HisAtencion;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\His\Http\Requests\HisDestroyRequest;
use Modules\His\Http\Requests\HisRequest;
use Modules\His\Http\Requests\HisSendRequest;
use Modules\His\Http\Resources\ActividadResource;
use Modules\His\Http\Resources\BuscarAtencionResource;
use Modules\His\Http\Resources\DetalleHisResource;
use Modules\His\Http\Resources\HisResource;
use Modules\His\Models\HisSend;

class HisController extends Controller
{
    public function index(Request $request)
    {   
        $fechaInicio = $request->FechaInicio ? Carbon::create($request->FechaInicio) : null;
        $fechaFin = $request->FechaFin ? Carbon::create($request->FechaFin) : null;

        if($fechaInicio && $fechaInicio->format('H:i') === '00:00') $fechaInicio->setTime(00, 01);
        if($fechaFin && $fechaFin->format('H:i') === '00:00') $fechaFin->setTime(23, 59);
        
        $his = HisAtencion::with(['usuarioCrea'])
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
                                    $query->whereDate('FechaIngreso','>=', $fechaInicio)
                                    ->whereTime('HoraIngreso','>=', $fechaInicio->format('H:i'));
                                })
                                ->when($fechaFin, function($query) use($fechaFin){
                                    $query->whereDate('FechaIngreso','<=', $fechaFin)
                                    ->whereTime('HoraIngreso','<=', $fechaFin->format('H:i'));
                                })
                                //->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
                                ->orderBy('FechaIngreso','desc')
                                ->orderBy('HoraIngreso','desc')
                                ->paginate($request->itemsPerPage);

        return HisResource::collection($his);
    }

    public function store(HisRequest $request)
    {   
        DB::beginTransaction();
        try {
            $data = (new HisAtencion())->saveHis($request);
            DB::commit();
            return new HisResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e,500);
        }
        
    }

    public function update(HisRequest $request ,HisAtencion $his)
    {
        DB::beginTransaction();
        try {
            $a = Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $his->Id, $his->getTable(), deviceName(), $his->load(['Diagnosticos','Procedimientos'])->toArray() );
            $data = $his->saveHis($request);
            DB::commit();
            return new HisResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e,500);
        }
    }


    public function registrar(Request $request){

        $data = $request->all();
        DB::beginTransaction();
        try{
            if (!$this->validaAcceso($request[0]['IdMedicoIngreso'])) {
                return ['message' => false];
            }
            foreach ($data as $data) {
                (new HisAtencion())->saveHis($data, true);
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

    public function hisearAtencion(Request $request)
    {  
       
        $request->validate([
            'IdMedico' => 'required',
            'IdServicio' => 'required'
        ]); 
        
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico; // Empleado: 1963

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $atenciones = Atencion::with(['HisAtencion'])->where('Atenciones.IdServicioIngreso', $IdServicio)
            ->where('Atenciones.idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->whereNotNull('Atenciones.FechaEgreso')
            ->where('Atenciones.IdMedicoIngreso', $IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, Atenciones.FechaIngreso, 23), ' ', Atenciones.HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                //'FuenteFinanciamiento',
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
            ->orderBy('Atenciones.FechaIngreso')
            ->orderBy('Atenciones.HoraIngreso')
            ->get();

            $atenciones = $atenciones->filter(function ($atencion) {
                return $atencion->HisAtencion->Id === null;
            });

        return AtencionHisResource::collection($atenciones);
    }

    public function atencion(Request $request){

        $atencion = Atencion::where('IdAtencion',$request->idAtencion)
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
                'Paciente.Etnia',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.HisLab',
                'AtencionDiagnosticos.HisLab2',
                'AtencionDiagnosticos.HisLab3',
                'AtencionDiagnosticos.SubClasificacionDx',

                'Procedimientos.Producto',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3',

                'OtrasActividades.Producto',
                'OtrasActividades.HisLab',
                'OtrasActividades.HisLab2',
                'OtrasActividades.HisLab3',
            ])->first();

        return new AtencionHisResource($atencion);
    }

    public function show(HisAtencion $his){

            $his->load([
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
            /*if (!$this->validaAcceso($his->IdMedico)) {
                return ['message' => false];
            }*/

            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $his->IdAtencion, $his->getTable(), deviceName(), new DetalleHisResource($his));
            $his->delete();
            DB::commit();
            return ['success' => True, 'message' => 'Registro eliminado!!'];
            
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function reporteHis(Request $request)
    {   

        $incuyeTriaje   = $request->Triaje == 'true' ? true : false;
        
        $turno = $request->Turno == 'M' ? 'MAÑANA' : 'TARDE';
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico; // Empleado: 1963

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $params = Parametro::where('Tipo', 'DATOS_GENERALES')->get();

        $servicio = Servicio::find($IdServicio);

        $medico = Medico::find($IdMedico);

        $query = HisAtencion::where('IdServicio', $IdServicio)
            ->where('IdMedico', $IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                'DistritoProcedencia.Provincia.Departamento',
                'Etnia',
                //'Fiananciador',
                'Diagnosticos',
                'Procedimientos',
                'Diagnosticos.HisLab',
                'Diagnosticos.HisLab2',
                'Diagnosticos.HisLab3',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3'
            ])
            ->orderBy('FechaIngreso');

        $hisAtenciones = $query->get();
        $view = view('his::reports.his.index', compact('hisAtenciones', 'params', 'servicio', 'medico', 'turno', 'fechaInicio', 'fechaFin','incuyeTriaje'));
         

        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
        $pdf->loadHTML($view);
        return $pdf->stream("HIS.pdf");
        //return $view;
    }

    public function actividades(Request $request){
        $data = CatalogoServicio::where('IdTipoActividad','<>', null)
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

    public function send(HisSendRequest $request, HisSend $his){
        try {
            //$periodo = ServicioHisMinsa::consultarPeriodo($his->FechaIngreso->format('Ymd'));
            //if($periodo['message'] == '1'){
                $trama = $his->sendHis();
                $resp = ServicioHisMinsa::actualizarPaquete($trama);
                $response = $his->saveResponse($resp, $trama);  
                return response()->json($response);
            /*}else if($periodo['message'] == '0'){
                return response()->json(['estado' => 'ERROR', 'message' => 'Periodo no esta habilitado']);
            }*/
            
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function listarPeriodos(){
        try {
            $data = ServicioHisMinsa::listarPeriodos();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(),500);
        }
    }

    public function consultarPeriodo(Request $request){
        $request->validate([
            'Fecha' => 'required|date'
        ]);

        try {
            $fecha = Carbon::create($request->Fecha);
            $data = ServicioHisMinsa::consultarPeriodo($fecha->format('Ymd'));
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(),500);
        }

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

}
