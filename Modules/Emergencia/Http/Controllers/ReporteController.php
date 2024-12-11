<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Exports\TriajeExport;
use App\Exports\ViewExport;
use App\SIGH\Models\Common\Atencion;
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
use Modules\Emergencia\Http\Resources\AtencionDiagnosticoReportResource;
use Modules\Emergencia\Http\Resources\AtencionesExcelExport;
use Modules\Emergencia\Http\Resources\ReporteServicioCamaResource;
use Modules\Emergencia\Http\Resources\ReporteTriajeResource;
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
            'Atencion.Paciente',
            'Ingreso.Usuario',
            'Ingreso.SisFiliacion',
            'Servicio',
            'Usuario',
            'TriajeDiagnosticos.Diagnostico',
            'TriajeDiagnosticos.SubclasificacionDx',
            'TriajeDiagnosticos.OrdenDx',
        ])
        ->where('FechaCreacion', '>=', $desdeFecha->format('d-m-Y H:i'))
        ->where('FechaCreacion', '<=', $hastaFecha->format('d-m-Y H:i'))
        ->orderBy('FechaCreacion')
        ->get();

        if($request->format=='pdf'){
            $view = view('emergencia::reports.ingresos', ['triajes' => $triajes]);
            // return $view;

            return Excel::download(new TriajeExport($view), 'triajes.xlsx');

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
                                /*'estancias',
                                'estancias.servicio:IdServicio,Nombre',
                                'estancias.diagnostico:IdDiagnostico,Descripcion,CodigoCIE10',
                                'estancias.medicoEnvia.empleado:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
                                'estancias.medicoRecibe.empleado:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres'*/
                            ])
                    ->where('idEstadoAtencion','!=',0)
                    ->when($request->archivo, function($q,$value){
                        $q->whereHas('paciente', function($q) use($value){
                            $q->where('NroHistoriaClinica', 'LIKE', "%$value%");
                        });
                    })
                    ->when($request->cuentaAtencion, function($q,$value){
                        $q->where('IdCuentaAtencion',$value);
                    })
                    ->when($request->pacienteId, function($q,$value){
                        $q->where('IdPaciente', $value);

                    })
                    ->when($request->historia, function($q) use($request){
                        $q->whereHas('paciente',function($q) use($request){
                            $q->where('NroDocumento',$request->historia);
                        });

                    })
                    ->when($request->tipoServicio, function($q, $value) use($parametroFecha){ // H:hospitalización ; E:emergencia
                        if($value == 'H'){
                            $q->where('IdTipoServicio', TipoServicio::HOSPITALIZACION) //Hospitalización:3
                            ->with('atencionCe:idAtencion,TriajePresion,TriajeTemperatura,TriajeSaturacion,TriajeFrecRespiratoria,TriajeFrecCardiaca');
                        }if($value == 'E'){
                            $q->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS]); //Emergencia
                            if($parametroFecha == 'FechaIngreso'){
                                $q->with('triajeIngreso.signosVitales:IdIngreso,Presion,Temp,Sato2,Fr,Fc');
                            }else $q->with('ultimosSignosVitalesEnf:IdAtencion,Presion,Temp,Sato2,Fr,Fc');
                        }
                    })
                    ->when($request->servicioId, function($q, $value){
                        $q->where('IdServicioIngreso',$value);
                    })
                    ->when(!$request->servicioId, function($q) use($request){
                        if($request->especialidadId){
                            $q->whereHas('servicioIngreso',function($q) use($request){
                                $q->where('IdEspecialidad',$request->especialidadId);
                            });
                        }elseif($request->departamentoId){
                            $q->whereHas('servicioIngreso.especialidad',function($q) use($request){
                                $q->where('IdDepartamento',$request->departamentoId);
                            });
                        }
                    })
                    //->where('EsPacienteExterno', '<>', 1)
                    
                    ->when(($request->fecha_desde || $request->fecha_hasta), function($q) use ($request, $parametroFecha) {
                        if ($request->fecha_desde && $request->fecha_hasta) {
                            $q->whereDate($parametroFecha, '>=', $request->fecha_desde)
                            ->whereDate($parametroFecha, '<=', $request->fecha_hasta);
                        }else if($request->desde){
                            $q->whereDate($parametroFecha, '>=', $request->fecha_desde);
                        }else $q->whereDate($parametroFecha, '<=', $request->fecha_hasta);
                        
                    });
                    
        return $data;

    }

    public function getRecortsHospitalizacion2($request){

        $parametroFecha = $request->filtroFecha == 'I' ? 'Atenciones.FechaIngreso' : 'Atenciones.FechaEgreso';
        $data = Atencion::leftjoin('Pacientes as p','Atenciones.IdPaciente','=','p.IdPaciente')
                            ->leftjoin('TiposSexo as ts','ts.IdTipoSexo','=','p.IdTipoSexo')
                            ->leftjoin('Distritos as d','d.IdDistrito','=','p.IdDistritoDomicilio')
                            ->leftjoin('Provincias as pr','pr.IdProvincia','=','d.IdProvincia')
                            ->leftjoin('Departamentos as dep','dep.IdDepartamento','=','pr.IdDepartamento')
                            ->leftjoin('CentrosPoblados as cp','cp.IdCentroPoblado','=','p.IdCentroPobladoProcedencia')
                            ->leftjoin('TiposEdad as te','te.IdTipoEdad','=','Atenciones.IdTipoEdad')
                            ->leftjoin('TiposCondicionAlta as tca','tca.IdCondicionAlta','=','Atenciones.IdCondicionAlta')
                            ->leftjoin('TiposAlta as ta','ta.IdTipoAlta','=','Atenciones.IdTipoAlta')
                            ->leftjoin('TiposGravedadAtencion as tga','tga.IdTipoGravedad','=','Atenciones.IdTipoGravedad')
                            ->leftjoin('FuentesFinanciamiento as ff','ff.IdFuenteFinanciamiento','=','Atenciones.idFuenteFinanciamiento')
                            ->leftjoin('FacturacionCuentasAtencion as fca','fca.IdCuentaAtencion','Atenciones.IdCuentaAtencion')
                            ->leftjoin('Empleados as usuarioCrea','usuarioCrea.IdEmpleado','=','fca.IdUsuarioCrea')
                            ->leftjoin('EstadosCuenta as ec','ec.IdEstado','=','fca.IdEstado')
                            ->leftjoin('Servicios as servicioIngreso','servicioIngreso.IdServicio','Atenciones.IdServicioIngreso')
                            ->leftjoin('Servicios as servicioEgreso','servicioEgreso.IdServicio','Atenciones.IdServicioEgreso')

                            ->leftjoinSub($this->getGroupedDxSubquery(2,'INGRESO'), 'dxIngreso', function ($join) {
                                $join->on('dxIngreso.IdAtencion', '=', 'Atenciones.IdAtencion');
                            })
                            ->leftjoinSub($this->getGroupedDxSubquery(3,'EGRESO'), 'dxEgreso', function ($join) {
                                $join->on('dxEgreso.IdAtencion', '=', 'Atenciones.IdAtencion');
                            })
                            ->leftjoinSub($this->getEstanciaGroupedSubquery(), 'estancia', function ($join) {
                                $join->on('estancia.IdAtencion', '=', 'Atenciones.IdAtencion');
                            })
                            
                            ->select('p.IdPaciente','p.NroHistoriaClinica','p.NroDocumento','p.ApellidoPaterno','p.ApellidoMaterno','p.PrimerNombre','p.SegundoNombre',
                                        'tca.Descripcion as CondicionAlta',
                                        'te.Codigo as EdadCodigo',
                                        'ta.Descripcion as TipoAlta',
                                        'tga.Descripcion as Gavedad',
                                        'fca.FechaCreacion', 'fca.IdCuentaAtencion',
                                        'usuarioCrea.Usuario', 'usuarioCrea.ApellidoPaterno as UsuarioApellidoPaterno', 'usuarioCrea.ApellidoMaterno as UsuarioApellidoMaterno', 'usuarioCrea.Nombres AS UsuarioNombres',
                                        'ec.Descripcion as Estado',
                                        'ec.Color as EstadoColor',
                                        'ts.Descripcion as Sexo',
                                        'd.Nombre as Distrito',
                                        'pr.Nombre as Provincia',
                                        'dep.Nombre as Departamento',
                                        'cp.Nombre as CentroPoblado',
                                        'ff.Descripcion as FuenteFinanciamiento',
                                        'servicioIngreso.Nombre as ServicioIngreso',
                                        'servicioEgreso.Nombre as ServicioEgreso',
                                        'Atenciones.IdAtencion',
                                        'Atenciones.Edad',
                                        'Atenciones.FechaIngreso',
                                        'Atenciones.HoraIngreso',
                                        'Atenciones.FechaEgreso',
                                        'Atenciones.HoraEgreso',
                                        // Ingreso
                                        'dxIngreso.DX_INGRESO_1',
                                        'dxIngreso.DX_INGRESO_2',
                                        'dxIngreso.DX_INGRESO_3',
                                        'dxIngreso.DX_INGRESO_4',
                                        'dxIngreso.DX_INGRESO_5',
                                        'dxIngreso.DX_INGRESO_6',
                                        'dxIngreso.DX_INGRESO_7',
                                        'dxIngreso.DX_INGRESO_8',
                                        // Egreso
                                        'dxEgreso.DX_EGRESO_1',
                                        'dxEgreso.DX_EGRESO_2',
                                        'dxEgreso.DX_EGRESO_3',
                                        'dxEgreso.DX_EGRESO_4',
                                        'dxEgreso.DX_EGRESO_5',
                                        'dxEgreso.DX_EGRESO_6',
                                        'dxEgreso.DX_EGRESO_7',
                                        'dxEgreso.DX_EGRESO_8',
                                        // ESTANCIAS
                                        'estancia.EST_SERVICIO_1',
                                        'estancia.EST_FECHA_ING_1',
                                        'estancia.EST_FECHA_EGR_1',
                                        'estancia.EST_MEDICO_DERIVA_1',
                                        'estancia.EST_MEDICO_RECIBE_1',
                                        'estancia.DX_1',

                                        'estancia.EST_SERVICIO_2',
                                        'estancia.EST_FECHA_ING_2',
                                        'estancia.EST_FECHA_EGR_2',
                                        'estancia.EST_MEDICO_DERIVA_2',
                                        'estancia.EST_MEDICO_RECIBE_2',
                                        'estancia.DX_2',

                                        'estancia.EST_SERVICIO_3',
                                        'estancia.EST_FECHA_ING_3',
                                        'estancia.EST_FECHA_EGR_3',
                                        'estancia.EST_MEDICO_DERIVA_3',
                                        'estancia.EST_MEDICO_RECIBE_3',
                                        'estancia.DX_3',

                                        'estancia.EST_SERVICIO_4',
                                        'estancia.EST_FECHA_ING_4',
                                        'estancia.EST_FECHA_EGR_4',
                                        'estancia.EST_MEDICO_DERIVA_4',
                                        'estancia.EST_MEDICO_RECIBE_4',
                                        'estancia.DX_4',

                                        'estancia.EST_SERVICIO_5',
                                        'estancia.EST_FECHA_ING_5',
                                        'estancia.EST_FECHA_EGR_5',
                                        'estancia.EST_MEDICO_DERIVA_5',
                                        'estancia.EST_MEDICO_RECIBE_5',
                                        'estancia.DX_5',

                                        'estancia.EST_SERVICIO_6',
                                        'estancia.EST_FECHA_ING_6',
                                        'estancia.EST_FECHA_EGR_6',
                                        'estancia.EST_MEDICO_DERIVA_6',
                                        'estancia.EST_MEDICO_RECIBE_6',
                                        'estancia.DX_6',

                                        'estancia.EST_SERVICIO_7',
                                        'estancia.EST_FECHA_ING_7',
                                        'estancia.EST_FECHA_EGR_7',
                                        'estancia.EST_MEDICO_DERIVA_7',
                                        'estancia.EST_MEDICO_RECIBE_7',
                                        'estancia.DX_7',

                                        'estancia.EST_SERVICIO_8',
                                        'estancia.EST_FECHA_ING_8',
                                        'estancia.EST_FECHA_EGR_8',
                                        'estancia.EST_MEDICO_DERIVA_8',
                                        'estancia.EST_MEDICO_RECIBE_8',
                                        'estancia.DX_8',

                                        )
                    ->where('Atenciones.idEstadoAtencion','!=',0)
                    ->when($request->archivo, function($q,$value){
                        $q->where('NroHistoriaClinica', 'LIKE', "%$value%");
                    })
                    ->when($request->cuentaAtencion, function($q,$value){
                        $q->where('fca.IdCuentaAtencion',$value);
                    })
                    ->when($request->pacienteId, function($q,$value){
                        $q->where('p.IdPaciente', $value);

                    })
                    ->when($request->historia, function($q) use($request){
                        $q->where('p.NroDocumento',$request->historia);
                    })
                    ->when($request->tipoServicio, function($q, $value) use($parametroFecha){ // H:hospitalización ; E:emergencia
                        if ($value == 'H') {
                            $q->where('Atenciones.IdTipoServicio', TipoServicio::HOSPITALIZACION) //Hospitalización:3
                                ->leftjoin('SIGH_EXTERNA.dbo.atencionesCE as ace', 'ace.idAtencion', '=', 'Atenciones.IdAtencion')
                                ->selectRaw('
                                    ace.TriajePresion AS Presion,
                                    ace.TriajeTemperatura AS Temperatura,
                                    ace.TriajeSaturacion AS Saturacion,
                                    ace.TriajeFrecRespiratoria AS FrecuenciaRespiratoria,
                                    ace.TriajeFrecCardiaca AS FrecuenciaCardiaca
                                ');
                        } else if ($value == 'E') {
                            $q->whereIn('Atenciones.IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS]); //Emergencia
                            if ($parametroFecha == 'Atenciones.FechaIngreso') {
                                $q->leftjoin('SISJAEN.dbo.em_triajes as et', 'et.Idtriaje', '=', 'Atenciones.IdTriajeIngreso');
                                $q->leftjoin(
                                    DB::raw("(SELECT * FROM SISJAEN.dbo.em_signos_vitales AS esv1 WHERE esv1.IdSigno = (SELECT MAX(esv2.IdSigno) FROM SISJAEN.dbo.em_signos_vitales AS esv2 WHERE esv2.IdIngreso = esv1.IdIngreso)) as esv"),
                                    'esv.IdIngreso', '=', 'et.IdIngreso')
                                    ->selectRaw('
                                        esv.Presion AS Presion,
                                        esv.Temp AS Temperatura,
                                        esv.Sato2 AS Saturacion,
                                        esv.Fr AS FrecuenciaRespiratoria,
                                        esv.Fc AS FrecuenciaCardiaca
                                    ');
                            } else {
                                $q->leftjoin(
                                    //DB::raw('(SELECT TOP 1 * FROM SISJAEN.dbo.enf_signos_vitales AS enfsv1 WHERE enfsv1.IdAtencion = Atenciones.IdAtencion ORDER BY enfsv1.IdSignoVital DESC) AS enfsv'),
                                    DB::raw('(SELECT * FROM SISJAEN.dbo.enf_signos_vitales AS enfsv1 WHERE enfsv1.IdSignoVital = ( SELECT MAX(IdSignoVital)  FROM SISJAEN.dbo.enf_signos_vitales AS enfsv2 WHERE enfsv2.IdSignoVital = enfsv1.IdSignoVital )) AS enfsv'),
                                    'enfsv.IdAtencion', '=', 'Atenciones.IdAtencion'
                                )
                                ->selectRaw('
                                    enfsv.Presion AS Presion,
                                    enfsv.Temp AS Temperatura,
                                    enfsv.Sato2 AS Saturacion,
                                    enfsv.Fr AS FrecuenciaRespiratoria,
                                    enfsv.Fc AS FrecuenciaCardiaca
                                ');
                            }
                        }
                    })
                    ->when(($request->fecha_desde || $request->fecha_hasta), function($q) use ($request, $parametroFecha) {
                        if ($request->fecha_desde && $request->fecha_hasta) {
                            $q->whereDate($parametroFecha, '>=', $request->fecha_desde)
                            ->whereDate($parametroFecha, '<=', $request->fecha_hasta);
                        }else if($request->desde){
                            $q->whereDate($parametroFecha, '>=', $request->fecha_desde);
                        }else $q->whereDate($parametroFecha, '<=', $request->fecha_hasta);
                        
                    })
                    ->orderBy('Atenciones.IdAtencion');

                    
        return $data;
    }

    function getGroupedDxSubquery($IdClasificacionDx, $tipo) {

        $subquery = DB::table('AtencionesDiagnosticos as ad')
            ->leftJoin('Diagnosticos as d', 'd.IdDiagnostico', '=', 'ad.IdDiagnostico')
            ->selectRaw("
                d.CodigoCIE10 AS Dx,
                ROW_NUMBER() OVER (PARTITION BY ad.IdAtencion ORDER BY ad.idordenDx) AS rn,
                ad.IdAtencion
            ")
            ->where('ad.IdClasificacionDx', $IdClasificacionDx); // 2, 3

        return DB::table(DB::raw("({$subquery->toSql()}) AS subquery"))
            ->mergeBindings($subquery)
            ->selectRaw("
                MAX(CASE WHEN rn = 1 THEN Dx END) AS DX_{$tipo}_1,
                MAX(CASE WHEN rn = 2 THEN Dx END) AS DX_{$tipo}_2,
                MAX(CASE WHEN rn = 3 THEN Dx END) AS DX_{$tipo}_3,
                MAX(CASE WHEN rn = 4 THEN Dx END) AS DX_{$tipo}_4,
                MAX(CASE WHEN rn = 5 THEN Dx END) AS DX_{$tipo}_5,
                MAX(CASE WHEN rn = 6 THEN Dx END) AS DX_{$tipo}_6,
                MAX(CASE WHEN rn = 7 THEN Dx END) AS DX_{$tipo}_7,
                MAX(CASE WHEN rn = 8 THEN Dx END) AS DX_{$tipo}_8,
                IdAtencion
            ")
            ->where('rn', '<=', 8)
            ->groupBy('IdAtencion');
    }

    function getEstanciaGroupedSubquery()
    {
        $subquery = DB::table('AtencionesEstanciaHospitalaria as est')
            ->leftJoin('Servicios as s', 's.IdServicio', '=', 'est.IdServicio')
            ->leftJoin('Medicos as ordena', 'ordena.IdMedico', '=', 'est.IdMedicoOrdenaOrigen')
            ->leftJoin('Empleados as medOrdena', 'medOrdena.IdEmpleado', '=', 'ordena.IdEmpleado')
            ->leftJoin('Medicos as recibe', 'recibe.IdMedico', '=', 'est.IdMedicoOrdena')
            ->leftJoin('Empleados as medRecibe', 'medRecibe.IdEmpleado', '=', 'recibe.IdEmpleado')
            ->leftJoin('Diagnosticos as d', 'd.IdDiagnostico', '=', 'est.IdDiagnostico')
            ->selectRaw("
                s.Nombre as servicio,
                CONCAT(FORMAT(est.FechaOcupacion, 'yyyy-MM-dd'), ' ', est.HoraOcupacion) as FechaOcupacion,
                CONCAT(FORMAT(est.FechaDesocupacion, 'yyyy-MM-dd'), ' ', est.HoraDesocupacion) as FechaDesocupacion,
                CONCAT(medOrdena.ApellidoPaterno,' ',medOrdena.ApellidoMaterno,' ',medOrdena.Nombres) as medicoOrdena,
                CONCAT(medRecibe.ApellidoPaterno,' ',medRecibe.ApellidoMaterno,' ',medRecibe.Nombres) as medicoRecibe,
                d.CodigoCIE10 as dx,
                ROW_NUMBER() OVER (PARTITION BY est.IdAtencion ORDER BY est.Secuencia) as rn,
                est.IdAtencion
            ");

        return DB::table(DB::raw("({$subquery->toSql()}) as subquery"))
            ->mergeBindings($subquery)
            ->selectRaw("
                MAX(CASE WHEN rn = 1 THEN servicio END) AS EST_SERVICIO_1,
                MAX(CASE WHEN rn = 1 THEN FechaOcupacion END) AS EST_FECHA_ING_1,
                MAX(CASE WHEN rn = 1 THEN FechaDesocupacion END) AS EST_FECHA_EGR_1,
                MAX(CASE WHEN rn = 1 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_1,
                MAX(CASE WHEN rn = 1 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_1,
                MAX(CASE WHEN rn = 1 THEN dx END) AS DX_1,
                MAX(CASE WHEN rn = 2 THEN servicio END) AS EST_SERVICIO_2,
                MAX(CASE WHEN rn = 2 THEN FechaOcupacion END) AS EST_FECHA_ING_2,
                MAX(CASE WHEN rn = 2 THEN FechaDesocupacion END) AS EST_FECHA_EGR_2,
                MAX(CASE WHEN rn = 2 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_2,
                MAX(CASE WHEN rn = 2 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_2,
                MAX(CASE WHEN rn = 2 THEN dx END) AS DX_2,
                MAX(CASE WHEN rn = 3 THEN servicio END) AS EST_SERVICIO_3,
                MAX(CASE WHEN rn = 3 THEN FechaOcupacion END) AS EST_FECHA_ING_3,
                MAX(CASE WHEN rn = 3 THEN FechaDesocupacion END) AS EST_FECHA_EGR_3,
                MAX(CASE WHEN rn = 3 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_3,
                MAX(CASE WHEN rn = 3 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_3,
                MAX(CASE WHEN rn = 3 THEN dx END) AS DX_3,
                MAX(CASE WHEN rn = 4 THEN servicio END) AS EST_SERVICIO_4,
                MAX(CASE WHEN rn = 4 THEN FechaOcupacion END) AS EST_FECHA_ING_4,
                MAX(CASE WHEN rn = 4 THEN FechaDesocupacion END) AS EST_FECHA_EGR_4,
                MAX(CASE WHEN rn = 4 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_4,
                MAX(CASE WHEN rn = 4 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_4,
                MAX(CASE WHEN rn = 4 THEN dx END) AS DX_4,
                MAX(CASE WHEN rn = 5 THEN servicio END) AS EST_SERVICIO_5,
                MAX(CASE WHEN rn = 5 THEN FechaOcupacion END) AS EST_FECHA_ING_5,
                MAX(CASE WHEN rn = 5 THEN FechaDesocupacion END) AS EST_FECHA_EGR_5,
                MAX(CASE WHEN rn = 5 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_5,
                MAX(CASE WHEN rn = 5 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_5,
                MAX(CASE WHEN rn = 5 THEN dx END) AS DX_5,
                MAX(CASE WHEN rn = 6 THEN servicio END) AS EST_SERVICIO_6,
                MAX(CASE WHEN rn = 6 THEN FechaOcupacion END) AS EST_FECHA_ING_6,
                MAX(CASE WHEN rn = 6 THEN FechaDesocupacion END) AS EST_FECHA_EGR_6,
                MAX(CASE WHEN rn = 6 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_6,
                MAX(CASE WHEN rn = 6 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_6,
                MAX(CASE WHEN rn = 6 THEN dx END) AS DX_6,
                MAX(CASE WHEN rn = 7 THEN servicio END) AS EST_SERVICIO_7,
                MAX(CASE WHEN rn = 7 THEN FechaOcupacion END) AS EST_FECHA_ING_7,
                MAX(CASE WHEN rn = 7 THEN FechaDesocupacion END) AS EST_FECHA_EGR_7,
                MAX(CASE WHEN rn = 7 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_7,
                MAX(CASE WHEN rn = 7 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_7,
                MAX(CASE WHEN rn = 7 THEN dx END) AS DX_7,
                MAX(CASE WHEN rn = 8 THEN servicio END) AS EST_SERVICIO_8,
                MAX(CASE WHEN rn = 8 THEN FechaOcupacion END) AS EST_FECHA_ING_8,
                MAX(CASE WHEN rn = 8 THEN FechaDesocupacion END) AS EST_FECHA_EGR_8,
                MAX(CASE WHEN rn = 8 THEN medicoOrdena END) AS EST_MEDICO_DERIVA_8,
                MAX(CASE WHEN rn = 8 THEN medicoRecibe END) AS EST_MEDICO_RECIBE_8,
                MAX(CASE WHEN rn = 8 THEN dx END) AS DX_8,
                IdAtencion
            ")
            ->where('rn', '<=', 8)
            ->groupBy('IdAtencion');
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

        if($request->tipoServicio == 'H')$archivoName = 'Hospitalizacion.xlsx';
        if($request->tipoServicio == 'E')$archivoName = 'Emergencia.xlsx';
        $data = $this->getRecortsHospitalizacion2($request);
        $view =  view('emergencia::reports.diagnostico.reportExcel', ['atenciones' => $data->get()->toArray(), 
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
}
