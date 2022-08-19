<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Hospitalizacion\Entities\HospOrden;
use Modules\Hospitalizacion\Transformers\HospOrdenResource;

class OrdenController extends Controller
{
    public function filter()
    {
        $meta = array();
        $filter = "idTipoLocales='F' and idEstado=1";
        return $meta;
    }
    //records
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? 10;
        $records = $this->getRecords($request);
        return HospOrdenResource::collection($records->paginate($per_page));
    }

    //getRecords
    private function getRecords($request)
    {
        $periodo = (perdiodohelper($request->all()))->getPeriod('Y-m-d');
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;
        $query = HospOrden::orderBy("fecha_hospitalizacion", "DESC");
        $query = $query->whereBetween('fecha_hospitalizacion', [$d_start, $d_end]);
        return $query;
    }
}
