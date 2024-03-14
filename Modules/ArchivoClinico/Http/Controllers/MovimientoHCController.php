<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Empleado;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Http\Resources\MovimientoHCResource;
use Modules\ArchivoClinico\Models\MovimientoHistoria;
use App\Models\Paciente;
use App\Models\Parametros;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\HistoriaSolicitada;
use Modules\ArchivoClinico\Http\Resources\DevolucionHCResource;
use Modules\ArchivoClinico\Http\Resources\HistoriaMovimientoResource;
use Modules\ArchivoClinico\Http\Resources\HistoriaSolicitadaResource;

class MovimientoHCController extends Controller
{
    use ValidatesRequests;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {       
        $data = MovimientoHistoria::with(['paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroHistoriaClinica', 
                                            'origen:IdServicio,Nombre', 
                                            'destino:IdServicio,Nombre', 
                                            'motivo',
                                            'cita:IdAtencion,IdCita,Fecha,HoraInicio,HoraSolicitud,FechaSolicitud',
                                            'atencion:IdAtencion,IdFormaPago',
                                            'atencion.formaPago:IdTipoFinanciamiento,Descripcion,GeneraPago',
                                            'empleadoArchivo:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoTransporte:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoRecepcion:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres'
                                            ])
                                    ->when($request->nroHistoria, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroHistoriaClinica','=', $value);
                                        });
                                    })
                                    ->when($request->apellidoPaterno, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('ApellidoPaterno','like', "$value%");
                                        });
                                    })
                                    ->when($request->apellidoMaterno, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('ApellidoMaterno','like', "$value%");
                                        });
                                    })
                                    ->when($request->primerNombre, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('PrimerNombre','like', "%$value%");
                                        });
                                    })
                                    ->when(($request->desde || $request->hasta), function($q) use ($request) {
                                        if ($request->desde && $request->hasta) {
                                            $q->whereDate('FechaMovimiento', '>=', $request->desde)
                                            ->whereDate('FechaMovimiento', '<=', $request->hasta);
                                        }else if($request->desde){
                                            $q->whereDate('FechaMovimiento', '>=', $request->desde);
                                        }else $q->whereDate('FechaMovimiento', '<=', $request->hasta);
                                        
                                    })
                                    ->orderByDesc('IdMovimiento')->paginate($request->itemsPerPage);

       return MovimientoHCResource::collection($data);
    }

    public function listCitasAsignadasFilter(Request $request){
        $this->validate($request, [
            'IdMotivo' => 'required',
            'fecha' => 'required',
            'servicio_destino'=> $request->hc != null ? 'nullable' : 'required'
        ]);

        //$data2 = HistoriaSolicitada::

        $tipoMotivoServicio = [
            1 =>  1, //CE
            2 =>  3, // HOSPI
            3 =>  2// EMER
        ];
        $tipoServicio = $tipoMotivoServicio[intval($request->IdMotivo)];

        $data = HistoriaSolicitada::with(['atencion:IdAtencion,IdCuentaAtencion,IdFormaPago,idFuenteFinanciamiento',
                                    'servicio:IdServicio,Nombre',
                                    'atencion.cuenta:IdCuentaAtencion',
                                    'atencion.ordenesServicio:IdOrden,IdCuentaAtencion,IdEstadoFacturacion',
                                    'paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,NroHistoriaClinica',
                                    'ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino,FechaMovimiento',
                                    'ultimoMovimiento.destino:IdServicio,Nombre',
                                    'atencion.tipoFinanciamiento:IdTipoFinanciamiento,Descripcion,GeneraPago'])
                                    ->whereHas('atencion', function($q) use($tipoServicio){
                                            $q->where('IdTipoServicio',$tipoServicio);
                                    })
                                    ->when($request->hc, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroHistoriaClinica','=', $value);
                                        });
                                    })
                                    ->when($request->fecha, function($q) use($request){
                                        if ($request->operadorFiltro) {
                                            if ($request->operadorFiltro == 'entre') {
                                                $q->whereDate('FechaRequerida', '>=', $request->fecha)
                                                    ->whereDate('FechaRequerida', '<=', $request->fecha_hasta ? $request->fecha_hasta : $request->fecha );
                                            }else {
                                                $q->whereDate('FechaRequerida',$request->operadorFiltro,$request->fecha);
                                            }
                                        }else{
                                            $q->whereDate('FechaRequerida','=',$request->fecha);
                                        }
                                        
                                    })
                                    ->when($request->servicio_destino, function($q, $value){
                                        $q->where('IdServicio','=', $value);
                                    })
                                    ->when($request->turno != 'X', function($q)use ($request){
                                        if($request->turno == 'M'){
                                            $q->whereTime('HoraRequerida', '<=', '12:59:00');
                                        }else{
                                            $q->whereTime('HoraRequerida', '>=', '13:00:00');
                                        }
                                    })
                                    ->orderBy('FechaRequerida')
                                    ->orderBy('HoraRequerida')
                                    ->get();                        
        return HistoriaSolicitadaResource::collection($data);
    }

    /*public function listHospitalizacionFilter( Request $request){
        $this->validate($request, [
            'IdMotivo' => 'required',
            'fecha' => 'required',
            'servicio_destino'=> $request->hc != null ? 'nullable' : 'required'
        ]);

        $tipoMotivoServicio = [
            1 =>  1, //CE
            2 =>  3, // HOSPI
            3 =>  2// EMER
        ];
        $tipoServicio = $tipoMotivoServicio[intval($request->IdMotivo)];

        $data  = Atencion::with(['servicioIngreso:IdServicio,Nombre',
                                'paciente:IdPaciente,NroHistoriaClinica,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre',
                                'formaPago:IdTipoFinanciamiento,Descripcion,GeneraPago',
                                'ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino,FechaMovimiento',
                                'ultimoMovimiento.destino:IdServicio,Nombre',
                                'facturacionCuentasAtencion:IdCuentaAtencion,IdEstado'
                                ])
                                ->where('IdTipoServicio','=',$tipoServicio)
                                //->whereDate('FechaIngreso','>=','2024-01-01')
                                ->when($request->hc, function($q, $value){
                                    $q->whereHas('paciente', function ($q) use ($value) {
                                        $q->where('NroHistoriaClinica','=', $value);
                                    });
                                })
                                ->when($request->servicio_destino, function($q, $value){
                                    $q->where('IdServicioIngreso','=', $value);
                                })
                                ->when(!$request->hc, function ($q) use ($request) {
                                    $q->when($request->fecha, function ($q) use ($request) {
                                        if ($request->operadorFiltro) {
                                            if ($request->operadorFiltro == 'entre') {
                                                $q->whereDate('FechaIngreso', '>=', $request->fecha)
                                                    ->whereDate('FechaIngreso', '<=', $request->fecha_hasta ? $request->fecha_hasta : $request->fecha);
                                            } else {
                                                $q->whereDate('FechaIngreso', $request->operadorFiltro, $request->fecha);
                                            }
                                        } else {
                                            $q->whereDate('FechaIngreso', '=', $request->fecha);
                                        }
                                    })
                                    ->when($request->turno != 'X', function($q)use ($request){
                                        if($request->turno == 'M'){
                                            $q->whereTime('HoraIngreso', '<=', '12:59:00');
                                        }else{
                                            $q->whereTime('HoraIngreso', '>=', '13:00:00');
                                        }
                                    });
                                })
                                ->get();

        return AtencionHospResource::collection($data);

    }*/

    public function listEmpleadoFilter(Request $request){
        $data = trim($request->data);
        return  Empleado::when($data, function($q, $value){
                        $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]);           
                })->displaySelectHc();   
    }

    public function hcLast(Request $request){
        $data = Paciente::selectRaw('IdPaciente,NroHistoriaClinica hc, CONCAT(ApellidoPaterno, \' \', ApellidoMaterno, \' \', PrimerNombre) as pacienteNombre')
                                ->with(['ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino',
                                'ultimoMovimiento.destino:IdServicio,Nombre'])
                                ->where('NroHistoriaClinica', '=', $request->hc)->get();
       return response()->json($data);
    }

    public function devolucionHc(Request $request){

        $this->validate($request, [
            'IdMotivo' => 'required',
            'fecha' => 'required',
            'servicio_destino'=> $request->hc != null ? 'nullable' : 'required'
        ]);

        $data = MovimientoHistoria::with(['paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroHistoriaClinica', 
                                            'origen:IdServicio,Nombre',
                                            //'ultimoMovimiento', 
                                            'destino:IdServicio,Nombre',
                                            'empleadoArchivo:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoTransporte:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoRecepcion:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres'
                                            ])
                                    ->when($request->hc, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroHistoriaClinica','=', $value);
                                        })->latest('IdMovimiento')->limit(1);
                                    })
                                    ->when(!$request->hc, function($q) use ($request){
                                        $q->when($request->servicio_destino, function($q, $value){
                                            $q->where('IdServicioDestino','=', $value);
                                        })
                                        ->when($request->fecha, function($q) use($request){
                                            if ($request->operadorFiltro) {
                                                if ($request->operadorFiltro == 'entre') {
                                                    $q->whereDate('FechaMovimiento', '>=', $request->fecha);
                                                    $q->whereDate('FechaMovimiento', '<=', $request->fecha_hasta ? $request->fecha_hasta : $request->fecha );
                                                }else {
                                                    $q->whereDate('FechaMovimiento',$request->operadorFiltro,$request->fecha);
                                                }
                                            }else{
                                                $q->whereDate('FechaMovimiento','=',$request->fecha);
                                            }
                                            
                                        })
                                        ->when($request->turno != 'X', function($q)use ($request){
                                            if($request->turno == 'M'){
                                                $q->whereTime('FechaMovimiento', '<=', '12:59:00');
                                            }else{
                                                $q->whereTime('FechaMovimiento', '>=', '13:00:00');
                                            }
                                        });

                                    })                            
                                    ->get();
        
        return DevolucionHCResource::collection($data);
    }

    public function movimientoGenerico(Request $request){
        $this->validate($request, [
            'hc'                => 'required',
            'servicio_destino'  => 'required'
        ]);
        $data = Paciente::with(['ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino',
                                'ultimoMovimiento.destino:IdServicio,Nombre'])
                                ->where('NroHistoriaClinica', '=', $request->hc)->get();
        return HistoriaMovimientoResource::collection($data);
    }


    public function store(Request $request)
    {   
        $formData = $request->input('formData');
        $generaHistoriaSolicitada = array(4,5,6,8,10);
        $idMotivo = intval($formData['IdMotivo']);
        DB::connection('sigh')->beginTransaction();
        
        try {
            $grupoMovimiento = $this->parametroGrupoMovimiento();
            $cant = 0;
            $historiaSolicitada = null;
            foreach ($request->input('elementos') as $data) {
                if(in_array($idMotivo, $generaHistoriaSolicitada)) $historiaSolicitada = $this->historiaSolicitadaAgregar($formData, $data);
                $movimiento = MovimientoHistoria::create([
                    'IdPaciente' => $data['paciente_id'],
                    'FechaMovimiento'=> Carbon::now(),
                    'IdMotivo'  => $formData['IdMotivo'],
                    'Observacion' => isset($data['observacionItem']) ? $data['observacionItem'] :  $formData['Observacion'],
                    'IdServicioOrigen' => isset($data['ultimoMovimiento']) ? $data['ultimoMovimiento']['IdServicioDestino'] : 48, //si no tiene ultimo movimiento se asigna archivo
                    'IdServicioDestino' => $data['servicio_id'],
                    'IdEmpleadoArchivo' => auth()->user()->IdEmpleado,
                    'IdEmpleadoTransporte' => $formData['IdEmpleadoTransporte'],
                    'IdEmpleadoRecepcion' => $formData['IdEmpleadoRecepcion'],
                    'IdGrupoMovimiento' => $grupoMovimiento,
                    'IdAtencion' => isset($data['atencion_id']) ? $data['atencion_id'] : null,

                ]);
                
                if($idMotivo != 7 && $idMotivo != 9){ // transferencia entre servicios y devolucion de archivo no registra historia solicitada
                    $idHistoriaSolicitud = $historiaSolicitada ?  $historiaSolicitada['IdHistoriaSolicitada'] : $data['idHistoriaSolicitada'];
                    HistoriaSolicitada::find($idHistoriaSolicitud)->update([
                        'IdMovimiento' => $movimiento->IdMovimiento,
                    ]);
                }
                    
                Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $movimiento->IdMovimiento, $movimiento->getTable(), deviceName(), $movimiento->toArray() );
                $cant++;
            }

            DB::connection('sigh')->commit();
            return response()->json(['message'=>true , 'cant'=> $cant]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
    }


    public function update(Request $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {

            $movimiento = MovimientoHistoria::find($request->IdMovimiento);
            MovimientoHistoria::find($request->IdMovimiento)->update([
                'IdEmpleadoTransporte'  => $request->IdEmpleadoTransporte,
                'IdEmpleadoRecepcion'   => $request->IdEmpleadoRecepcion,
                'Observacion'           => $request->Observacion,
            ]);
            Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $movimiento->IdMovimiento, $movimiento->getTable(), deviceName(), $movimiento->toArray() );
            DB::connection('sigh')->commit();
            return response()->json(['message'=>true , 'data'=> $request->all()]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }

    }


    public function destroy(Request $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {

            HistoriaSolicitada::where('IdMovimiento',$request->IdMovimiento)
                                ->update([
                                    'IdMovimiento' => null
                                ]);

            $movimiento = MovimientoHistoria::find($request->IdMovimiento);
            $deleted = MovimientoHistoria::find($request->IdMovimiento)->delete();
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $movimiento->IdMovimiento, $movimiento->getTable(), deviceName(), $movimiento->toArray());                    
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function parametroGrupoMovimiento(){
        $parametro = Parametros::where('Tipo','Correlativo')
                    ->where('Codigo','AGRUP_MOV_HC')
                    ->first();

        $grupoMovimiento = $parametro->ValorInt +1;
        DB::connection('sigh')->table('Parametros')
                            ->where('IdParametro',$parametro->IdParametro)
                            ->update(['ValorInt' => $grupoMovimiento]);
        
        return $grupoMovimiento;
    }

    public function historiaSolicitadaAgregar($formData, $historia){

        $fecha = Carbon::now();
        $hora = Carbon::now()->format('H:i');
        return HistoriaSolicitada::create([
            'IdMotivo'          => $formData['IdMotivo'],
            'HoraRequerida'     => $hora,
            'FechaRequerida'    => $fecha,
            'HoraSolicitud'     => $hora,
            'FechaSolicitud'    => $fecha,
            'IdPaciente'        => $historia['paciente_id'],
            'IdEmpleadoSolicita'=> auth()->user()->IdEmpleado,
            'IdMovimiento'      => null,
            'IdServicio'        => $historia['servicio_id'],
            'IdAtencion'        => isset($historia['atencion_id']) ? $historia['atencion_id'] : null
        ]);
        //dd('xx');
    }
}
