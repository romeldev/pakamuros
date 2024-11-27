<?php

namespace Modules\Reporte\Http\Controllers;

use App\SIGH\Models\Common\RecetaFarm;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Reporte\Models\CatpreGenerator;
use Illuminate\Support\Str;

class ReporteController extends Controller
{
    public function __invoke($type, $id)
    {
        $type = Str::camel($type);
        if (!method_exists($this, $type)) {
            return response("El reporte no existe", 404);
        }
        return $this->$type($id);
    }

    public function catpre(Request $request)
    {
        $path = CatpreGenerator::generate($request->PeriodoCalculo, $request->FechaReporte);

        return response()->download($path)->deleteFileAfterSend(false);
    }

    public function recetaFarmacia($id)
    {
        $receta = RecetaFarm::find($id);

        if($receta->reporteRecetaFarmacia->IdDoc){
            return $receta->reporteRecetaFarmacia->inline();
        }else {
            return $receta->generaReporteRecetaFarmacia('inline');
        }
    }

    public function recetaIndicaciones($id)
    {
        $receta = RecetaFarm::find($id);

        if($receta->reporteRecetaIndicaciones->IdDoc){
            return $receta->reporteRecetaIndicaciones->inline();
        }else {
            return $receta->generaReporteRecetaIndicaciones('inline');
        }
    }
}
