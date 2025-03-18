<?php

namespace Modules\Facturacion\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Facturacion\Models\TipoFinanciamiento;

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

    public function getServiciosQueSonPuntosCarga($request)
    {
        $IdTipoServicio = 1;
        $data['Servicio'] = DB::connection('sqlsrv')->select("exec DevuelveServiciosQueSonPuntosCarga '($IdTipoServicio) and  dbo.Servicios.idEstado=1 ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre'");

        return response()->json($data);
    }

    public function getMetaEstadoCuenta(){
        $data['fuenteFinanciamiento'] = FuenteFinanciamiento::where('esActivo',1)
                                                        ->displaySelectEstadoCuenta();
        return response()->json($data);
    }
}
