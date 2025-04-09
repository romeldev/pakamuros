<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Empleado;
use Carbon\Carbon;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Http\Resources\MovimientoHCResource;
use Modules\ArchivoClinico\Models\MovimientoHistoria;
use App\Models\Paciente;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\HistoriaSolicitada;
use Modules\ArchivoClinico\Http\Requests\MovimientoHCRequest;
use Modules\ArchivoClinico\Http\Resources\DevolucionHCResource;
use Modules\ArchivoClinico\Http\Resources\HistoriaMovimientoResource;
use Modules\ArchivoClinico\Http\Resources\HistoriaSolicitadaResource;
use Modules\Common\Models\Parametro;

class MovimientoHCController extends Controller
{
    use ValidatesRequests;

    public function index(Request $request)
    {       
        $data = MovimientoHistoria::with(['paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroHistoriaClinica,NroDocumento', 
                                            'origen:IdServicio,Nombre', 
                                            'destino:IdServicio,Nombre', 
                                            'motivo',
                                            'cita:IdAtencion,IdCita,Fecha,HoraInicio,HoraSolicitud,FechaSolicitud',
                                            'atencion:IdAtencion,IdCuentaAtencion,IdFormaPago',
                                            'atencion.formaPago:IdTipoFinanciamiento,Descripcion,GeneraPago',
                                            'empleadoArchivo:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoTransporte:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoRecepcion:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres'
                                            ])
                                    ->when($request->nroHistoria, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroDocumento','=', $value);
                                        });
                                    })
                                    ->when($request->nroArchivo, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroHistoriaClinica','=', $value);
                                        });
                                    })
                                    ->when($request->pacienteId, function($q, $value){
                                        $q->where('IdPaciente','=', $value);
                                    })
                                    ->when($request->desde, function($q, $value){
                                        $q->whereDate('FechaMovimiento', '>=', $value);
                                    })
                                    ->when($request->hasta, function($q, $value){
                                        $q->whereDate('FechaMovimiento', '<=', $value);
                                    })
                                    /*->when(($request->desde || $request->hasta), function($q) use ($request) {
                                        if ($request->desde && $request->hasta) {
                                            $q->whereDate('FechaMovimiento', '>=', $request->desde)
                                            ->whereDate('FechaMovimiento', '<=', $request->hasta);
                                        }else if($request->desde){
                                            $q->whereDate('FechaMovimiento', '>=', $request->desde);
                                        }else $q->whereDate('FechaMovimiento', '<=', $request->hasta);
                                        
                                    })*/
                                    ->orderByDesc('IdMovimiento')->paginate($request->itemsPerPage);

       return MovimientoHCResource::collection($data);
    }

    public function listCitasAsignadasFilter(Request $request){

        $this->validate($request, [
            'IdMotivo' => 'required',
            'Fecha' => 'required',
            'IdServicioDestino'=> $request->Hc != null ? 'nullable' : 'required'
        ]);

        $tipoMotivoServicio = [
            1 =>  1, //CE
            2 =>  3, // HOSPI
            3 =>  2// EMER
        ];
        $tipoServicio = $tipoMotivoServicio[intval($request->IdMotivo)];

        $data = HistoriaSolicitada::with(['atencion:IdAtencion,IdCuentaAtencion,IdFormaPago,idFuenteFinanciamiento',
                                    'servicio:IdServicio,Nombre,CostoCeroCE,Triaje',
                                    'atencion.cuenta:IdCuentaAtencion',
                                    'atencion.ordenesServicio',//:IdOrden,IdCuentaAtencion,IdEstadoFacturacion',
                                    'paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,NroHistoriaClinica',
                                    'ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino,FechaMovimiento',
                                    'ultimoMovimiento.destino:IdServicio,Nombre',
                                    'atencion.tipoFinanciamiento:IdTipoFinanciamiento,Descripcion,GeneraPago'])
                                    ->whereHas('atencion', function($q) use($tipoServicio){
                                            $q->where('IdTipoServicio',$tipoServicio);
                                    })
                                    ->when($request->Hc, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroHistoriaClinica','=', $value);
                                        });
                                    })
                                    ->when($request->Fecha, function($q) use($request){
                                        if ($request->operadorFiltro) {
                                            if ($request->operadorFiltro == 'entre') {
                                                $q->whereDate('FechaRequerida', '>=', $request->Fecha)
                                                    ->whereDate('FechaRequerida', '<=', $request->FechaHasta ? $request->FechaHasta : $request->Fecha );
                                            }else {
                                                $q->whereDate('FechaRequerida',$request->operadorFiltro,$request->Fecha);
                                            }
                                        }else{
                                            $q->whereDate('FechaRequerida','=',$request->Fecha);
                                        }
                                        
                                    })
                                    ->when($request->IdServicioDestino, function($q, $value){
                                        $q->where('IdServicio','=', $value);
                                    })
                                    ->when($request->Turno != 'X', function($q)use ($request){
                                        if($request->Turno == 'M'){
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

    public function listEmpleadoFilter(Request $request){
        $data = trim($request->data);
        return  Empleado::when($data, function($q, $value){
                        $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]);           
                })->displaySelectHc();   
    }

    public function hcLast(Request $request){

        $data = Paciente::selectRaw('IdPaciente,NroHistoriaClinica NroArchivo, CONCAT(ApellidoPaterno, \' \', ApellidoMaterno, \' \', PrimerNombre) as PacienteNombre')
                                ->with(['ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino',
                                'ultimoMovimiento.destino:IdServicio,Nombre'])
                                ->where('NroHistoriaClinica', '=', $request->Hc)
                                ->first();

       return response()->json($data);
    }

    public function devolucionHc(Request $request){

        $this->validate($request, [
            'IdMotivo' => 'required',
            'Fecha' => 'required',
            'IdServicioDestino'=> $request->Hc != null ? 'nullable' : 'required'
        ]);

        $data = MovimientoHistoria::with(['paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroHistoriaClinica', 
                                            'origen:IdServicio,Nombre',
                                            'ultimoMovimiento', 
                                            'destino:IdServicio,Nombre',
                                            'empleadoArchivo:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoTransporte:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                            'empleadoRecepcion:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres'
                                            ])
                                    ->when($request->Hc, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroHistoriaClinica','=', $value);
                                        })->latest('IdMovimiento')->limit(1);
                                    })
                                    ->when(!$request->Hc, function($q) use ($request){
                                        $q->when($request->IdServicioDestino, function($q, $value){
                                            $q->where('IdServicioDestino','=', $value);
                                        })
                                        ->when($request->Fecha, function($q) use($request){
                                            if ($request->operadorFiltro) {
                                                if ($request->operadorFiltro == 'entre') {
                                                    $q->whereDate('FechaMovimiento', '>=', $request->Fecha);
                                                    $q->whereDate('FechaMovimiento', '<=', $request->FechaHasta ? $request->FechaHasta : $request->Fecha );
                                                }else {
                                                    $q->whereDate('FechaMovimiento',$request->operadorFiltro,$request->Fecha);
                                                }
                                            }else{
                                                $q->whereDate('FechaMovimiento','=',$request->Fecha);
                                            }
                                            
                                        })
                                        ->when($request->Turno != 'X', function($q)use ($request){
                                            if($request->Turno == 'M'){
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
            'IdMotivo'          => 'required',
            'Hc'                => 'required',
            'IdServicioDestino' => 'required'
        ]);       
        $data = Paciente::with(['ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino',
                                'ultimoMovimiento.destino:IdServicio,Nombre'])
                                ->where('NroHistoriaClinica', '=', $request->Hc)
                                ->get();

        return HistoriaMovimientoResource::collection($data);
    }


    public function store(MovimientoHCRequest $request)
    {   
        $generaHistoriaSolicitada = array(4,5,6,8,10); // IdMotivo que va a generar registro de historia solicitada
        $idMotivo = intval($request->IdMotivo);
        DB::connection('sigh')->beginTransaction();
        
        try {
            $cant = 0;
            $historiaSolicitada = null;
            $parametro = Parametro::find(9);
            foreach ($request->Historias as $data) {
                $datos = (Object)[
                    'IdPaciente' => $data['IdPaciente'],
                    'IdMotivo' =>   $request->IdMotivo,
                    'Observacion'=> isset($data['ObservacionItem']) ? $data['ObservacionItem'] :  $request->Observacion,
                    'IdServicioOrigen' => isset($data['UltimoMovimiento']) ? $data['UltimoMovimiento']['IdServicioDestino'] : $parametro->ValorInt, //48 si no tiene ultimo movimiento se asigna archivo  
                    'IdServicioDestino' => $data['IdServicio'],
                    'IdEmpleadoTransporte' => $request->IdEmpleadoTransporte,
                    'IdEmpleadoRecepcion' => $request->IdEmpleadoRecepcion,
                    'IdAtencion' => isset($data['IdAtencion']) ? $data['IdAtencion'] : null,
                ];
                if(in_array($idMotivo, $generaHistoriaSolicitada)) $historiaSolicitada = $this->historiaSolicitadaAgregar($datos);

                $movimiento = (new MovimientoHistoria)->saveData($datos);

                if($idMotivo != 7 && $idMotivo != 9){ // transferencia entre servicios y devolucion de archivo no registra historia solicitada
                    $idHistoriaSolicitud = $historiaSolicitada ?  $historiaSolicitada['IdHistoriaSolicitada'] : $data['IdHistoriaSolicitada'];;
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
            Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $movimiento->IdMovimiento, $movimiento->getTable(), deviceName(), $movimiento->toArray() );
            $movimiento->IdEmpleadoTransporte = $request->IdEmpleadoTransporte;
            $movimiento->IdEmpleadoRecepcion = $request->IdEmpleadoRecepcion;
            $movimiento->Observacion = $request->Observacion;
            $movimiento->save();
            DB::connection('sigh')->commit();
            return new MovimientoHCResource($movimiento);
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

    public function historiaSolicitadaAgregar($data){

        $fecha = Carbon::now();
        $hora = Carbon::now()->format('H:i');
        return HistoriaSolicitada::create([
            'IdMotivo'          => $data->IdMotivo,
            'HoraRequerida'     => $hora,
            'FechaRequerida'    => $fecha,
            'HoraSolicitud'     => $hora,
            'FechaSolicitud'    => $fecha,
            'IdPaciente'        => $data->IdPaciente,
            'IdEmpleadoSolicita'=> userId(),
            'IdMovimiento'      => null,
            'IdServicio'        => $data->IdServicioDestino,
            'IdAtencion'        => $data->IdAtencion
        ]);

    }
}
