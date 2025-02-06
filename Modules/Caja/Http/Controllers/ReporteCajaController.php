<?php

namespace Modules\Caja\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\TicketGenerator;
use Modules\Caja\Models\Caja;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\CajaGestion;
use Modules\Caja\Models\ComprobanteDetalleView;
use Modules\Caja\Models\GestionCajaProductosView;
use Mpdf\HTMLParserMode;
use Mpdf\Mpdf;

class ReporteCajaController extends Controller
{
    public function reporte_diario(Request $request)
    {
        $cajeros = $this->getCajeros();
        $fecha = $request->txtFecha;
        $idCajero = $request->txtIdCajero;
        $resultados = $this->getResultadosBusquedaReporteDiario($idCajero, $fecha);
        \Illuminate\Support\Facades\Request::flash();
        return view('caja.reporte.diario_caja.form_diario_caja', compact('cajeros', 'resultados'));
    }

    private function getCajeros()
    {
        $query = "select IdEmpleado, ApellidoPaterno, ApellidoMaterno, Nombres from SIGH.dbo.Empleados
                  where IdEmpleado in (select distinct IdCajero from CajaGestion)";
        $cajeros = DB::connection("sqlsrv_sigh")->select($query);
        $cajeros = collect($cajeros)->sortByDesc(['ApellidoPaterno', 'ApellidoMaterno', 'Nombres']);
        foreach ($cajeros as $cajero) {
            $cajero->id = $cajero->IdEmpleado;
            $cajero->value = strtoupper($cajero->ApellidoPaterno . " " . $cajero->ApellidoMaterno . ", " . $cajero->Nombres);
        }
        return $cajeros;
    }

    private function getResultadosBusquedaReporteDiario($idCajero, $fecha)
    {
        if ($idCajero == null) {
            return null;
        }
        $resultados = DB::connection("sqlsrv_sigh")->select("EXEC HGJ_SP_CAJA_GESTION_LISTA_PORFECHA_USUARIO ?, ?", [$idCajero, $fecha]);
        return $resultados;
    }

    public function pdf_reporte_diario2($idCajaGestion)
    {
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC HGJ_SP_CAJA_DIARIO ?", [$idCajaGestion]);
        $cabecera = array(
            "IdGestionCaja" => $resultado[0]->IdGestionCaja,
            "FechaApertura" => $resultado[0]->FechaApertura,
            "FechaCierre" => $resultado[0]->FechaCierre,
            "DescripcionCaja" => $resultado[0]->DescripcionCaja,
            "NombreCajero" => $resultado[0]->NombreCajero,
        );

        $format_pdf = "ticket";
        $dimensionPapel = array(0, 0, 221.104, 500);
        $pdf = PDF::loadView('caja.reporte.diario_caja.pdf_diario_caja', compact('cabecera'));
        $filename = "Reporte_Pagos";
        return $pdf->stream($filename . '.pdf');
    }

