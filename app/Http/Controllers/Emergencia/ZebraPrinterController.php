<?php

namespace App\Http\Controllers\Emergencia;

use App\Classes\ImageReport;
use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ZebraPrinterController extends Controller
{
    public function print(Atencion $atencion)
    {
        $data['atencion'] = $atencion;
        $data['paciente'] = $atencion->paciente;
        $view = view('zebra.emergencia.printer', compact('data'));
        $imagerpt = new ImageReport();
        return $imagerpt->loadHTML($view);
        return $view;
    }
}
