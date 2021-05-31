<?php

namespace App\Http\Controllers\ConsultaExterna;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\ConsultaExterna\AtencionCEView;
use App\Models\ConsultaExterna\RecetaView;
use App\Models\Oxigeno\Produccion;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AtencionMedicaController extends Controller
{
    const defaultPageSize = 9;

    public function search(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::defaultPageSize;
        $resultados = null;
        $condicional = "";

        switch ($tipoBusqueda) {
            case 'n_cuenta':
                {
                    $condicional = "NroCuenta = $paramBusqueda";
                };
                break;
            case 'hc_paciente':
                {
                    $condicional = "NroHistoriaClinicaMain = $paramBusqueda";
                };
                break;
        }

        $resultados = AtencionCEView::whereRaw($condicional)
            ->where('idEstadoAtencion', '!=', 0)
            ->orderBy('IdAtencionMain', 'desc')
            ->paginate($pageSize);

        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron registros', 'respuesta' => []];
        }
    }

    public function pdf(AtencionCEView $atencion)
    {
        $recetasInput  = RecetaView::where('idCuentaAtencion', $atencion->IdAtencionMain)->orderBy('idReceta')->get();
        $recetasOutput = $recetasInput->groupBy('PuntoCarga');
        Auditoria::Registrar(Auth::user()->IdEmpleado, $atencion->getTable(), 'Reporte Ate. Médica', $atencion->IdAtencionMain);

        $usuarioGenera = Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(["margin_top" => 53]);
        $pdf->loadHeaderView('pdf.consulta_externa.atencion_medica.header', compact('atencion'));
        $pdf->loadFooterView('pdf.consulta_externa.atencion_medica.footer', compact('atencion', 'usuarioGenera'));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.triaje', compact('atencion', ));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.antecedentes', compact('atencion', ));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.antecedente_consulta', compact('atencion', ));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.motivo_consulta', compact('atencion', ));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.examen_clinico', compact('atencion', ));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.diagnosticos', compact('atencion', ));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.tratamiento', compact('atencion', ));
        $pdf->loadView('pdf.consulta_externa.atencion_medica.ordenes_medicas', compact('atencion', 'recetasOutput'));
        $pdf->stream();
    }

    public function recetaPdf(AtencionCEView $atencion)
    {
        $recetasInput  = RecetaView::select("idReceta", "PuntoCarga")
            ->where('idCuentaAtencion', $atencion->IdAtencionMain)
            ->distinct()->orderBy('idReceta')->get();

        if(count($recetasInput) === 0) {
            abort(403, "No hay recetas asociadas a la atención");
        }

        $recetasOutput = $recetasInput->groupBy('PuntoCarga');

        Auditoria::Registrar(Auth::user()->IdEmpleado, $atencion->getTable(), 'Reporte Recetas', $atencion->IdAtencionMain);
        $usuarioGenera = Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;

        $pdf = new MPDFClass(["margin_top" => 22, "format" => "A5", "title" => "Recetas {$atencion->IdAtencionMain}"]);

        $cantidadRecetas = count($recetasOutput);
        $index= 0;
        foreach ($recetasOutput as $tipo => $receta)
        {
            $cabecera = RecetaView::recetaCabecera($receta[0]->idReceta);
            $detalles = null;
            $index++;

            if(strtoupper($tipo) == 'FARMACIA')
            {
                $detalles = RecetaView::recetaDetalleFarmacia($receta[0]->idReceta);
                $pdf->loadHeaderView('pdf.consulta_externa.receta.header_farm', compact('cabecera'));
                $pdf->loadHTML(($index!=1)?'<pagebreak>':'');
            }
            else
            {
                $detalles = RecetaView::recetaDetalleServicio($receta[0]->idReceta);
                $pdf->loadHeaderView('pdf.consulta_externa.receta.header_servicio', compact('cabecera'));
                $pdf->loadHTML(($index!=1)?'<pagebreak>':'');
            }


            if(strtoupper($tipo) == 'FARMACIA')
            {
                // RECETA FARMACIA
                $seguro = null;
                if(!empty($atencion->SisCodigo)) {
                    $seguro = RecetaView::datosSeguroSIS($atencion->IdSiaSis, $atencion->SisCodigo);
                }
                $pdf->loadHeaderView('pdf.consulta_externa.receta.header_farm', compact('cabecera'));
                $pdf->loadView('pdf.consulta_externa.receta.body_farm', compact('cabecera', 'atencion', 'detalles', 'seguro'));
                $pdf->loadFooterView('pdf.consulta_externa.receta.footer_farm', compact('atencion', 'usuarioGenera'));


                // INDICACIONES
                $pdf->loadHTML('<pagebreak>');
                $pdf->loadView('pdf.consulta_externa.receta.body_farm_indicaciones', compact('cabecera', 'atencion', 'detalles', 'seguro'));

            } else
            {

                $pdf->loadHeaderView('pdf.consulta_externa.receta.header_servicio', compact('cabecera'));
                $pdf->loadView('pdf.consulta_externa.receta.body_servicio', compact('cabecera', 'atencion', 'detalles'));
                $pdf->loadFooterView('pdf.consulta_externa.receta.footer_servicio', compact('atencion', 'usuarioGenera'));
            }
        }

        $pdf->stream();

    }
}
