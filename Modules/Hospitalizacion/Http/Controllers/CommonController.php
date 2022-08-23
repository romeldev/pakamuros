<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Models\Diagnostico;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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

    private function getMetaCRUDOrdenHosp(Request $request)
    {
        $meta['servicios'] = Servicio::DisplaySelect();
        $meta['diagnosticos'] = Diagnostico::DisplaySelect();
        return response()->json($meta);
    }
}
