<?php

namespace Modules\Inventario\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Modules\Inventario\Models\Almacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $records = Almacen::select('inv_almacenes.*', 'ui.nombre as centro_costo')
            ->with(['responsables' => function ($query) {
                $query->select('IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS nombre"));
            }])
            ->join('inv_centros_costo AS ui', 'inv_almacenes.id_centro_costo', 'ui.id')
            ->orderByRaw("inv_almacenes.nombre DESC");
        if (isset($request['tipo'])) {
            if (strlen($request['param']) > 0) {
                $records = $records->where($request['tipo'], '=', $request['param']);
            }
        }
        return $records;
    }
}
