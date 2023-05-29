<?php

namespace Modules\Rehabilitacion\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Rehabilitacion\Models\OrdenTerapia;
use Modules\Rehabilitacion\Models\Procedimiento;
use Modules\Rehabilitacion\Models\SesionTerapia;
use Modules\Rehabilitacion\Models\Terapia;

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

    private function getMetaOrdenTerapiaForm($request)
    {
        $data['procedimientos'] = Procedimiento::get();
        $data['terapias'] = Terapia::get();
        return $data;
    }

    private function getMetaTerapiSesionForm($request)
    {
        $data['sesionEstados'] = SesionTerapia::estados();
        $data['ordenEstados'] = OrdenTerapia::estados();
        $data['tiposEvoluciones'] = OrdenTerapia::tiposEvoluciones();
        return $data;
    }
}
