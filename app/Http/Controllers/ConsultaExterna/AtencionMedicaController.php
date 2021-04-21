<?php

namespace App\Http\Controllers\ConsultaExterna;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\ConsultaExterna\AtencionCE;
use App\Models\Oxigeno\Produccion;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $resultados = AtencionCE::whereRaw($condicional)
            ->orderBy('IdAtencionMain', 'desc')
            ->paginate($pageSize);

        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron registros', 'respuesta' => []];
        }
    }

    public function pdf(AtencionCE $atencion)
    {
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(["margin_top" => 50]);
        $pdf->loadHeaderView('pdf.consulta_externa.atencion_medica.header', compact('atencion'));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pdf->loadView('pdf.consulta_externa.atencion_medica.triaje', compact('atencion', ));
        $pdf->stream();


        dd("Hola");
        $pdf = PDF::loadView('pdf.oxigeno.pdfproduccion', compact('produccion'));
        $pdf_path = 'GUIA PRODUCCION - LOTE ' . $produccion->lote;
        Auditoria::Registrar(Auth::user()->IdEmpleado, $produccion->getTable(), 'Descargo', $produccion->id);

        return $pdf->stream($pdf_path . ' - ' . date('Y-m-d', strtotime($produccion->fecha)) . '.pdf');
    }
}
