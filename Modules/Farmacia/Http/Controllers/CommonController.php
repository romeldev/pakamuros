<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Models\Farmacia\FarmAlmacen;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMaestras(Request $request)
    {
        $meta = [];
        $meta['almacenes'] = FarmAlmacen::where([['idEstado', 1],['idTipoLocales', 'F']])->DisplaySelect();
        $meta['financiamientos'] = FuenteFinanciamiento::get();
        $meta['prescriptores'] = [];
        $meta['tiposRecetas'] = [];

        return response()->json($meta, 200);
    }
}
