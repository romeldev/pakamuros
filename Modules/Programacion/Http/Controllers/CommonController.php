<?php

namespace Modules\Programacion\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Modules\Programacion\Models\TipoHorario;
use Modules\Programacion\Models\TipoServicio;
use Modules\Programacion\Models\TipoTurno;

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
        $data['tipoHorarioOptions'] = TipoHorario::displaySelect();
        return response()->json($data);
    }    

}
