<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Alta;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\AtencionEmergencia;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Negocios\AltaAdmin;
// use App\SIGH\Negocios\AtencionAlta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AltaRequest;
use Modules\Emergencia\Http\Requests\AltaRevertirRequest;
use Modules\Emergencia\Http\Requests\AtencionEmergenciaRequest;
use Modules\Emergencia\Http\Requests\HistoriaEmergenciaRequest;
use Modules\Emergencia\Http\Requests\PreAltaRequest;
use Modules\Emergencia\Http\Resources\ConsultaEmergenciaResource;
use Modules\Emergencia\Http\Resources\AltaResource;
use Modules\Emergencia\Http\Resources\AtencionDiagnosticoResource;
use Modules\Emergencia\Http\Resources\AtencionEnRecetaResource;
use Modules\Emergencia\Http\Resources\AtencionFormResource;
use Modules\Emergencia\Http\Resources\AtencionInfoEvoResource;
use Modules\Emergencia\Http\Resources\AtencionInfoResource;
use Modules\Emergencia\Http\Resources\AtencionResource;
use Modules\Emergencia\Http\Resources\AtencionShowInConsultaResource;
use Modules\Emergencia\Http\Resources\EstanciasInfoResource;
use Modules\Emergencia\Http\Resources\HistoriaEmergenciaResource;
use Modules\Emergencia\Http\Resources\IngresoFullResource;
use Modules\Emergencia\Http\Resources\PreAltaResource;
use Modules\Emergencia\Models\AtencionAlta;
use Modules\Emergencia\Models\HistoriaEmergencia;
use Modules\Emergencia\Models\Triaje;
use Modules\Emergencia\Models\TriajeDiagnostico;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Emergencia\Models\FuncionBiologica;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'FuenteFinanciamiento',
            'ServicioEgreso',
            'Paciente.TipoNumeracion',
            'Estancias.Servicio',
            'Cuenta.Estado',
            'Cuenta.UsuarioCrea',
            'EstanciaActual.Servicio',
            'EstanciaActual.MedicoRecibe.Empleado',
        ])
        ->when($request->IdTipoServicio, function($query) use($request) {
            $query->where('IdTipoServicio', $request->IdTipoServicio);
        }, function($query){
            $query->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS, TipoServicio::HOSPITALIZACION]);
        })
        ->where('EsPacienteExterno', '<>', 1);

        $query->when($request->Fecha, function($query) use($request){
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });

        // $query->when($request->IdServicio, function($query) use($request){
        //     return $query->where('IdServicioEgreso', $request->IdServicio);
        // });

        $query->when($request->SoloSinEgreso==='1', function($q) {
            $q->where('FechaEgreso');
        });

        $query->when($request->IdServicio, function($q) use($request){
            $q->whereHas('EstanciaActual', function($q) use($request){
                return $q->where('IdServicio', $request->IdServicio);
            });
        });

        $query->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use($request){
            return $query->where('IdCuentaAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor=='NroHistoriaClinica' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });

        $data = $query->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($request->itemsPerPage?? 10)
        // ->get()
        ;

        return AtencionResource::collection($data);
    }

    public function show(Atencion $atencion)
    {
        $data = new AtencionFormResource($atencion);
        return $data;
    }

    public function showInConsulta(Atencion $atencion)
    {
        return new AtencionShowInConsultaResource($atencion);
    }

    public function showInAlta(Atencion $atencion)
    {
        $atencion->load([
            'paciente',
            'diagnosticosEgreso.diagnostico',
            'diagnosticosEgreso.subClasificacionDx',
            'diagnosticosEgreso.ordenDx',
        ]);
        return new AltaResource($atencion);
    }

    public function destroy($id)
    {
        dd('destroy', $id);
    }

    // public function info(Atencion $atencion)
    // {
    //     $atencion->load([
    //         'Estancias',
    //         'Estancias.Servicio',
    //         'Estancias.Diagnostico',
    //         'Estancias.MedicoRecibe.Empleado',
    //         'Estancias.MedicoEnvia.Empleado',
    //         'Estancias.Cama',
    //         'Estancias.Cama.ServicioPropietario',
    //         'Estancias.Cama.ServicioUbicacionActual',
    //         'Estancias.Cama.TipoCama',
    //         'Estancias.Cama.EstadoCama',

    //         'AtencionDiagnosticos',
    //         'AtencionDiagnosticos.Diagnostico',
    //         'AtencionDiagnosticos.SubClasificacionDx',
    //         'AtencionDiagnosticos.OrdenDx',

    //         'Evoluciones' => function($query){
    //             return $query->with([
    //                 'Servicio',
    //                 'Medico.Empleado',

    //                 'EvolucionDiagnosticos.Diagnostico',
    //                 'EvolucionDiagnosticos.OrdenDx',
    //                 'EvolucionDiagnosticos.SubClasificacionDx',

    //                 'EvolucionDietas.TipoRacion',
    //                 'EvolucionDietas.Consistencia',
    //                 'EvolucionDietas.DietaTipo1',
    //                 'EvolucionDietas.DietaTipo2',

    //                 'RecetasFarm',
    //                 'RecetasFarm.Estado',
    //                 'RecetasFarm.PuntoCarga',
    //                 'RecetasFarm.Detalles.Item',

    //                 'RecetasServ',
    //                 'RecetasServ.Estado',
    //                 'RecetasServ.PuntoCarga',
    //                 'RecetasServ.Detalles.Item',

    //                 'EvolucionInterconsultas.EspecialidadSolicitante',
    //                 'EvolucionInterconsultas.EspecialidadSolicitada',
    //                 'EvolucionInterconsultas.MedicoSolicitante.Empleado',
    //                 'EvolucionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

    //                 'SignoVital',


    //                 'Procedimientos.Producto',
    //                 'Procedimientos.Diagnostico',
    //                 'EvolucionIndicaciones',
    //                 'EvolucionFuncionBiologica',
    //             ]);
    //         },
    //     ]);
    //     return new AtencionInfoResource($atencion);
    // }
    public function info(Atencion $atencion)
    {
        $atencion->load([
            'Estancias' => function ($q) {
                $q->with([
                    'Servicio.Especialidad',
                    'Diagnostico',
                    'MedicoRecibe.Empleado',
                    'MedicoEnvia.Empleado',
                    'Cama.ServicioActual.Especialidad',
                    'Cama.TipoCama',
                    'Cama.EstadoCama',
                    'SignosVitales',
                    'SignosVitalesObs',
                ]);
            },

            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'Evoluciones' => function ($query) {
                $query->with([
                    'Servicio.Especialidad',
                    'Medico.Empleado',

                    'EvolucionDiagnosticos.Diagnostico',
                    'EvolucionDiagnosticos.OrdenDx',
                    'EvolucionDiagnosticos.SubClasificacionDx',

                    'EvolucionDietas.TipoRacion',
                    'EvolucionDietas.Consistencia',
                    'EvolucionDietas.DietaTipo1',
                    'EvolucionDietas.DietaTipo2',

                    'RecetasFarm.Estado',
                    'RecetasFarm.PuntoCarga',
                    'RecetasFarm.Detalles.Item',
                    'RecetasFarm.Detalles.Diagnostico',
                    'RecetasFarm.Detalles.FrecuenciaModel',
                    'RecetasFarm.Detalles.Via',

                    'RecetasServ.Estado',
                    'RecetasServ.PuntoCarga',
                    'RecetasServ.Detalles.Item',
                    'RecetasServ.Detalles.Diagnostico',

                    'RecetasServ.OrdenLab',

                    'EvolucionInterconsultas.EspecialidadSolicitante',
                    'EvolucionInterconsultas.EspecialidadSolicitada',
                    'EvolucionInterconsultas.MedicoSolicitante.Empleado',
                    'EvolucionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

                    'SignoVital',
                    'Procedimientos.Producto',
                    'Procedimientos.Diagnostico',

                    'EvolucionIndicaciones',
                    'EvolucionFuncionBiologica',
                ]);
            },

            // Relaciones adicionales usadas en AtencionInfoResource
            'Paciente.CentroPobladoDomicilio',
            'Paciente.CentroPobladoNacimiento',
            'Paciente.CentroPobladoProcedencia',
            'Paciente.Sexo',
            'Paciente.Procedencia',
            'Paciente.GradoInstruccion',
            'Paciente.EstadoCivil',
            'Paciente.DocIdentidad',
            'Paciente.Ocupacion',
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

            'Cuenta.Estado',
            'MedicoIngreso.Empleado',
            'MedicoEgreso.Empleado',
            'ServicioIngreso',
            'ServicioEgreso',
            'DestinoAtencion',
            'TipoAlta',
            'Gravedad',
            'Origen',
            'TipoServicio',
            'fuenteFinanciamiento',
            'tipoFinanciamiento',
            'CamaEgreso',
            'EstanciaActual.Servicio.Especialidad',
            'EstanciaActual.MedicoRecibe.Empleado',
            'EstanciaActual.MedicoEnvia.Empleado',
            'EstanciaActual.Cama.ServicioActual.Especialidad',
            /*'EmerHosp.Evoluciones',
            'EmerHosp.Estancias',
            'EmerHosp.AtencionH',
            'EmerHosp.AtencionE',*/

            // Datos adicionales y sus relaciones
            'DatosAdicionales.EstablecimientoOrigen',
            'DatosAdicionales.TipoReferenciaOrigen',
            'DatosAdicionales.SisFiliacion',
            'datosAdicionalesAlta',
            'AtencionEmergencia.CausaExternaMorbilidad',
            'AtencionEmergencia.LugarEvento',
            'AtencionEmergencia.TipoEvento',
            'AtencionEmergencia.Seguridad',
            'AtencionEmergencia.RelacionAgresorVictima',
            'AtencionEmergencia.ClaseAccidente',
            'AtencionEmergencia.TipoVehiculo',
            'AtencionEmergencia.TipoTransporte',
            'AtencionEmergencia.UbicacionLesionado',
            'AtencionEmergencia.PosicionLesionadoALAB',
            'AtencionEmergencia.GrupoOcupacionalALAB',
            'AtencionEmergencia.TipoAgenteAGAN',

            'EvolucionActual',
            'triajeIngreso.Ingreso.SignosVitales',
            'AtencionAlta.Atencion.AtencionDiagnosticosEgreso.Diagnostico',
            'AtencionAlta.Atencion.AtencionDiagnosticosEgreso.SubClasificacionDx',
            'AtencionAlta.Atencion.AtencionDiagnosticosEgreso.OrdenDx',
            'AtencionAlta.Atencion.ServicioEgreso',
            'AtencionAlta.Atencion.CamaEgreso',
            'AtencionAlta.Atencion.MedicoEgreso.Empleado',
            'AtencionAlta.Atencion.DestinoAtencion',
            'AtencionAlta.Atencion.TipoAlta',
        ]);

        return new AtencionInfoResource($atencion);
    }

    public function infoEstancias(Atencion $atencion)
    {
        $estancias = $atencion->estancias()
        ->with(['servicio', 'medicoOrdena.empleado'])
        ->orderBy('Secuencia', 'desc')->get();
        return EstanciasInfoResource::collection($estancias);
    }

    public function showEnReceta(Atencion $atencion)
    {
        $data = new AtencionEnRecetaResource($atencion);
        return $data;
    }

    // ANAMNESIS
    public function getConsultaEmergencia(Atencion $atencion)
    {
        $atencionEmergencia = AtencionEmergencia::firstWhere('IdAtencion', $atencion->IdAtencion);
        return new ConsultaEmergenciaResource($atencionEmergencia);
    }

    public function saveConsultaEmergencia(AtencionEmergenciaRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionEmergencia = AtencionEmergencia::firstWhere('IdAtencion', $atencion->IdAtencion);
            $atencionEmergencia->IdMedico = $request->IdMedico;
            $atencionEmergencia->FechaRegistro = Carbon::parse($request->FechaRegistro);

            $atencionEmergencia->TE = $request->TE;
            $atencionEmergencia->Motivo = $request->Motivo;
            $atencionEmergencia->Relato = $request->Relato;
            $atencionEmergencia->Antecedentes = $request->Antecedentes;
            $atencionEmergencia->EFGeneral = $request->EFGeneral;
            $atencionEmergencia->EFRespiratorio = $request->EFRespiratorio;
            $atencionEmergencia->EFCardiovascular = $request->EFCardiovascular;
            $atencionEmergencia->EFAbdomen = $request->EFAbdomen;
            $atencionEmergencia->EFNeurologico = $request->EFNeurologico;
            $atencionEmergencia->EFGentouriano = $request->EFGentouriano;
            $atencionEmergencia->EFLocomotor = $request->EFLocomotor;
            $atencionEmergencia->Otros = $request->Otros;
            $atencionEmergencia->Evolucion = $request->Evolucion;
            $atencionEmergencia->save();
            // return new ConsultaEmergenciaResource($atencionEmergencia);
            DB::connection('sigh')->commit();
            return new ConsultaEmergenciaResource($atencionEmergencia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveAlta(AltaRequest $request, Atencion $atencion)
    {
        $alta = $atencion->AtencionAlta;
        DB::connection('sigh')->beginTransaction();
        try {
            $alta->saveData($request);
            // return new AltaResource($alta);
            DB::connection('sigh')->commit();
            return new AltaResource($alta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteAlta(AltaRevertirRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $data['success'] = $atencion->AtencionAlta->deleteData($request);
            // return response()->json(['data' => $data]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getTriaje(Atencion $atencion)
    {
        $triaje = $atencion->triajeIngreso;

        return new IngresoFullResource($triaje->ingreso);
    }


    public function evoluciones(Atencion $atencion)
    {
        $atencion->load([
            'Evoluciones.Servicio',
            'Evoluciones.Medico.Empleado',
            'EvolucionDiagnosticos.Diagnostico',
            'EvolucionDiagnosticos.OrdenDx',
            'EvolucionDiagnosticos.SubClasificacionDx',

            'EvolucionDietas.TipoRacion',
            'EvolucionDietas.Consistencia',
            'EvolucionDietas.DietaTipo1',
            'EvolucionDietas.DietaTipo2',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'EvolucionPrescripciones',

            'Interconsultas.EspecialidadSolicitante',
            'Interconsultas.EspecialidadSolicitada',
            'Interconsultas.MedicoSolicitante.Empleado',
            'Interconsultas.MedicoSolicitado.Empleado',
            'Interconsultas.TipoInterconsulta',
            'Interconsultas.InterconsultaDiagnosticos.Diagnostico',


        ]);

        // return $atencion;

        return new AtencionInfoEvoResource($atencion);
    }

    public function getPreAlta(Atencion $atencion)
    {
        return new PreAltaResource($atencion->alta);
    }

    public function savePreAlta(PreAltaRequest $request)
    {
        DB::beginTransaction();
        try {
            $alta = Alta::updateOrCreate(
                ['IdAtencion' => $request->IdAtencion],
                [
                    'IdAtencion' => $request->IdAtencion,
                    'IdDestino' => $request->IdDestino,
                    'IdTipo' => $request->IdTipo,
                    'IdCondicion' => $request->IdCondicion,
                    'IdMedico' => $request->IdMedico,
                    'Fecha' => $request->Fecha,
                    'Pronostico' => $request->Pronostico,
                    'OpQuirurgicas' => $request->OpQuirurgicas,
                ]
            );
            // return new PreAltaResource($alta);
            DB::commit();
            return new PreAltaResource($alta);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function historiaOld(Request $request, Atencion $atencion)
    {
        $viewHeader = view('emergencia::reports.common.header')->render();
        $view = view('emergencia::reports.atencion.historia', compact('atencion'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function historia(Request $request, Atencion $atencion)
    {
        $atencion->load([
            'AtencionDiagnosticosEgreso.Diagnostico',
            'AtencionDiagnosticosEgreso.SubClasificacionDx',
        ]);

        $evolucion = $atencion->EvolucionCero;
        $countEvoluciones = count($atencion->Evoluciones);
        $funcionesBiologicas = FuncionBiologica::where('Activo',True)->get();

        $evolucion->load([
            'EvolucionDiagnosticos.Diagnostico',
            'EvolucionDiagnosticos.SubClasificacionDx',
            'RecetasDetallesServ.Item',
            'RecetasDetallesServ.Diagnostico',
            'RecetasDetallesServ.RecetaServ.PuntoCarga',
            'Interconsultas.EspecialidadSolicitada',
            'Interconsultas.MotivoInterconsulta',

            'RecetasDetallesFarm.Item',
            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',

            'EvolucionFuncionBiologica.FuncionBiologica',
            'EvolucionFuncionBiologica.FbValor',

        ]);

        $view = view('emergencia::reports.historia', compact('atencion', 'evolucion','countEvoluciones','funcionesBiologicas'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $evolucion->Medico->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        // $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function papeleta(Request $request, Atencion $atencion)
    {
        $view = view('emergencia::reports.papeleta', compact('atencion'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function epicrisis(Atencion $atencion, Request $request)
    {
        $view = view('emergencia::reports.epicrisis', compact('atencion'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function generaEpicrisis(Atencion $atencion)
    {
        $viewHeader = view('emergencia::reports.epicrisis.header')->render();
        $viewFooter = view('emergencia::reports.epicrisis.footer')->render();
        // return $viewHeader;

        $view = view('emergencia::reports.epicrisis.index', compact('atencion'));
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '40mm');
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->setOption('footer-html', $viewFooter);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function informeAlta(Request $request, Atencion $atencion)
    {
        $view = view('emergencia::reports.informe-alta', compact('atencion'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function updateTriaje(Request $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $subClasificacionesDx = SubClasificacionDx::all();

            // Actualiza diagnosticos de ingreso
            $diagnosticosIngreso = collect($request->diagnosticos)->map(function($row) use($subClasificacionesDx) {
                $subClasificacionDx = $subClasificacionesDx->firstWhere('IdSubclasificacionDx', $row['IdSubclasificacionDx']);
                return new AtencionDiagnostico([
                    'IdClasificacionDx' => $subClasificacionDx->IdClasificacionDx,
                    'IdDiagnostico' => $row['IdDiagnostico'],
                    'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                    'idordenDx' => $row['IdOrdenDx'],
                    // 'labConfHIS' => null,
                    // 'GrupoHIS' => 0,
                    // 'SubGrupoHIS' => 0,
                ]);
            });


            $atencion->diagnosticosIngreso()->delete();
            $atencion->diagnosticosIngreso()->saveMany($diagnosticosIngreso);

            $atencion->load([
                'DiagnosticosIngreso.Diagnostico',
                'DiagnosticosIngreso.SubClasificacionDx',
                'DiagnosticosIngreso.OrdenDx',
            ]);

            // Actualiza diagnosticos del triaje
            $triaje = $request->IdTriaje? Triaje::find($request->IdTriaje): null;
            if($triaje) {
                $diagnosticosTriaje = collect($request->diagnosticos)->map(function($row) use($subClasificacionesDx) {
                    return new TriajeDiagnostico([
                        'IdDiagnostico' => $row['IdDiagnostico'],
                        'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                        'IdOrdenDx' => $row['IdOrdenDx'],
                    ]);
                });
                $triaje->triajeDiagnosticos()->delete();
                $triaje->triajeDiagnosticos()->saveMany($diagnosticosTriaje);
            }

            $data['diagnosticosIngreso'] = AtencionDiagnosticoResource::collection($atencion->DiagnosticosIngreso);
            // return response()->json(['data' => $data]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getHistoriaEmergencia(Atencion $atencion)
    {
        $historia = $atencion->HistoriaEmergencia;
        if($historia->IdHistoria==null){
            $historia->llenarConPrimeraEvolucion();
        }
        return new HistoriaEmergenciaResource($historia);
    }

    public function getHistoriaEmergenciaRegenerar(Atencion $atencion)
    {
        $historia = $atencion->HistoriaEmergencia;
        $historia->llenarConPrimeraEvolucion();
        return new HistoriaEmergenciaResource($historia);
    }

    public function saveHistoriaEmergencia(HistoriaEmergenciaRequest $request, Atencion $atencion)
    {
        $historia = $atencion->HistoriaEmergencia;
        DB::beginTransaction();
        try {
            $historia = $historia->saveData($request);
            // return new HistoriaEmergenciaResource($historia);
            DB::commit();
            return new HistoriaEmergenciaResource($historia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }

        return $atencion;
    }

    public function deleteHistoriaEmergencia(Atencion $atencion)
    {
        $historia = HistoriaEmergencia::firstWhere('IdAtencion', $atencion->IdAtencion);
        DB::beginTransaction();
        try {
            $deleted = $historia->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }

        return $atencion;
    }

    public function recibirPaciente(Request $request, Atencion $atencion)
    {
        $request->validate([
            'IdMedico' => 'required'
        ]);
        // Validar que el paciente tenga cama asignada
        if (!$atencion->estanciaActual || !$atencion->estanciaActual->cama || !$atencion->estanciaActual->cama->exists) {
            return response()->json(['message' => 'El paciente no tiene una cama asignada'], 422);
        }
        // En Movimiento CAmbiar esta validacion

        DB::connection('sigh')->beginTransaction();
        try {
            $estancia = Estancia::find($request->IdEstancia);
            $estancia->ocupar($request->IdMedico);
            // return new AtencionResource($atencion);
            DB::connection('sigh')->commit();
            return new AtencionResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function informeMedico(Request $request, Atencion $atencion)
    {
        $title = 'INFORME MÉDICO';
        $view = view('emergencia::reports.informe-medico', compact('atencion','title'))->render();
        //if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function historiaAll(Request $request, Atencion $atencion)
    {
        $atencion->load([
            'AtencionDiagnosticosEgreso.Diagnostico',
            'AtencionDiagnosticosEgreso.SubClasificacionDx',
        ]);

        //$evolucion = $atencion->EvolucionCero;
        $evoluciones = $atencion->Evoluciones;

        //$evolucion->load([
        $evoluciones->load([
            'EvolucionDiagnosticos.Diagnostico',
            'EvolucionDiagnosticos.SubClasificacionDx',
            'RecetasDetallesServ.Item',
            'RecetasDetallesServ.Diagnostico',
            'RecetasDetallesServ.RecetaServ.PuntoCarga',
            'Interconsultas.EspecialidadSolicitada',
            'Interconsultas.MotivoInterconsulta',

            'RecetasDetallesFarm.Item',
            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',

        ]);

        $evoluciones->sortBy('IdEvolucion');

        $view = view('emergencia::reports.historiaAll', compact('atencion', 'evoluciones'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', ''/*$evolucion->Medico->Empleado->ApellidosNombres*/);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        // $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
}
