<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Carbon\Carbon;
use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use Modules\Common\Models\Rol;
use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Medico;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Parametro;
use Modules\Laboratorio\Models\v1\Orden;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Laboratorio\Models\v1\Examen;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Modules\Facturacion\Models\OrdenServicioPago;
use Modules\Common\Models\Parametro as ModelsParametro;
use Modules\ConsultaExterna\Http\Requests\EgresoRequest;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionResource;
use Modules\ConsultaExterna\Http\Resources\ConsultaResource;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\ConsultaExterna\Http\Requests\AnularEgresoRequest;
use Modules\ConsultaExterna\Http\Requests\ConsultaSaveRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionShowResource;

use Modules\ConsultaExterna\Http\Resources\AtencionesLabResource;
use Modules\ConsultaExterna\Http\Requests\OdontoEvaluacionRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionConsultaResource;

use Modules\ConsultaExterna\Http\Resources\AtencionHistorialResource;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Models\TiempoAtencion;
use Modules\Odonto\Http\Resources\EvaluacionShowResource as OdontoEvaluacionResource;


class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $empleado = Empleado::find(auth()->id());
        $IdMedico = $empleado->Medico->IdMedico ?? 0;

        $query = Atencion::with([
            'FuenteFinanciamiento',
            'ServicioIngreso',
            'Paciente.TipoNumeracion',
            'Estancias.Servicio',
            'Cuenta.Estado',
            'Cuenta.UsuarioCrea',
            'Estado',
            'AtencionCe',
            'MedicoIngreso.Empleado',
            'Firma',
            'DatosAdicionales.RecibirPacienteRefcon',
            'HisAtencion.Estado',
        ])
            ->whereHas('servicioIngreso', function ($q) {
                $q->where('EsAnatomiaPatologica', null);
            })
            ->where('IdTipoServicio', [TipoServicio::CONSULTA_EXTERNA])
            ->where('EsPacienteExterno', '<>', 1)
            ->whereHas('ServicioIngreso', function ($q) {
                $q->where('TopicoAmbulatorio', '<>', 1)
                ->where(function ($query) {
                    $query->where('EsTerapia', '<>', 1)
                            ->orWhereNull('EsTerapia');
                });
                $q->where('EsProcedimiento', false);
            });

        $query->when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });

        $query->when($request->IdServicio, function ($query) use ($request) {
            return $query->where('IdServicioIngreso', $request->IdServicio);
        });

        $query->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->where('IdCuentaAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });

        if (!$this->esAuditoreCe()) {
            $query->where('IdMedicoIngreso', $IdMedico);
        }

        $sort = $request->Orden ? strtolower($request->Orden) : 'desc';

        $data = $query
            ->orderBy('FechaIngreso', $sort)
            ->orderBy('HoraIngreso', $sort)
            ->paginate($request->itemsPerPage ?? 10);




        return AtencionResource::collection($data);
    }

    public function esAuditoreCe()
    {
        $empleado = Empleado::find(auth()->id());
        if ($empleado == null) return false;

        $rol = $empleado->roles()->where('Roles.IdRol', 1158)->first();
        $ce = $rol ? $rol->BarItems()
            ->where('Clave', 'AtencionesCE')
            ->wherePivot('Consultar', 1)
            ->first() : null;
        return $ce ? true : false;
    }

    public function show(Atencion $atencion)
    {
        $atencion->load([
            // Relaciones directas
            'Cuenta.Estado',
            'TipoServicio',
            'origen',
            'ServicioIngreso.PuntoCarga',
            'ServicioIngreso',
            'ServicioIngreso.CodigoPrestacional',
            'ServicioIngreso.Especialidad',
            'MedicoIngreso.Empleado',
            'Paciente.CentroPobladoDomicilio',
            'Paciente.CentroPobladoNacimiento',
            'Paciente.CentroPobladoProcedencia',
            'Paciente.Sexo',
            'Paciente.Procedencia',
            'Paciente.GradoInstruccion',
            'Paciente.EstadoCivil',
            'Paciente.DocIdentidad',
            'Paciente.ocupacion',
            'Paciente.tipoNumeracion',
            'Paciente.PaisDomicilio',
            'Paciente.PaisProcedencia',
            'Paciente.PaisNacimiento',
            'Paciente.DistritoProcedencia',
            'Paciente.DistritoDomicilio',
            'Paciente.DistritoNacimiento',
            'Paciente.Etnia',
            'Paciente.Idioma',
            'Paciente.condicionMaterna',
            'DatosAdicionales.EstablecimientoOrigen',
            'DatosAdicionales.TipoReferenciaOrigen',
            'DatosAdicionales.SisFiliacion',
            'SisFua',
            'Fua.Estado',
            'ReporteHistoriaCe',
            'HisAtencion.Estado',
            'Referencia.Estado',
            'Contrareferencia.Estado',

            // Estancias y subrelaciones
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            // Diagnósticos
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',
            'AtencionDiagnosticos.HisLab',
            'AtencionDiagnosticos.HisLab2',
            'AtencionDiagnosticos.HisLab3',

            // Recetas Farmacológicas
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Via',
            'RecetasFarm.Detalles.FrecuenciaModel',
            'RecetasFarm.Detalles.diagnostico',

            // Recetas Servicios
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.OrdenLab',
            'RecetasServ.Detalles.Item',
            'RecetasServ.Detalles.diagnostico',

            // Procedimientos solicitados
            'SolicitudesProcedimientos.Producto',
            'SolicitudesProcedimientos.Diagnostico',

            // Procedimientos ejecutados
            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
            'Procedimientos.SubClasificacionDx',
            'Procedimientos.HisLab',
            'Procedimientos.HisLab2',
            'Procedimientos.HisLab3',

            // Interconsultas
            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
            'solicitudesEspecialidades.especialidad',
            'solicitudesEspecialidades.estadoItem',
            'solicitudesEspecialidades.diagnostico',

            // Terapias
            'OrdenesTerapias.Terapia',
            'OrdenesTerapias.Procedimientos',

            // Evaluación Odontológica
            'ultimaOdontoEvaluacion.condicionesDientes.diente',
            'ultimaOdontoEvaluacion.condicionesDientes.condicion',
            'ultimaOdontoEvaluacion.condicionesDientes.seccion',
            'ultimaOdontoEvaluacion.indiceHigieneOral.plantilla',
            'ultimaOdontoEvaluacion.atencion',

            // Archivos
            'files.grupo',

            // Actividades HIS
            'OtrasActividades.Producto',
            'OtrasActividades.SubClasificacionDx',
            'OtrasActividades.HisLab',
            'OtrasActividades.HisLab2',
            'OtrasActividades.HisLab3',

            // Emergencia
            'AtencionEmergencia.CausaExternaMorbilidad',
            'AtencionEmergencia',

            // Triaje
            'atencionCe',
        ]);

        if(request()->ria) {
            TiempoAtencion::registraInicio(TiempoAtencion::TIPO_RECURSO_ATENCION, $atencion->IdAtencion, auth()->id());
        }

        return new AtencionShowResource($atencion);
    }

    public function getConsulta(Atencion $atencion)
    {
        return new AtencionConsultaResource($atencion);
    }


    public function hojaAtencion(Atencion $atencion)
    {
        $view = view('consultaexterna::reports.atencion.hoja_atencion', compact('atencion'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('common::reports.partials.header')->render());
        $pdf->loadHTML(utf8_decode($view));
        return $pdf->inline();
    }

    public function saveEgreso(EgresoRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveEgreso($request);

            TiempoAtencion::registraFin(TiempoAtencion::TIPO_RECURSO_ATENCION, $atencion->IdAtencion, auth()->id());

            // return new EgresoResource($atencion);
            DB::connection('sigh')->commit();
            return new EgresoResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteEgreso(AnularEgresoRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->deleteEgreso();
            DB::connection('sigh')->commit();
            return new EgresoResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveConsulta(ConsultaSaveRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveConsulta($request);
            // return new ConsultaResource($atencion);
            DB::connection('sigh')->commit();
            return new ConsultaResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function historial(Atencion $atencion)
    {
        $atenciones = Atencion::where('IdPaciente', $atencion->IdPaciente)
            ->whereIn('IdTipoServicio', [TipoServicio::CONSULTA_EXTERNA, TipoServicio::EMERGENCIA, TipoServicio::HOSPITALIZACION])
            ->where('IdCuentaAtencion', '<>', $atencion->IdCuentaAtencion)
            ->where('idEstadoAtencion','<>', EstadoAtencion::ANULADO)
            //->whereDate('FechaIngreso', '<', $atencion->FechaIngreso->format('Y-m-d'))
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->with([
                'ServicioIngreso',
                'MedicoIngreso.Empleado',
                //'AtencionCe',
            ])
            ->get();

        return AtencionHistorialResource::collection($atenciones);
    }
    public function historialExamen(Atencion $atencion)
    {
        if (!$atencion->IdPaciente) {
            return response()->json(['error' => 'ID de paciente no válido'], 400);
        }

        $ordenes = Orden::with(['pruebas'])->where('IdPaciente', $atencion->IdPaciente)
            ->orderBy('FechaCreacion', 'desc')
            ->get();

        if ($ordenes->isEmpty()) {
            return response()->json(['message' => 'No hay órdenes registradas para este paciente'], 200);
        }

        return AtencionesLabResource::collection($ordenes);
    }

    public function reporteHis(Request $request)
    {
        $incluyeCpt     = $request->Procedimientos == 'true' ? true : false;
        $incuyeOm       = $request->Ordenes == 'true' ? true : false;
        $incuyeTriaje   = $request->Triaje == 'true' ? true : false;


        $turno = $request->Turno == 'M' ? 'MAÑANA' : 'TARDE';
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico; // Empleado: 1963

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $params = Parametro::where('Tipo', 'DATOS_GENERALES')->get();

        $servicio = Servicio::find($IdServicio);

        $medico = Medico::find($IdMedico);

        $query = Atencion::where('IdServicioIngreso', $IdServicio)
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->whereNotNull('FechaEgreso')
            ->where('IdMedicoIngreso', $IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
                'Paciente.Etnia',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.HisLab',
                'AtencionDiagnosticos.HisLab2',
                'AtencionDiagnosticos.HisLab3',
                'AtencionDiagnosticos.SubClasificacionDx',
            ])
            ->when($incuyeOm == true, function($q){
                $q->with('RecetasDetallesServ.Item');
            })
            ->when($incluyeCpt == true, function($q){
                $q->with(['Procedimientos',
                            'Procedimientos.HisLab',
                            'Procedimientos.HisLab2',
                            'Procedimientos.HisLab3',
                            ]);
            });

        $atenciones = $query->get();
        $view = view('consultaexterna::reports.his.index', compact('atenciones', 'params', 'servicio', 'medico', 'turno', 'fechaInicio', 'fechaFin', 'incluyeCpt','incuyeOm','incuyeTriaje'));
        if ($request->format == 'html') {
            return $view;
        }

        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
        $pdf->loadHTML($view);
        return $pdf->stream("HIS.pdf");
        return $view;
    }



    public function ticket(Request $request, Atencion $atencion)
    {
        $mensajeTriaje = ModelsParametro::findKey('TICKET.Pie_Ticket');

        $usuarioImprime = $request->user? Empleado::find($request->user): null;
        //$usuarioImprime = $usuarioImprime? $usuarioImprime->Usuario: 'Desconocido';
        $usuarioImprime = $usuarioImprime? $usuarioImprime->Nombres.' '.$usuarioImprime->ApellidoPaterno: 'Desconocido';

        $ordenPago = null;

        if ($atencion->TipoFinanciamiento->GeneraPago == 1) {
            $ordenServicioAdmision = $atencion->Cuenta->OrdenesServicio()->first();
            $ordenPago = OrdenServicioPago::where('idOrden', $ordenServicioAdmision->IdOrden)->first();
            // dd($ordenPago->toArray());
        }

        $view = view('consultaexterna::reports.atencion.ticket', compact('atencion', 'mensajeTriaje', 'ordenPago', 'usuarioImprime'))->render();

        if ($request->format == 'html') {
            return $view;
        }

        return TicketGenerator::make($view, 80, 90);
    }

    public function saveEvaluacionOdonto(OdontoEvaluacionRequest $request, Atencion $atencion)
    {
        DB::beginTransaction();
        try {
            $eval = \Modules\Odonto\Models\Evaluacion::find($request->id);
            if (!isset($eval)) {
                $eval = new \Modules\Odonto\Models\Evaluacion();
            }
            $data = $eval->storeOrUpdate($request->all());
            DB::commit();
            return new OdontoEvaluacionResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSincronizaLab(Request $request, Atencion $atencion){

        $query="select  ol.IdOrdenLaboratorio, ol.TipoReferencia, ol.id_atencion,	ol.CodigoReferencia, 	ol.NroHistoriaClinica, 	ol.NroDocumento, ol.IdReceta,	e.IdExamen,
        e.Descripcion, 	ep.IdExamenPlantilla, 	ep.Descripcion, 	ep.codigo, s.IdProducto, cf.MuestraResultado,
        STUFF(( SELECT  ' / ' + p.Resultado
                FROM sisjaen..Pruebas p inner join
                     sisjaen..CargaFua cf on cf.IdExamenPlantilla=ep.IdExamenPlantilla and cf.IdPruebaPlantilla=p.IdPlantilla
                WHERE p.IdExamen = e.IdExamen and cf.Estado=1
                order by  cf.OrdenFua  asc
                FOR XML PATH('')), 1, 3, '') AS Resultado

    from
        SISJAEN..OrdenesLaboratorio ol inner join
        sisjaen..Examenes e on ol.IdOrdenLaboratorio=e.IdOrdenLaboratorio inner join
        sisjaen..ExamenPlantillas ep on ep.IdExamenPlantilla=e.clave_e inner join
        sigh..FactCatalogoServicios s on s.Codigo  COLLATE Modern_Spanish_CI_AS =ep.codigo  COLLATE Modern_Spanish_CI_AS inner join
        sisjaen..Pruebas p on p.IdExamen=e.IdExamen inner join
        sisjaen..CargaFua cf on cf.IdExamenPlantilla=ep.IdExamenPlantilla and cf.IdPruebaPlantilla=p.IdPlantilla

    where
        ol.IdReceta=? or ol.id_atencion=?
    GROUP BY
        ol.IdOrdenLaboratorio,	ol.TipoReferencia, ol.id_atencion,	ol.CodigoReferencia, 	ol.NroHistoriaClinica, 	ol.NroDocumento, ol.IdReceta, 	e.IdExamen,
        e.Descripcion, 	ep.IdExamenPlantilla, 	ep.Descripcion,  ep.codigo,s.idproducto,cf.MuestraResultado";

        DB::beginTransaction();
        try{
            $resultados=DB::select($query,[$request->IdRecetaV, $request->IdAtencion]);


            foreach ($atencion->procedimientos as $procedimiento) {
                $ejecuciones =0;
                $ultima=-1;
                foreach($resultados as $resultado){
                    $hayResultado=false;
                       if($procedimiento->IdProducto==$resultado->IdProducto ){
                          if($resultado->Resultado !==null){
                              $ejecuciones++;
                              $hayResultado=true;
                          } else{
                            $hayResultado=false;
                          }

                          if($hayResultado && $resultado->IdExamen>$ultima){
                            $ultima=$resultado->IdExamen;
                            if($resultado->MuestraResultado !== null){
                                $procedimiento->Resultado=$resultado->Resultado;
                            }
                          }
                       }
                }
                $procedimiento->CantidadEjecutada=$ejecuciones;
                $procedimiento->save();
           }
          DB::commit();
          return AtencionProcedimientoResource::collection($atencion->procedimientos);

        }catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function historia(Request $request, Atencion $atencion)
    {
        $viewHeader = view('reports.common.header-oficio')->render();

        $atencion->load([
            'Diagnosticos.SubClasificacionDx',
            'Diagnosticos.Diagnostico',
            'Procedimientos.Producto',
            'RecetasServ.Detalles.Item',
            'RecetasFarm.Detalles.Item',
            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
        ]);

        // dd($atencion->toArray());

        $view = view('consultaexterna::reports.historia', compact('atencion'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $atencion->MedicoIngreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();

    }
}
