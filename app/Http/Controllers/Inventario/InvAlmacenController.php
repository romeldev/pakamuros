<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Inventario\InvAlmacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvAlmacenController extends Controller
{
    const nElementosPagina = 10;
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $search = (object) $request->search;
        $tipo = $search->tipo;
        $param = $search->param;
        $rawQuery = "1 = 1";

        $data = InvAlmacen::select('inv_almacenes.*', 'ui.nombre as ubicacion')
            ->join('inv_ubicaciones AS ui', 'inv_almacenes.id_ubicacion', 'ui.id')
            ->orderByRaw("inv_almacenes.nombre DESC")
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }
    public function store(Request $request)
    {

        try {
            $maxId =  InvAlmacen::max('id');
            $request->request->remove('id');
            $request->merge([
                'id' => (int) $maxId + 1
            ]);
            DB::unprepared('SET IDENTITY_INSERT inv_almacenes ON');
            InvAlmacen::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT inv_almacenes OFF');
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
}
