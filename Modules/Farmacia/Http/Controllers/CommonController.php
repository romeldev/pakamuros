<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\Parametros;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\TipoDocumento;
use Modules\Farmacia\Models\TipoReceta;
use Modules\Farmacia\Models\TipoVenta;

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
        $meta['almacenes'] = FarmAlmacen::where([['idEstado', 1],['idTipoLocales', 'F'],['idTipoSuministro', 1]])->DisplaySelect();
        $meta['financiamientos'] = FuenteFinanciamiento::orderBy('Descripcion')->get();
        $meta['prescriptores'] = [];
        $meta['tiposRecetas'] = TipoReceta::DisplaySelect();
        $meta['tiposVenta'] =  TipoVenta::DisplaySelect();
        $meta['tiposDocumento'] = TipoDocumento::DisplaySelect();
        $meta['config'] = [
            '302' => Parametros::where('idParametro', 302)->first()->ValorTexto ?? null,
        ];

        return response()->json($meta, 200);
    }
}
