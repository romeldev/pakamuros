<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\CondicionOcupacion;
use App\SIGH\Models\Maestra\EstadoCama;
use App\SIGH\Models\Maestra\TipoCama;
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

    public function getMetaPanelCamas($request)
    {
        $data['CondicionesOcupacion'] = CondicionOcupacion::all();
        $data['TiposCama'] = TipoCama::all();
        $data['EstadosCama'] = EstadoCama::all();
        $data['ServiciosConCamas'] = Servicio::whereHas('camas')->get();

        return response()->json($data);
    }
}
