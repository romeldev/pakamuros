<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Empleado;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Http\Resources\CitaResource;
use Modules\ArchivoClinico\Http\Resources\MovimientoHCResource;
use Modules\ArchivoClinico\Models\MovimientoHistoria;
use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Parametros;
use Modules\ArchivoClinico\Http\Resources\AtencionHospResource;
use Modules\ArchivoClinico\Http\Resources\DevolucionHCResource;
use Modules\ArchivoClinico\Http\Resources\HistoriaMovimientoResource;
use Modules\ConsultaExterna\Models\Cita;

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

        $data = Cita::with(['atencion:IdAtencion,IdCuentaAtencion,IdFormaPago,idFuenteFinanciamiento',
                                    'servicio:IdServicio,Nombre',
                                    'atencion.facturacionCuentasAtencion:IdCuentaAtencion',
                                    'atencion.ordenesServicio:IdOrden,IdCuentaAtencion,IdEstadoFacturacion',
                                    'paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,NroHistoriaClinica',
                                    'ultimoMovimiento:IdMovimiento,IdPaciente,IdServicioDestino,FechaMovimiento',
                                    'ultimoMovimiento.destino:IdServicio,Nombre',
                                    'atencion.formaPago:IdTipoFinanciamiento,Descripcion,GeneraPago'])
                                    ->when($request->hc, function($q, $value){
                                        $q->whereHas('paciente', function ($q) use ($value) {
                                            $q->where('NroHistoriaClinica','=', $value);
                                        });
                                    })
                                    ->when($request->fecha, function($q) use($request){
                                        if ($request->operadorFiltro) {
                                            if ($request->operadorFiltro == 'entre') {
                                                $q->whereDate('Fecha', '>=', $request->fecha)
                                                    ->whereDate('Fecha', '<=', $request->fecha_hasta ? $request->fecha_hasta : $request->fecha );
                                            }else {
                                                $q->whereDate('Fecha',$request->operadorFiltro,$request->fecha);
                                            }
                                        }else{
                                            $q->whereDate('Fecha','=',$request->fecha);
                                        }
                                        
                                    })
                                    ->when($request->servicio_destino, function($q, $value){
                                        $q->where('IdServicio','=', $value);
                                    })
                                    ->when($request->turno != 'X', function($q)use ($request){
                                        if($request->turno == 'M'){
                                            $q->whereTime('HoraInicio', '<=', '12:59:00');
                                        }else{
                                            $q->whereTime('HoraInicio', '>=', '13:00:00');
                                        }
                                    })
                                    /*->with(['atencion.facturacionCuentaAtencion' => function ($query) {
                                        $query->whereHas('atencion.formaPago', function ($subquery) {
                                            $subquery->where('GeneraPago', '1');
                                        });
                                    },'atencion.facturacionCuentaAtencion.estadosCuenta'])*/
                                    ->orderBy('Fecha')
                                    ->orderBy('HoraInicio')
                                    ->get();                          
        return CitaResource::collection($data);
    }

    public function listHospitalizacionFilter( Request $request){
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

    }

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

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('archivoclinico::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {   
        $formData = $request->input('formData');
        DB::beginTransaction();
        
        try {
            $parametro = Parametros::where('Tipo','Correlativo')
                    ->where('Codigo','AGRUP_MOV_HC')
                    ->first();
            //dd($parametro->IdParametro);
            $grupoMovimiento = $parametro->ValorInt +1;
        //dd($grupoMovimiento);
            $cant = 0;
            foreach ($request->input('elementos') as $data) {
                MovimientoHistoria::create([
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
                $cant++;
            }
            /*$valor = Parametros::find($parametro->IdParametro);
            $valor->update([
                'ValorInt' => $grupoMovimiento,
            ]);*/
            //dd($valor);
            DB::commit();
            return response()->json(['message'=>true , 'cant'=> $cant]);// new MovimientoHCResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('archivoclinico::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('archivoclinico::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request)
    {   
        DB::beginTransaction();
        try {

            MovimientoHistoria::find($request->IdMovimiento)->update([
                'IdEmpleadoTransporte'  => $request->IdEmpleadoTransporte,
                'IdEmpleadoRecepcion'   => $request->IdEmpleadoRecepcion,
                'Observacion'           => $request->Observacion,
            ]);
            DB::commit();
            return response()->json(['message'=>true , 'data'=> $request->all()]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Request $request)
    {   
        DB::beginTransaction();
        try {
            $deleted = MovimientoHistoria::find($request->IdMovimiento)->delete();
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
