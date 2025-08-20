<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Exports\EstanciaExport;
use App\Exports\IngresosDiagnosticosNoTrasmisiblesExport;
use App\Exports\TriajeExport;
use App\Exports\ViewExport;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Resources\ReporteAtencionIngresoResource;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Common\Http\Resources\CamaResource;
use Modules\Emergencia\Http\Resources\AtencionDiagnosticoReportResource;
use Modules\Emergencia\Http\Resources\AtencionesExcelExport;
use Modules\Emergencia\Http\Resources\IngresoDiagnosticoNoTrasmisibleResource;
use Modules\Emergencia\Http\Resources\PacienteActualResource;
use Modules\Emergencia\Http\Resources\ReporteServicioCamaResource;
use Modules\Emergencia\Http\Resources\ReporteTriajeResource;
use Modules\Emergencia\Models\Ingreso;
use Modules\Emergencia\Models\Triaje;

class ReporteController extends Controller
{
    public function atencionIngresos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'desdeFecha' => 'required|date',
            'hastaFecha' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $desdeFecha = Carbon::parse($request->desdeFecha);
        $hastaFecha = Carbon::parse($request->hastaFecha);

        $data = Atencion::query()
        ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '>=', $desdeFecha->format('d-m-Y H:i'))
        ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '<=', $hastaFecha->format('d-m-Y H:i'))
        ->with([
            'ServicioIngreso',
            'FuenteFinanciamiento',
            'FuenteFinanciamiento',
            'Paciente',
            'MovimientoHistoriaClinia',
        ])
        ->get()
        ;

        return ReporteAtencionIngresoResource::collection($data);
    }

    public function altasAtencion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'desdeFecha' => 'required|date',
            'hastaFecha' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $desdeFecha = Carbon::parse($request->desdeFecha);
        $hastaFecha = Carbon::parse($request->hastaFecha);

        $data = Atencion::query()
            ->whereHas('cuenta', function($query){
                return $query->where('IdEstado', CuentaAtencion::ESTADO_ALTA_MEDICA)
                    ->orWhere('IdEstado', CuentaAtencion::ESTADO_ALTA_ADMIN);
            })
            ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '>=', $desdeFecha->format('d-m-Y H:i'))
            ->where( DB::raw("(FechaIngreso + cast(HoraIngreso as time))"), '<=', $hastaFecha->format('d-m-Y H:i'))
            ->get();

        return ReporteAtencionServicioIngreso::collection($data);
    }

    public function ocupacionCamas(Request $request)
    {
        $servicios = Servicio::where('IdTipoServicio', TipoServicio::CONSULTORIOS_EMERGENCIA)
        ->where('EsObservacionEmergencia', true)
        ->whereHas('Camas')
        ->with([
            'Camas.TipoCama',
            'Camas.EstadoCama',
            'Camas.CondicionOcupacion',
        ])
        ->get()
        ;

        if($request->format=='excel') {
            $fechaConsulta = now();
            $view = view('emergencia::reports.camas.ocupacion', compact('servicios', 'fechaConsulta'));
            // return $view;
            $viewExport = new ViewExport($view);
            return $viewExport->download('OCUPACION_CAMAS_' . $fechaConsulta->format('U') . '.xlsx');
        }else {
            return ReporteServicioCamaResource::collection($servicios);
        }

    }

    public function ingresos(Request $request)
    {   
        $validator = Validator::make($request->all(), [
            'desdeFecha' => 'required|date',
            'hastaFecha' => 'required|date',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $desdeFecha = Carbon::parse($request->desdeFecha);
        $hastaFecha = Carbon::parse($request->hastaFecha);

        $triajes = Triaje::with([
            'ingreso',
            'Ingreso.Usuario',
            'Ingreso.SisFiliacion',
            'Servicio',
            'Usuario',
            'atencion',
            'TriajeDiagnosticos.Diagnostico',
            'TriajeDiagnosticos.SubclasificacionDx',
            'TriajeDiagnosticos.OrdenDx',
        ])
        ->where('FechaCreacion', '>=', $desdeFecha->format('d-m-Y H:i'))
        ->where('FechaCreacion', '<=', $hastaFecha->format('d-m-Y H:i'))
        ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('ingreso', function($subQuery) use ($request) {
                    $value = str_replace(' ', '', $request->BuscarTexto);
                    $subQuery->whereRaw("REPLACE(CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres), ' ', '') LIKE ?", ["%{$value}%"]);
                });
            })
            ->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('ingreso', function($subQuery) use ($request) {
                    $subQuery->where('NroDocumento', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('atencion', function($subQuery) use ($request) {
                    $subQuery->where('IdCuentaAtencion', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
        ->orderByDesc('FechaCreacion')
        ->get();

        if($request->format=='pdf'){
            $view = view('emergencia::reports.ingresos', ['triajes' => $triajes]);
            // return $view;

            return Excel::download(new TriajeExport($view), 'Triajes_Emergencia.xlsx');

        }else {
            return ReporteTriajeResource::collection($triajes);
        }
    }

    public function emergenciaHospitalizacionIngreso(Request $request){
        $data = $this->getRecortsHospitalizacion($request)->paginate($request->itemsPerPage);

        return AtencionDiagnosticoReportResource::collection($data);
    }

    public function getRecortsHospitalizacion($request){

        $parametroFecha = $request->filtroFecha == 'I' ? 'FechaIngreso' : 'FechaEgreso';
        $data = Atencion::with(['paciente:IdPaciente,NroHistoriaClinica,NroDocumento,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,IdTipoSexo,IdDistritoDomicilio,IdCentroPobladoProcedencia',
                                'condicionAlta:IdCondicionAlta,Descripcion',
                                'tipoEdad:IdTipoEdad,Codigo',
                                'tipoAlta:IdTipoAlta,Descripcion',
                                'gravedad:IdTipoGravedad,Descripcion',
                                'cuenta:IdCuentaAtencion,IdEstado,IdUsuarioCrea,FechaCreacion',
                                'cuenta.usuarioCrea:IdEmpleado,Usuario,ApellidoPaterno,ApellidoMaterno,Nombres',
                                'cuenta.estado',
                                'paciente.sexo',
                                'paciente.distritoDomicilio.provincia.departamento',
                                'paciente.centroPobladoProcedencia',
                                'fuenteFinanciamiento:IdFuenteFinanciamiento,Descripcion',
                                'servicioIngreso:IdServicio,Nombre,Codigo',
                                'servicioEgreso:IdServicio,Nombre,Codigo',
                                'atencionDiagnosticosIngreso:IdAtencion,IdDiagnostico,IdClasificacionDx,IdSubclasificacionDx',
                                'atencionDiagnosticosIngreso.diagnostico:IdDiagnostico,Descripcion,CodigoCIE10',
                                'atencionDiagnosticosEgreso:IdAtencion,IdDiagnostico,IdClasificacionDx,IdSubclasificacionDx',
                                'atencionDiagnosticosEgreso.diagnostico:IdDiagnostico,Descripcion,CodigoCIE10',
                                'estancias',
                                'estancias.servicio:IdServicio,Nombre',
                                'estancias.diagnostico:IdDiagnostico,Descripcion,CodigoCIE10',
                                'estancias.medicoEnvia.empleado:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                'estancias.medicoRecibe.empleado:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                'fua',
                                'paciente.ultimoMovimiento.destino:IdServicio,Nombre',
                                'paciente.ultimoMovimiento.empleadoArchivo:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                            ])
                    ->where('idEstadoAtencion','!=',0)
                    ->whereIn('IdTipoServicio',[2,3,4]) // emergencia, hospitalización
                    ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($q){
                        $q->where('IdCuentaAtencion', request()->BuscarTexto);
                    })
                    ->when($request->BuscarPor=='NumeroArchivo' && $request->BuscarTexto, function($q){
                        $q->whereHas('paciente', function($q){
                            $q->where('NroHistoriaClinica', request()->BuscarTexto);
                        });
                    })
                    ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($q){
                        $q->whereHas('paciente', function($q){
                            $q->where('NroDocumento', request()->BuscarTexto);
                        });
                    })
                    ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($q){
                        $q->whereHas('paciente', function($q) {
                            $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
                            $q->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre) like '%$ApellidosNombres%'");
                        });
                    })
                    ->when($request->tipoServicio, function($q, $value) use($parametroFecha){ // H:hospitalización ; E:emergencia
                        if($value == 'H'){
                            $q->where('IdTipoServicio', 3) //Hospitalización:3
                            ->with('atencionCe:idAtencion,TriajePresion,TriajeTemperatura,TriajeSaturacion,TriajeFrecRespiratoria,TriajeFrecCardiaca');
                        }if($value == 'E'){
                            $q->whereIn('IdTipoServicio', [2,4]); //Emergencia
                            if($parametroFecha == 'FechaIngreso'){
                                $q->with('triajeIngreso.signosVitales:IdIngreso,Presion,Temp,Sato2,Fr,Fc');
                            }else $q->with('ultimosSignosVitalesEnf:IdAtencion,Presion,Temp,Sato2,Fr,Fc');
                        }
                    })
                    ->when($request->servicioId, function($q, $value){
                        $q->where('IdServicioIngreso',$value);
                    })
                    // ->when(!$request->servicioId, function($q) use($request){
                    //     if($request->especialidadId){
                    //         $q->whereHas('servicioIngreso',function($q) use($request){
                    //             $q->where('IdEspecialidad',$request->especialidadId);
                    //         });
                    //     }elseif($request->departamentoId){
                    //         $q->whereHas('servicioIngreso.especialidad',function($q) use($request){
                    //             $q->where('IdDepartamento',$request->departamentoId);
                    //         });
                    //     }
                    // })
                    //->where('EsPacienteExterno', '<>', 1)
                    ->when($request->fecha_desde, function($q, $value) use ($parametroFecha){
                        $q->whereDate($parametroFecha, '>=', $value);
                    })
                    ->when($request->fecha_hasta, function($q, $value) use ($parametroFecha){
                        $q->whereDate($parametroFecha, '<=', $value);
                    });
        return $data;

    }

    public function emergenciaHospitalizacionIngresoExport( Atencion $atencion, $formato){
        try {
            return $this->$formato($atencion);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
        //return view('emergencia::reports.diagnostico.reportPdf', compact('atencion'));
        return true;
    }

    public function formato($atencion)
    {   
        $mpdf = mpdfclass(["margin_top" => 22]);
        $img_1 = 'img/logo/hospi.png';
        $mpdf->loadHeaderView('pdf.common.header_landscape_v2', compact('img_1'));
        $mpdf->loadView('emergencia::reports.diagnostico.reportPdf', compact('atencion'));
        return $mpdf->stream();
    }

    public function excel(Request $request)
    {   
        $archivoName = 'DiagnosticoEmerHospi.xlsx';
        // if($request->tipoServicio == 'H')$archivoName = 'Hospitalizacion.xlsx';
        // if($request->tipoServicio == 'E')$archivoName = 'Emergencia.xlsx';
        $data = $this->getRecortsHospitalizacion($request)->get();
        $view =  view('emergencia::reports.diagnostico.reportExcel', ['atenciones' => $data, 
                                                                        'fechaInicio'=> $request->fecha_desde, 
                                                                        'fechaFin'=> $request->fecha_hasta,
                                                                        'filtro' => $request->filtroFecha, 
                                                                        'tipoServicio'=>$request->tipoServicio]);
        return Excel::download(new AtencionesExcelExport ($view), $archivoName);

    }

    public function buscarPaciente(Request $request){
        $data = [];
        if($request->data){
            $data = Paciente::when($request->data, function($q,$value){
                $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',PrimerNombre, ' ',SegundoNombre) LIKE ?", ["%$value%"]); 
                })
                ->displaySelect();
        }
        return $data;
  
    }

    public function getIngresosDiagnosticoNoTrasmisible($request){
        
        $data = Ingreso::with(['signosVitales', 'servicioTriaje', 'triaje', 'triaje.servicio', 'triaje.atencion', 'triaje.triajeDiagnosticos', 'triaje.triajeDiagnosticos.diagnostico'])
                            ->whereHas('signosVitales')
                            ->whereHas('triaje')
                            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($q){
                                $q->whereHas('triaje.atencion', function($q){
                                    $q->where('IdCuentaAtencion', request()->BuscarTexto);
                                });
                            })
                            ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($q){
                                $q->where('NroDocumento', request()->BuscarTexto);
                            })

                            ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($q){
                                $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
                                return $q->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres) like '%$ApellidosNombres%'");
                            })
                            ->when($request->IdServicio, function($q, $value){
                                $q->where('IdServicioTriaje',$value);
                            })
                            ->when($request->IdTipoAtencion, function($q){
                                $q->whereHas('triaje', function($query){
                                    $query->where('TipoAtencion', request()->IdTipoAtencion);
                                });
                            })
                            ->when($request->Sistolica, function ($q, $value) {
                                $q->whereHas('signosVitales', function ($q) use ($value) {
                                    $q->whereRaw('
                                        TRY_CAST(SUBSTRING(Presion, 1, CHARINDEX(\'/\', Presion) - 1) AS INT) >= ?
                                    ', [$value]);
                                });
                            })
                            ->when($request->Diasistolica, function ($q, $value) {
                                $q->whereHas('signosVitales', function ($q) use ($value) {
                                    $q->whereRaw('
                                        TRY_CAST(SUBSTRING(Presion, CHARINDEX(\'/\', Presion) + 1, LEN(Presion)) AS INT) >= ?
                                    ', [$value]);
                                });
                            })
                            ->when($request->FechaDesde, function($q, $value){
                                $q->whereDate('FechaRegistro', '>=', $value);
                            })
                            ->when($request->FechaHasta, function($q, $value){
                                $q->whereDate('FechaRegistro', '<=', $value);
                            });
                                
                    
        return  $data;           
    }

    public function ingresosDiagnosticoNoTrasmisible(Request $request){
        $data = $this->getIngresosDiagnosticoNoTrasmisible($request)->paginate($request->itemsPerPage);
        return IngresoDiagnosticoNoTrasmisibleResource::collection($data);
    }

    public function diagnosticoNoTrasmisibleExcel(Request $request){

        $data = $this->getIngresosDiagnosticoNoTrasmisible($request)->get();
        $view =  view('emergencia::reports.diagnostico.reportNoTrasmisibleExcel', ['Ingresos' => $data, 
                                                                        'FechaInicio'=> $request->FechaDesde, 
                                                                        'FechaFin'=> $request->FechaHasta]);
        return Excel::download(new IngresosDiagnosticosNoTrasmisiblesExport ($view), 'NoTrasmisible.xlsx');
    }

    public function pacientesactuales(Request $request){

        $query = Cama::with(['paciente']) // si quieres traer los datos
            ->where('IdEstadoCama', 3)
            ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function($q) use ($request) { 
                $q->whereHas('paciente', function($subQuery) use ($request) {
                    $value = str_replace(' ', '', $request->BuscarTexto);
                    $subQuery->whereRaw("
                        REPLACE(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre, TercerNombre), ' ', '') 
                        LIKE ?", ["%{$value}%"]);
                });
            })
            ->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('paciente', function($subQuery) use ($request) {
                    $subQuery->where('NroDocumento', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('atencion', function($subQuery) use ($request) {
                    $subQuery->where('IdCuentaAtencion', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->servicioId, function($query) use($request){
                return $query->where('IdServicioUbicacionActual', $request->servicioId);
            })
            ->orderByDesc('IdAtencion');

            if ($request->format === 'excel') {
                $camas = $query->get();
                $view = view('emergencia::reports.estancias', ['camas' => $camas]); // View instance
                return Excel::download(new EstanciaExport($view), 'Estancia_Actual_Pacientes.xlsx');
            }else {
                
                $perPage = $request->itemsPerPage ?? 10;
                $camas = $query->paginate($perPage);
                
                return PacienteActualResource::collection($camas);
            }
    }

}
