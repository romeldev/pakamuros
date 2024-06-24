<?php

namespace Modules\Reporte\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Reporte\Models\CatpreGenerator;

class ReporteController extends Controller
{
    public function catpre(Request $request)
    {
        $path = CatpreGenerator::generate($request->PeriodoCalculo, $request->FechaReporte);

        return response()->download($path)->deleteFileAfterSend(false);
    }
}
