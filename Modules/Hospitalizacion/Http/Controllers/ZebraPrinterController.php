<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Classes\ImageReport;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ZebraPrinterController extends Controller
{
    public function test(Request $request)
    {
        $data = [];
        $view = view('hospitalizacion::zebra.printer', compact('data'));
        $imagerpt = new ImageReport();
        if (isset($request->print) && isset($request->host)) {
            return $imagerpt->getZPL($view, $request->host);
        }
        if (isset($request->print)) {
            return $imagerpt->getZPL($view);
        }
        return $imagerpt->loadHTML($view);
        return $view;
    }
}
