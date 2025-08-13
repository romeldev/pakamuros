<?php

namespace Modules\Obstetricia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\Obstetricia\Http\Resources\AtencionResource;
use Modules\Obstetricia\Http\Resources\AtencionShowResource;
use Modules\Obstetricia\Http\Resources\AtencionPacienteResource;
use Modules\CentroQuirurgico\Http\Resources\SOPSolicitudShowResource;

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

        ])
            ->whereHas('cuenta', function ($query) {
                $query->whereHas('estado', function ($query) {
                    $query->where('IdEstado', '<>', 9);
                });
            })

            ->when($request->IdTipoServicio, function ($query) use ($request) {
                $query->where('IdTipoServicio', $request->IdTipoServicio);
            }, function ($query) {
                $query->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS, TipoServicio::HOSPITALIZACION]);
            })
            //->where('IdTipoServicio', [2, 4]) //emergencia
            ->where('EsPacienteExterno', '<>', 1)
            ->where('idEstadoAtencion', '<>', 0);
        // if ($request->SoloSinEgreso === '1') {
        //     $query->whereHas('cuenta', function ($query) {
        //         $query->whereHas('estado', function ($query) {
        //             $query->whereNotIn('IdEstado', [1, 5, 9]);
        //         });
        //     });
        // }

        $query->when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });
        // $query->when($request->SoloSinEgreso==='1', function($q) {
        //     $q->where('FechaEgreso');
        // });

        $query->when($request->SoloSinEgreso === '1', function ($q) {
            $q->whereNull('FechaEgreso');
        })
            ->when($request->SoloSinEgreso === '0', function ($q) {
                $q->whereNotNull('FechaEgreso');
            });


        // $query->when($request->SoloSinEgreso==='1',function($query) use($request) {
        //     return $query->whereDate('FechaEgreso', $request->SoloSinEgreso);
        // });

        $query->when($request->IdServicio, function ($query) use ($request) {
            return $query->where('IdServicioEgreso', $request->IdServicio);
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

        $data = $query
            ->join('Pacientes', 'Atenciones.IdPaciente', '=', 'Pacientes.IdPaciente') // Únete a la tabla Pacientes
            ->select('Atenciones.*', 'Pacientes.FechaNacimiento') // Selecciona las columnas necesarias
            ->orderBy('Pacientes.FechaNacimiento', 'desc')
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AtencionResource::collection($data);
    }
    public function historial(Atencion $atencion)
    {
        return new AtencionPacienteResource($atencion);
    }
    public function print(SOPSolicitud $solicitud, Request $request) // deprecated
    {
        $raw = $solicitud;
        $solicitud = (new SOPSolicitudShowResource($solicitud))->resolve();
        // $diagnosticos = $solicitud['Diagnosticos'];
        $pdf_config = ["margin_top" => 25, "margin_bottom" => 15];
        if (isset($request->tipo) && $request->tipo == 'consentimiento') {
            $pdf = mpdfclass($pdf_config);
            $pdf->loadHeaderView('pdf.common.header_landscape');
            $html = view('centroquirurgico::pdf.salaOperacion.consentimiento', compact('solicitud', 'raw'));
            $pdf->loadHTML($html);
            return $pdf->stream();
        } else {
            $pdf_config['format'] = 'A5';
            $pdf_config['orientation'] = 'L';
            $pdf = mpdfclass($pdf_config);
            $pdf->loadHeaderView('pdf.common.header_landscape');

            $html = view('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'));
            $pdf->loadHTML($html);
            $pdf->loadHTML('<pagebreak>');
            $pdf->loadHTML($html);
            // $pdf->addView('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'));
            return $pdf->stream();
        }
    }
    public function report(Request $request, Atencion $reporteConsentimiento)
    {

        // $reporteConsentimiento->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.reporte-general', compact('reporteConsentimiento'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '25mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '15mm');
        // $pdf->setOption('footer-right', '');
        // $pdf->setOption('footer-line', false);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }


    public function reportDocencia(Request $request, Atencion $reporteConsentimientoDocencia)
    {
        // $reporteConsentimientoDocencia->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.reporte-conocimiento-actividades', compact('reporteConsentimientoDocencia'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '30mm');
        // $pdf->setOption('footer-right', '');
        // $pdf->setOption('footer-line', false);
        //$pdf->setOption('footer-left', $reporteConsentimientoDocencia->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function reportParto(Request $request, Atencion $reporteConsentimientoParto)
    {

        // $reporteConsentimientoParto->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.reporte-consentimiento-parto-vaginal', compact('reporteConsentimientoParto'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '30mm');
        //$pdf->setOption('footer-left', $reporteConsentimientoParto->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function reportImplantes(Request $request, Atencion $reporteConsentimientoImplantes)
    {

        // $reporteConsentimientoParto->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.reporte-consentimiento-implantes', compact('reporteConsentimientoImplantes'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '30mm');
        //$pdf->setOption('footer-left', $reporteConsentimientoParto->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function reportPartoEutocico(Request $request, Atencion $reportePartoEutocico)
    {

        // $reporteConsentimientoParto->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.reporte-consentimiento-parto-eutocico', compact('reportePartoEutocico'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '30mm');
        //$pdf->setOption('footer-left', $reporteConsentimientoParto->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function reportPruebaElisa(Request $request, Atencion $reportePruebaElisa)
    {

        // $reporteConsentimientoParto->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.reporte-consentimiento-prueba-elisa', compact('reportePruebaElisa'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '30mm');
        //$pdf->setOption('footer-left', $reporteConsentimientoParto->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }



    public function show(Atencion $atencion)
    {
        $atencion->load([
            'Estancias',
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'Evoluciones.Medico.Empleado',
        ]);
        return new AtencionShowResource($atencion);
    }
}
