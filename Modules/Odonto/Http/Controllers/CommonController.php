<?php

namespace Modules\Odonto\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Odonto\Models\Condicion;
use Modules\Odonto\Models\ConsumoAzucar;
use Modules\Odonto\Models\EstadoHigiene;
use Modules\Odonto\Models\ExperienciaCarie;
use Modules\Odonto\Models\Oclusion;
use Modules\Odonto\Models\Odontograma;
use Modules\Odonto\Models\PlantillaIndHigOralSimp;
use Modules\Odonto\Models\RiesgoCarie;
use Modules\Odonto\Models\SeccionDental;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function crudOdontograma($request)
    {
        $data = [];
        $odonto = Odontograma::first();
        $data['odontograma'] =  $odonto->default_dientes;
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['secciones'] = SeccionDental::get();

        return $data;
    }

    private function crudEvaluacion($request)
    {
        $data = [];
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['oclusiones'] = Oclusion::DisplaySelect();
        $data['experienciasCaries'] = ExperienciaCarie::DisplaySelect();
        $data['consumosAzucar'] = ConsumoAzucar::DisplaySelect();
        $data['estadosHigiene'] = EstadoHigiene::DisplaySelect();
        $data['riesgosCaries'] = RiesgoCarie::DisplaySelect();
        $indHigOralIni = PlantillaIndHigOralSimp::where('plantilla_nro', '1')->Display();
        $indHigOralFin = PlantillaIndHigOralSimp::where('plantilla_nro', '2')->Display();
        $data['indiceHigieneOralIni'] = $indHigOralIni;
        $data['indiceHigieneOralFin'] = $indHigOralFin;

        return $data;
    }
}
