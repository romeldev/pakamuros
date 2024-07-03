<?php

namespace Modules\Enfermeria\Http\Controllers;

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
use Modules\Enfermeria\Models\NotaEnfermeria;


class NotaReporteController extends Controller
{


            public function pdf($id)
            {
 
                $notaenfermeria = NotaEnfermeria::where('IdNota', $id)
                ->select('EnfNotas.*', 'e.ApellidoPaterno', 'e.ApellidoMaterno', 'e.Nombres')
                ->join('SIGH.dbo.Empleados as e', 'e.IdEmpleado', '=', 'EnfNotas.IdResponsable')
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

                $ups = Estancia::select('us.descripcion','s.Nombre')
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
        
          
                $view = view('enfermeria::reports.solicitudInsumo.nota', compact('notaenfermeria','atencion','sexopaciente','atencionEstancia','ups','servicios','tiposeguro','numeroseguro'));
  
                $pdf = \App::make('snappy.pdf.wrapper');
                $pdf->setOption('margin-top', '30mm');
                $pdf->setOption('margin-bottom', '50mm');
                $pdf->setOption('footer-html', view('enfermeria::reports.solicitudInsumo.notaEnfermeria', compact('notaenfermeria','atencion','sexopaciente','atencionEstancia','ups','servicios','tiposeguro','numeroseguro'))->render());
                $pdf->setOption('header-html', view('reports.common.header')->render());

                $pdf->loadHTML($view);
                // $pdf->loadHTML($view->render());
                return $pdf->stream("Nota.pdf");

            }
  
}
                   // dd($ups);
                // $ups = Servicio::with('especialidad')->where('IdEspecialidad', $atencion->IdEspecialidad)
                // ->with(['especialidad'])
                // ->first();
                // $camasEstancia = Estancia::with('cama')->where('IdAtencion',$atencion->IdAtencion)
                // ->first();
                // $ups = Estancia::with('cama')->where('IdAtencion',$atencion->IdAtencion)
                // ->with(['cama'])
                // ->first();
                // return response()->json([
                //     'success' => true,
                //     'notaenfermeria' => $notaenfermeria,
                //     'atencion' => $atencion,
                //     'sexopaciente' => $sexopaciente,
                //     'atencionEstancia' => $atencionEstancia,
                //     'ups' => $ups,
                //     'camasEstancia' => $camasEstancia
                // ]);

                // dd($notaenfermeria);
            //  ---despues de view
              // return $view;
                                                //         if ($request->format == 'html') {
                                                //             return $view;
                                                //         }
                
                // $pdf = mpdfclass(['margin_top' => 30, 'margin_bottom' => 30], false);
                // $pdf->loadHeaderView('pdf.common.header_landscape');