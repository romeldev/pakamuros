<?php

namespace Modules\Obstetricia\Http\Controllers;

use App;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Exports\CommonExport;
use Modules\SISPRO\Models\Fua;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Atencion;


use App\SIGH\Models\Common\Estancia;

use App\SIGH\Models\Common\Paciente;
use Modules\Obstetricia\Models\NotaEnfermeria;


class NotaReporteController extends Controller
{
    public function pdf($id)
    {
        $notaenfermeria = NotaEnfermeria::where('IdNota', $id)
            ->select('ObsNotas.*', 'e.ApellidoPaterno', 'e.ApellidoMaterno', 'e.Nombres')
            ->join('SIGH.dbo.Empleados as e', 'e.IdEmpleado', '=', 'ObsNotas.IdResponsable')
            ->with(['notasEvaluacion', 'notasIntervencion', 'notasDiagnosticos', 'notasPlanes'])
            ->first();
        // dd($notaenfermeria);
        $atencion = Atencion::with('paciente')->where('IdAtencion', $notaenfermeria->IdAtencion)
            ->with(['paciente'])
            ->first();

        $sexopaciente = Paciente::with('sexo')->where('IdPaciente', $atencion->IdPaciente)
            ->with(['sexo'])
            ->first();
        $atencionEstancia = Estancia::select('c.Codigo')
            ->join('Camas as c', 'c.IdCama', '=', 'AtencionesEstanciaHospitalaria.IdCama')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();

        $ups = Estancia::select('us.descripcion', 's.Nombre')
            ->join('servicios as s', 'AtencionesEstanciaHospitalaria.IdServicio', '=', 's.IdServicio')
            ->join('Especialidades as e', 's.IdEspecialidad', '=', 'e.IdEspecialidad')
            ->join('UPServicios as us', 'us.IdUPS', '=', 'e.IdUps')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();
        $servicios = Estancia::select('ts.descripcion')
            ->join('servicios as s', 'AtencionesEstanciaHospitalaria.IdServicio', '=', 's.IdServicio')
            ->join('TiposServicio as ts', 's.IdTipoServicio', '=', 'ts.IdTipoServicio')
            // ->join('UPServicios as us', 'us.IdUPS', '=', 'e.IdUps')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();
        $tiposeguro = Estancia::select('ff.descripcion','AtencionesEstanciaHospitalaria.IdCama', 'ca.Codigo')
            ->join('Atenciones as ate', 'AtencionesEstanciaHospitalaria.IdAtencion', '=', 'ate.IdAtencion')
            ->join('FuentesFinanciamiento as ff', 'ate.IdFuenteFinanciamiento', '=', 'ff.IdFuenteFinanciamiento')
            ->join('camas as ca', 'ca.IdCama', '=', 'AtencionesEstanciaHospitalaria.IdCama')
            // ->join('UPServicios as us', 'us.IdUPS', '=', 'e.IdUps')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();
        $numeroseguro = Estancia::select('sis.DocumentoNumero')
            ->join('AtencionesDatosAdicionales as ada', 'AtencionesEstanciaHospitalaria.IdAtencion', '=', 'ada.IdAtencion')
            ->join('SIGH_EXTERNA.dbo.SisFiliaciones as sis', 'ada.IdSiaSis', '=', 'sis.idSiasis')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();

        $view = view('obstetricia::reports.solicitudInsumo.nota', compact('notaenfermeria', 'atencion', 'sexopaciente', 'atencionEstancia', 'ups', 'servicios', 'tiposeguro', 'numeroseguro'));

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-bottom', '50mm');
        $pdf->setOption('footer-html', view('obstetricia::reports.solicitudInsumo.notaEnfermeria', compact(var_name: 'notaenfermeria', 'atencion', 'sexopaciente', 'atencionEstancia', 'ups', 'servicios', 'tiposeguro', 'numeroseguro'))->render());
        // $pdf->setOption('header-html', view('reports.common.header')->render());
        //$pdf->setOption('header-html', view('enfermeria::reports.solicitudInsumo.headerViP')->render());
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());


       
        $pdf->loadHTML($view);
        // $pdf->loadHTML($view->render());
        return $pdf->stream("Nota.pdf");
    }

    
    public function pdfVistaPrevia($id)
    {
        $notaenfermeria = NotaEnfermeria::where('IdNota', $id)
            ->select('ObsNotas.*', 'e.ApellidoPaterno', 'e.ApellidoMaterno', 'e.Nombres')
            ->join('SIGH.dbo.Empleados as e', 'e.IdEmpleado', '=', 'ObsNotas.IdResponsable')
            ->with(['notasEvaluacion', 'notasIntervencion', 'notasDiagnosticos', 'notasPlanes'])
            ->first();
       
        // dd($notaenfermeria);
        $atencion = Atencion::with('paciente')->where('IdAtencion', $notaenfermeria->IdAtencion)
            ->with(['paciente'])
            ->first();

        $sexopaciente = Paciente::with('sexo')->where('IdPaciente', $atencion->IdPaciente)
            ->with(['sexo'])
            ->first();
        $atencionEstancia = Estancia::select('c.Codigo')
            ->join('Camas as c', 'c.IdCama', '=', 'AtencionesEstanciaHospitalaria.IdCama')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();

        $ups = Estancia::select( 's.Nombre')
            ->join('Servicios as s', 'AtencionesEstanciaHospitalaria.IdServicio', '=', 's.IdServicio')
       //     ->join('Especialidades as e', 's.IdEspecialidad', '=', 'e.IdEspecialidad')
         //   ->join('UPServicios as us', 'us.IdUPS', '=', 'e.IdUps')
            ->where('s.IdServicio', $notaenfermeria->IdServicio)
            ->groupBy('s.Nombre')
         //   ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();
        $servicios = Estancia::select('ts.descripcion')
            ->join('servicios as s', 'AtencionesEstanciaHospitalaria.IdServicio', '=', 's.IdServicio')
            ->join('TiposServicio as ts', 's.IdTipoServicio', '=', 'ts.IdTipoServicio')
            // ->join('UPServicios as us', 'us.IdUPS', '=', 'e.IdUps')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();
        $tiposeguro = Estancia::select('ff.descripcion')
            ->join('Atenciones as ate', 'AtencionesEstanciaHospitalaria.IdAtencion', '=', 'ate.IdAtencion')
            ->join('FuentesFinanciamiento as ff', 'ate.IdFuenteFinanciamiento', '=', 'ff.IdFuenteFinanciamiento')
            // ->join('UPServicios as us', 'us.IdUPS', '=', 'e.IdUps')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();
        $numeroseguro = Estancia::select('sis.DocumentoNumero')
            ->join('AtencionesDatosAdicionales as ada', 'AtencionesEstanciaHospitalaria.IdAtencion', '=', 'ada.IdAtencion')
            ->join('SIGH_EXTERNA.dbo.SisFiliaciones as sis', 'ada.IdSiaSis', '=', 'sis.idSiasis')
            ->where('AtencionesEstanciaHospitalaria.IdAtencion', $atencion->IdAtencion)
            ->orderBy('AtencionesEstanciaHospitalaria.IdEstanciaHospitalaria', 'desc')
            ->first();

        $view = view('obstetricia::reports.solicitudInsumo.vistaPrevia', compact('notaenfermeria', 'atencion', 'sexopaciente', 'atencionEstancia', 'ups', 'servicios', 'tiposeguro', 'numeroseguro'));

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '10mm');
        $pdf->setOption('margin-bottom', '20mm');
        $watermarkHtml = '<div style="width: 100%; height: 100%; position: fixed; top: 0; left: 0; display: flex; justify-content: center; align-items: center; text-align: center; font-size: 100px; color: rgba(0, 0, 0, 0.1); transform: rotate(-45deg); z-index: -1000;">VISTA PREVIA</div>';
        $view->with('watermark', $watermarkHtml);


        $pdf->loadHTML($view);
        // $pdf->loadHTML($view->render());
        return $pdf->stream("Nota.pdf");
    }

}