    public function pdf_reporte_diario($idCajaGestion)
    {
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC HGJ_SP_CAJA_DIARIO ?", [$idCajaGestion]);
        $cabecera = array(
            "IdGestionCaja" => $resultado[0]->IdGestionCaja,
            "FechaApertura" => $resultado[0]->FechaApertura,
            "FechaCierre" => $resultado[0]->FechaCierre,
            "DescripcionCaja" => $resultado[0]->DescripcionCaja,
            "NombreCajero" => $resultado[0]->NombreCajero,
            "Turno" => $resultado[0]->DescripcionTurno,
        );

        $format_pdf = "ticket";
        $width = 78;
        $margin_right = 2;
        $margin_left = 2;


        $pdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => [$width, 120],
            'margin_top' => 7,
            'margin_right' => $margin_right,
            'margin_bottom' => 20,
            'margin_left' => $margin_left
        ]);

        $path_css = asset('css/style_pdf_print.css');
        $stylesheet = file_get_contents($path_css);
        $vista = view('caja.reporte.diario_caja.pdf_diario_caja', compact('cabecera', 'resultado'));
        $html = $vista->render();
        $pdf->WriteHTML($stylesheet, HTMLParserMode::HEADER_CSS);
        $pdf->WriteHTML($html, HTMLParserMode::HTML_BODY);
        $pdf->output('', 'I');
    }

    public function cajeros()
    {
        $cajeros = $this->getCajeros();
        if (count($cajeros) > 0) {
            return ['status' => 200, 'message' => 'OK', 'cajeros' => $cajeros];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros'];
    }

    public function reportes(Request $request)
    {
        $fecha = $request->txtFecha;
        $idCajero = $request->idCajero;
        $reportes = $this->getResultadosBusquedaReporteDiario($idCajero, $fecha);
        if (count($reportes) > 0) {
            return ['status' => 200, 'message' => 'OK', 'reportes' => $reportes];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros'];
    }
    public function reportesCajaDiario(Request $request)
    {
        $fecha = $request->txtFecha;
        $idCaja = $request->idCaja;
        if ($idCaja == null) {
            return null;
        }
        $reportes = DB::connection("sqlsrv_sigh")->select("EXEC HGJ_SP_CAJA_VERIFICAR_APERTURA ?,?", [$idCaja, $fecha]);
        if (count($reportes) > 0) {
            return ['status' => 200, 'message' => 'OK', 'reportes' => $reportes];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros'];
    }

    public function cajas()
    {
        $cajas = Caja::listarTodas();
        if (count($cajas) > 0) {
            return ['status' => 200, 'message' => 'OK', 'cajas' => $cajas];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros'];
    }

    public function pdf_reporte_diario_caja($idCaja, $fecha)
    {
        $fechaCierre = null;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC HGJ_SP_CAJA_DIARIO_CAJA ?,?", [$idCaja, $fecha]);
        foreach ($resultado as $key => $value) {
            $newDate = date('Y-m-d H:i', strtotime($value->FechaCierre));
            if ($fechaCierre == null) {
                $fechaCierre = $newDate;
            } else {
                if ($newDate > $fechaCierre) {
                    $fechaCierre = $newDate;
                }
            }
        }
        $cabecera = array(
            "IdGestionCaja" => $resultado[0]->IdGestionCaja,
            "FechaApertura" => date('Y-m-d H:i', strtotime($resultado[0]->FechaApertura)),
            "FechaCierre" =>  $fechaCierre,
            "DescripcionCaja" => $resultado[0]->DescripcionCaja,
            "NombreCajero" => $resultado[0]->NombreCajero,
            "Turno" => $resultado[0]->DescripcionTurno,
        );

        $collection = collect($resultado);

        $collection = $collection->groupBy([['NombreCajero'], ['tipo_origen'], ['DescripcionTipo']]);

        //dd($collection);
        /*
        $format_pdf = "ticket";
        $width = 78;
        $margin_right = 10;
        $margin_left = 10;


        $pdf = new Mpdf([
            'mode' => 'utf-8',
            // 'format' => [$width, 120],
            'margin_top' => 0,
            'margin_right' => $margin_right,
            'margin_bottom' => 0,
            'margin_left' => $margin_left
        ]);

        $path_css = asset('css/style_pdf_print.css');
        $stylesheet = file_get_contents($path_css);
        $vista = view('caja.reporte.diario_caja.pdf_diario_caja_caja', compact('cabecera', 'collection'));
        $html = $vista->render();
        $pdf->WriteHTML($stylesheet, HTMLParserMode::HEADER_CSS);
        $pdf->WriteHTML($html, HTMLParserMode::HTML_BODY);
        $pdf->output('', 'I');*/
        $mpdf = mpdfclass(["margin_top" => 22]);
        $mpdf->loadHeaderView('pdf.common.header_landscape');
        $mpdf->loadView('caja.reporte.diario_caja.pdf_diario_caja_caja', compact('cabecera', 'collection'));
        return $mpdf->stream();
    }
    public function pdf_reporte_diario_cajero($idCajaGestion, $format_pdf)
    {
        $gestion = CajaGestion::with(['Turno'])->find($idCajaGestion);
        $detalles = ComprobanteDetalleView::query()
            ->with([
                'Comprobante.DatoAdicional',
                'Comprobante.Turno',
                'Comprobante.Cajero',
                'Comprobante.Estado',
                'Comprobante.TipoComprobante',
                'Comprobante.FactIdenDoc',
            ])
            ->whereHas('Comprobante', function ($query) use ($idCajaGestion) {
                $query->where('IdGestionCaja', $idCajaGestion);
            })->get();
        if ($format_pdf === 'a4') {
            $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
            $mpdf = mpdfclass(["margin_top" => 22]);
            $mpdf->loadHeaderView('pdf.common.header_landscape');
            $mpdf->getMpdf()->SetFooter("| $usuarioGenera |");
            $html = view('caja::pdf.reporte.DiarioXCajeroA4', compact('gestion', 'detalles'))->render();
            $mpdf->loadHTML($html);
            return $mpdf->stream();
        } else {
            //pdf_diario_caja_cajero_ticket
            $view = view('caja::pdf.reporte.DiarioXCajeroTicket', compact('gestion', 'detalles'))->render();
            return TicketGenerator::make($view, 80, 90);
        };
        dd($detalles->toArray());
    }
    // public function pdf_reporte_diario_cajero($idCajaGestion, $format_pdf)
    // {

    //     $resultado = DB::connection("sqlsrv_sigh")->select("EXEC HGJ_SP_CAJA_DIARIO_CAJERO ?", [$idCajaGestion]);
    //     $cabecera = array(
    //         "IdGestionCaja" => $resultado[0]->IdGestionCaja,
    //         "FechaApertura" => $resultado[0]->FechaApertura,
    //         "FechaCierre" => $resultado[0]->FechaCierre,
    //         "DescripcionCaja" => $resultado[0]->DescripcionCaja,
    //         "NombreCajero" => $resultado[0]->NombreCajero,
    //         "Turno" => $resultado[0]->DescripcionTurno,
    //     );

    //     $productos = GestionCajaProductosView::where('IdGestionCaja', $idCajaGestion)
    //         ->with('comprobante.datoAdicional')
    //         ->where('IdEstadoComprobante', 4)
    //         ->groupBy('Codigo', 'NombreProducto', 'Cantidad', 'PrecioUnitario', 'TipoOrigen','Exoneraciones')
    //         ->select('Codigo', 'NombreProducto', DB::raw('sum(cantidad) as Cantidad'), 'PrecioUnitario', 'TipoOrigen','Exoneraciones')
    //         ->orderBy('TipoOrigen', 'desc')->get();
    //     // dd($productos->toArray());
    //     $productosColeccion = $productos->groupBy('TipoOrigen');

    //     //update razon social
    //     $collection = collect($resultado);
    //     $resultado = $collection->map(function ($item, $key) {
    //         $tempCoprob = CajaComprobantePago::find($item->IdComprobantePago);
    //         if ($tempCoprob) {
    //             $item->RazonSocial = $tempCoprob->RazonSocialFinal;
    //         }
    //         return $item;
    //     });
    //     $collection = $collection->groupBy('tipo_origen')->transform(function ($item, $k) {
    //         return $item->groupBy('DescripcionTipo');
    //     });

    //     if ($format_pdf === 'a4') {
    //         $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
    //         $mpdf = mpdfclass(["margin_top" => 22]);
    //         $mpdf->loadHeaderView('pdf.common.header_landscape');
    //         $mpdf->getMpdf()->SetFooter("| $usuarioGenera |");
    //         $mpdf->loadView('caja.reporte.diario_caja.pdf_diario_caja_cajero', compact('cabecera', 'collection', 'productosColeccion'));
    //         return $mpdf->stream();

    //     }else {
    //         $view = view('caja.reporte.diario_caja.pdf_diario_caja_cajero_ticket', compact('cabecera', 'collection'))->render();
    //         return TicketGenerator::make($view, 80, 90);
    //     }
    // }
}
