<?php

namespace Modules\Programacion\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\TipoTurno;
use Illuminate\Http\Request;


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

    public function getMetaSelectForm($request)
    {
        $data['tipoTurnosOptions'] = TipoTurno::displaySelect();
        $data['tipoServicioOptions'] = TipoServicio::displaySelect();
        return response()->json($data);
    }    

}
