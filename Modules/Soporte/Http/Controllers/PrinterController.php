<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrinterController extends Controller
{
    public function getData($request)
    {
        $periodo = perdiodohelper($request->all())->getPeriod('Y-m-d H:i:s');
        $date_ini = $periodo->start;
        $date_end = $periodo->end;

    }
}
