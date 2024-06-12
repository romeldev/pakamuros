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
use App\SIGH\Models\Common\Servicio;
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
                ->with(['servicio', 'cama'])
                ->orderBy('Secuencia', 'desc')
                ->first();
                $ups = Servicio::with('especialidad')->where('IdEspecialidad', $atencion->IdEspecialidad)
                ->with(['especialidad'])
                ->first();
                // $camasEstancia = Estancia::with('cama')->where('IdAtencion',$atencion->IdAtencion)
                // ->with(['cama'])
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
                //     // 'camasEstancia' => $camasEstancia
                // ]);


                // dd($notaenfermeria);


                $view = view('enfermeria::reports.solicitudInsumo.nota', compact('notaenfermeria','atencion','sexopaciente','atencionEstancia'));
                // return $view;
                                                //         if ($request->format == 'html') {
                                                //             return $view;
                                                //         }
                
                $pdf = mpdfclass(['margin_top' => 30, 'margin_bottom' => 30], false);
                $pdf->loadHeaderView('pdf.common.header_landscape');
                $pdf->loadHTML($view);
                return $pdf->stream("Nota.pdf");

            }

  
}

