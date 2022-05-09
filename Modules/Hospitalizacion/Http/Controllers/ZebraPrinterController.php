<?php
namespace Modules\Hospitalizacion\Http\Controllers;

use App\Classes\ImageReport;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ZebraPrinterController extends Controller
{
    public function test()
    {
        $data = [];
        $view = view('hospitalizacion::zebra.printer', compact('data'));
        $imagerpt = new ImageReport();
        return $imagerpt->getZPL($view);
        return $view;
    }
}
