<?php

namespace Modules\Enfermeria\Http\Controllers;

use App;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Exports\CommonExport;
use Modules\SISPRO\Models\Fua;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Estancia;


use App\SIGH\Models\Common\Paciente;
use Modules\Enfermeria\Models\NotaPlan;
use Modules\Common\Models\Consentimiento;
use Modules\SISPRO\Models\CatalogoManual;
use Modules\Enfermeria\Models\NotaEnfermeria;
use Modules\Caja\Models\CajaEstadoComprobante;
use Modules\Caja\Models\ComprobantePagoDetalle;
use Modules\Common\Http\Resources\ConsentimientoResource;
use Modules\Caja\Http\Resources\ComprobanteDetalleResource;

class NotaReporteController extends Controller
{


            public function pdf($id)
            {
 
                $notaenfermeria = NotaEnfermeria::where('IdNota', $id)
                ->with(['notasEvaluacion', 'notasIntervencion', 'notasDiagnosticos','notasPlanes'])
                ->first();
                $atencion = Atencion::with('paciente')->where('IdAtencion', $notaenfermeria->IdAtencion)
                ->with(['paciente'])
                ->first();
                // $sexo = Paciente::where('IdTipoSexo', $id)
                // ->with(['sexo'])
                // ->first();
                $sexopaciente = Paciente::with('sexo')->where('IdPaciente', $atencion->IdPaciente)
                ->with(['sexo'])
                ->first();
                $atencionEstancia = Estancia::with('servicio')->where('IdAtencion', $atencion->IdAtencion)
                ->with(['servicio'])
                ->orderBy('Secuencia', 'desc')
                ->first();
                $camasEstancia = Estancia::with('cama')->where('IdAtencion',$atencion->IdAtencion)
                ->with(['cama'])
                ->first();
                // return response()->json([
                //     'success' => true,
                //     'notaenfermeria' => $notaenfermeria,
                //     'atencion' => $atencion,
                //     'sexopaciente' => $sexopaciente,
                //     'atencionEstancia' => $atencionEstancia,
                //     'camasEstancia' => $camasEstancia
                // ]);


                // dd($notaenfermeria);


                $view = view('enfermeria::reports.solicitudInsumo.nota', compact('notaenfermeria','atencion','sexopaciente','atencionEstancia','camasEstancia'));
                // return $view;
                                                //         if ($request->format == 'html') {
                                                //             return $view;
                                                //         }
                
                $pdf = mpdfclass(['margin_top' => 15, 'margin_bottom' => 15], false);
                $pdf->loadHTML($view);
                return $pdf->stream("Nota.pdf");

            }
            






            public function reporteNota($id)
            {
             
        
         
             

        
                // $view = view('consultaexterna::reports.his.index', compact('notaplan'));
        
                // if ($request->format == 'html') {
                //     return $view;
                // }
        
                // $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
                // $pdf->loadHTML($view);
                // return $pdf->stream("HIS.pdf");
            }







}

