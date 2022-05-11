<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Classes\ImageReport;
use App\Classes\MPDFClass;
use App\Models\Atencion;
use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ZebraPrinterController extends Controller
{
    public function print(Atencion $atencion)
    {
        $data['atencion'] = $atencion;
        $data['paciente'] = $atencion->paciente;
        $pdf = new MPDFClass(["margin_top" => 1,"margin_bottom"=> 1, 'format' => [25, 280],"orientation" => "landscape"]);
        $pdf->getMpdf()->showImageErrors = true;
        $pdf->loadView('hospitalizacion::zebra.printer', compact('data'));
        //dd($pdf);
        $save = json_encode(['NroCuenta' => $atencion->IdAtencion,'NroHistoria' => $data['paciente']->NroHistoriaClinica]);
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'Atenciones', 'imprimir-brazalete', $atencion->IdAtencion,  $save);
        return $pdf->stream();
    }
}
