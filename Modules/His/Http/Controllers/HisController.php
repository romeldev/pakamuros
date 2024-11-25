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
use Modules\His\Http\Requests\HisRequest;
use Modules\His\Http\Resources\ActividadResource;
use Modules\His\Http\Resources\DetalleHisResource;
use Modules\His\Http\Resources\HisResource;
use Modules\His\Models\HisEstado;
use Modules\His\Models\HisSend;

class HisController extends Controller
{
    public function index(Request $request)
    {   
        $request->validate([
            //'IdMedico' => 'required',
            //'IdServicio' => 'required'
        ]);

        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico;

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $his = HisAtencion::with(['usuarioCrea'])
                                ->when($request->IdServicio, function($q, $value){
                                    $q->where('IdServicio', $value);
                                })
                                ->when($request->IdMedico, function($q, $value){
                                    $q->where('IdMedico', $value);
                                })
                                ->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
                                ->paginate($request->itemsPerPage);

        return HisResource::collection($his);
    }

    public function store(Request $request)
    {   //dd($request->all());
        DB::beginTransaction();
        try {
            $data = (new HisAtencion())->saveHis($request);
            DB::commit();
            //return new OtraActividadResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e,500);
        }
        
    }

    public function update(HisRequest $request ,HisAtencion $his)
    {
        DB::beginTransaction();
        try {
            //dd($his);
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
            /*->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                        ->from('HisAtenciones')
                        ->whereColumn('IdAtencion', 'Atenciones.IdAtencion');
            })*/
            //->doesntHave('HisAtencion')
            ->where('Atenciones.idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->whereNotNull('Atenciones.FechaEgreso')
            ->where('Atenciones.IdMedicoIngreso', $IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, Atenciones.FechaIngreso, 23), ' ', Atenciones.HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
                'Paciente.Etnia',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.HisLab',
                'AtencionDiagnosticos.HisLab2',
                'AtencionDiagnosticos.HisLab3',
                'AtencionDiagnosticos.SubClasificacionDx',

                'Procedimientos',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3',

                'OtrasActividades.Producto',
                'OtrasActividades.HisLab',
                'OtrasActividades.HisLab2',
                'OtrasActividades.HisLab3',
            ])
            ->orderBy('Atenciones.FechaIngreso')->get();

            $atenciones = $atenciones->filter(function ($atencion) {
                return $atencion->HisAtencion === null;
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

    public function destroy(HisAtencion $his){

        DB::beginTransaction();
        try{
            if (!$this->validaAcceso($his->IdMedico)) {
                return ['message' => false];
            }
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $his->IdAtencion, $his->getTable(), deviceName(), new DetalleHisResource($his));
            $his->delete();
            DB::commit();
            return ['message' => True];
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
        $data = CatalogoServicio::where('EsCPT', 1)
                                    ->where('idEstado',1)
                                    ->where(function ($q) use ($request) {
                                        $q->where('Nombre', 'like', "%{$request->search}%")
                                        ->orWhere('Codigo','like', "%{$request->search}%");
                                    })
                                    ->orderBy('Nombre')
                                    ->paginate($request->itemsPerPage ?? 10);

        return ActividadResource::collection($data);
    }

    public function send(HisSend $his){
        try {
            $trama = $his->sendHis();
            
            $resp = ServicioHisMinsa::enviarTrama($trama);
            $resp['trama'] = $trama;
            if($resp['estado'] == 'OK'){
                $his->IdCitaMinsa = $resp['idCita'];
                $his->IdEstado = HisEstado::ENVIADO;
                $his->save();
                $resp['His'] = new HisResource($his);
            }
            return response()->json($resp);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
