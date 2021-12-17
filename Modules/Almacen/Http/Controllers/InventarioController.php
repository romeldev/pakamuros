<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Http\Requests\InventarioRequest;
use Modules\Almacen\Models\Almacen;
use Modules\Almacen\Models\EstadoInventario;
use Modules\Almacen\Models\Inventario;

class InventarioController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $almacenes = Almacen::ByUserAuth()->select('id as value', 'nombre as text', 'centro_costo_id')->get()->transform(function ($item) {
            return ['value' => intval($item->value), 'text' => "$item->text - " . $item->centro_costo->nombre];
        });
        return compact('almacenes');
    }
    public function selectAll()
    {
        $inventarios =  Inventario::where('estado_inventario_id', '!=', 4)
            ->orWhere('estado_inventario_id', '=', 3)
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->almacen->centro_costo->nombre . "-" . $item->almacen->nombre . "-INVENTARIO N° " . $item->numero_inventario
                ];
            });
        return compact('inventarios');
    }
    public function formInvMeans()
    {
        $almacenes = Almacen::ByUserAuth()->WhereIsActivo()
            ->get()->transform(function ($item) {
                return ['value' => intval($item->id), 'text' => "$item->nombre - " . $item->centro_costo->nombre];
            });
        $estados = EstadoInventario::select('id as value', 'nombre as text')->get()->transform(function ($item) {
            return ['value' => intval($item->value), 'text' => $item->text];
        });
        return compact('almacenes', 'estados');
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request);
        return $records->paginate($per_page);
    }
    public function store(InventarioRequest $request)
    {
        $almacen     = Almacen::find($request->almacen_id);
        $inventarios = $almacen->inventarios;
        $actives_inv = $inventarios->where('estado_inventario_id', 1);
        $request->request->remove('id');
        $request->merge([
            'empleado_id' => Auth::user()->IdEmpleado,
        ]);
        if (count($actives_inv) > 0) {
            throw new \Exception("El almacen seleccionado tiene un inventario abierto", 1);
        }
        DB::beginTransaction();
        try {
            Inventario::create($request->all());
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    public function update(InventarioRequest $request)
    {
        $almacen     = Almacen::find($request->almacen_id);
        $inventarios = $almacen->inventarios;
        $actives_inv = $inventarios->where('estado_inventario_id', 1);
        if (count($actives_inv) > 0 && $request->estado_inventario_id == 1) {
            throw new \Exception("El almacen seleccionado tiene un inventario abierto", 1);
        }

        $inv = Inventario::find($request->id);
        $inv->estado_inventario_id = $request->estado_inventario_id;
        $inv->save();

        return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
    }
    private function getRecords($request)
    {
        $records = Inventario::query()->with('almacen');
        if ($request->almacen_id) {
            $records->where('almacen_id', $request->almacen_id);
        }
        return $records;
    }
}
