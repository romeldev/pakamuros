<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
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

}
