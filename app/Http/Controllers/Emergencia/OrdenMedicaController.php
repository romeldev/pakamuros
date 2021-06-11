<?php

namespace App\Http\Controllers\Emergencia;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\ConsultaExterna\AtencionCEView;
use App\Models\ConsultaExterna\RecetaView;
use App\Models\Emergencia\AtencionView;
use App\Models\Emergencia\OrdenMedicaView;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrdenMedicaController extends Controller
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
                    $condicional = "idCuentaAtencion = $paramBusqueda";
                };
                break;
            case 'hc_paciente':
                {
                    $condicional = "NroHistoriaClinica = $paramBusqueda";
                };
                break;
            case 'n_documento':
                {
                    $condicional = "NroDocumento = $paramBusqueda";
                };
                break;
            case 'ape_paterno':
                {
                    $condicional = "ApellidoPaterno  like('%$paramBusqueda%')";
                };
                break;
            case 'ape_materno':
                {
                    $condicional = "ApellidoMaterno = '$paramBusqueda'";
                };
                break;
        }

        $resultados = OrdenMedicaView::whereRaw($condicional)
            ->whereIn('idTipoServicio', [2, 4])
            ->orderBy('FechaReceta', 'desc')
            ->paginate($pageSize);

        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron registros', 'respuesta' => []];
        }
    }

    public function pdf(AtencionView $atencion, $fecha)
    {
        // Convertir fecha a Instancia Carbon
        $fecha = substr($fecha, 0, 19);
        $fechaCarbon = Carbon::createFromFormat('Y-m-d H:i:s', $fecha);
        $queryRaw = "YEAR(FechaReceta) = $fechaCarbon->year and MONTH(FechaReceta) = $fechaCarbon->month ";
        $queryRaw.= "and DAY(FechaReceta) = $fechaCarbon->day and DATEPART(HOUR, FechaReceta) = $fechaCarbon->hour ";
        $queryRaw.= "and DATEPART(MINUTE, FechaReceta) = $fechaCarbon->minute ";
        $queryRaw.= "and DATEPART(SECOND, FechaReceta) = $fechaCarbon->second ";
        $recetasInput  = RecetaView::select("idReceta", "PuntoCarga")
            ->where('idCuentaAtencion', $atencion->IdAtencionMain)
            ->whereRaw($queryRaw)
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
            $adicional = RecetaView::find($receta[0]->idReceta);
            $detalles = null;
            $index++;

            if(strtoupper($tipo) == 'FARMACIA')
            {
                $detalles = RecetaView::recetaDetalleFarmacia($receta[0]->idReceta);
                $pdf->loadHeaderView('pdf.emergencia.receta.header_farm', compact('cabecera'));
                $pdf->loadHTML(($index!=1)?'<pagebreak>':'');
            }
            else
            {
                $detalles = RecetaView::recetaDetalleServicio($receta[0]->idReceta);
                $pdf->loadHeaderView('pdf.emergencia.receta.header_servicio', compact('cabecera'));
                $pdf->loadHTML(($index!=1)?'<pagebreak>':'');
            }


            if(strtoupper($tipo) == 'FARMACIA')
            {
                // RECETA FARMACIA
                $seguro = null;
                if(!empty($atencion->SisCodigo)) {
                    $seguro = RecetaView::datosSeguroSIS($atencion->IdSiaSis, $atencion->SisCodigo);
                }

                $diagnosticos = RecetaView::recetaDiagnosticos($atencion->IdAtencionMain);

                $pdf->loadHeaderView('pdf.emergencia.receta.header_farm', compact('cabecera'));
                $pdf->loadView('pdf.emergencia.receta.body_farm', compact('cabecera', 'atencion', 'detalles', 'seguro', 'diagnosticos'));
                $pdf->loadFooterView('pdf.emergencia.receta.footer_farm', compact('cabecera','adicional', 'usuarioGenera'));


                // INDICACIONES
                $pdf->loadHTML('<pagebreak>');
                $pdf->loadView('pdf.emergencia.receta.body_farm_indicaciones', compact('cabecera', 'atencion', 'detalles', 'seguro'));

            } else
            {
                $diagnosticos = RecetaView::recetaDiagnosticos($atencion->IdAtencionMain);

                $pdf->loadHeaderView('pdf.emergencia.receta.header_servicio', compact('cabecera'));
                $pdf->loadView('pdf.emergencia.receta.body_servicio', compact('cabecera', 'atencion', 'detalles', 'diagnosticos'));
                $pdf->loadFooterView('pdf.emergencia.receta.footer_servicio', compact('cabecera','adicional', 'usuarioGenera'));
            }
        }

        $pdf->stream();

    }
}
