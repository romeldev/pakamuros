<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Servicio;
use App\User;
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

    private function getMetaCRUDSolicitudSalaOpe()
    {
        $meta['servicios'] = Servicio::orderBy('Nombre')->DisplaySelect();
        $meta['usuarios'] = User::DisplaySelect();

        return response()->json($meta);
    }

    private function buscarCatalogoServicios(Request $request)
    {
        $query = FactCatalogoServicios::select("IdProducto", "Codigo", "Nombre", "NoCubreSIS")
            ->where('idEstado', '<>', 0);
        if (isset($request->ptsCarga)){
            $pto_carga = explode(',', $request->ptsCarga);
            $query->whereHas('puntosCargaPivot', function ($q) use ($request, $pto_carga) {
                $q->whereIn('idPuntoCarga', $pto_carga);
            });
        }
        if (isset($request->searchBy) && strtolower($request->searchBy) == 'codigo') {
            $query->where('Codigo', 'like', '%' . $request->searchText . '%');
        } else {
            $query->where('Nombre', 'like', '%' . $request->searchText . '%');
        }
        $servicios = $query->orderBy('Nombre', 'ASC')->get();
        return response()->json($servicios);
    }
}
