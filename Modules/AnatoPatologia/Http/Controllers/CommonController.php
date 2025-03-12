<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\AnatoPatologia\Models\Anormalidades;
use Modules\AnatoPatologia\Models\CambiosCelulares;
use Modules\AnatoPatologia\Models\MetodoEvaluacion;
use Modules\AnatoPatologia\Models\Organismos;
use Modules\AnatoPatologia\Models\TipoExamen;
use Modules\AnatoPatologia\Models\TipoSolicitud;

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

    public function getMetaTipoSolicitudForm(Request $request)
    {
        $data['tipoSolicitudes'] = TipoSolicitud::DisplaySelect();
        $data['tipoExamenes'] = TipoExamen::DisplaySelect();

        return response()->json($data);
    }
    public function getMetaOrganismosForm(Request $request)
    {   
        $data['metodosEva'] = MetodoEvaluacion::DisplaySelect();
        $data['organismosMeta'] = Organismos::DisplaySelect();
        $data['cambiosMeta'] = CambiosCelulares::DisplaySelect();
        $data['anormalidadesMeta'] = Anormalidades::DisplaySelect();

        return response()->json($data);
    }

}
