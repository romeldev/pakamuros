<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\PreventaListResource;
use Modules\Farmacia\Models\FarmPreVenta;

class PreventaController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        return PreventaListResource::collection($query->paginate($request->per_page));
    }


    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query = FarmPreVenta::with([
            "almacen",
            "paciente",
            "vendedor",
            "estado",
            "tipoFinanciamiento"
        ])->OrderBy('FechaCreacion', 'desc');

        isset($request->idCuenta) && $query->where('idCuentaAtencion', $request->idCuenta);
        isset($request->idFuenteFinanciamiento) && $query->where('idFuenteFinanciamiento', $request->idFuenteFinanciamiento);
        isset($request->fechaInicio) && $query->whereDate('FechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('FechaCreacion', '<=', $request->fechaFin);
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->almacenId) && $query->where('idAlmacen', $request->almacenId);
        // isset($request->docNumero) && $query->whereHas('movimiento', function ($q) use ($request) {
        //     $q->where('DocumentoNumero', $request->docNumero);
        // });

        return $query;
    }
}
