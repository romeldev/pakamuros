<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AlmacenBienController extends Controller
{
    const nElementosPagina = 10;
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request->search);
        return ['status' => 200, 'resultado' => $records->paginate($per_page)];
    }
    public function store(Request $request)
    {

    }
    public function update(Request $request)
    {
    }
    private function getRecords($request)
    {
        $records = Almacen::select('alm_almacenes.*', 'ui.nombre as centro_costo')
            ->with(['responsables' => function ($query) {
                $query->select('IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS nombre"));
            }])
            ->join('alm_centros_costo AS ui', 'alm_almacenes.centro_costo_id', 'ui.id')
            ->orderByRaw("alm_almacenes.nombre DESC");
        if (isset($request['tipo'])) {
            if (strlen($request['param']) > 0) {
                $records = $records->where($request['tipo'], '=', $request['param']);
            }
        }
        return $records;
    }
}
