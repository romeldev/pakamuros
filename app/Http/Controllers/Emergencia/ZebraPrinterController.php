<?php

namespace App\Http\Controllers\Emergencia;

use App\Classes\ImageReport;
use App\Classes\MPDFClass;
use App\Models\Atencion;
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
        $pdf->loadView('zebra.emergencia.printer', compact('data'));
        //dd($pdf);
        return $pdf->stream();
    }
}
