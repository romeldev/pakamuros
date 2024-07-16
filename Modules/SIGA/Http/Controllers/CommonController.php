<?php

namespace Modules\SIGA\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\SIGA\Http\Resources\InsumoListResource;
use Modules\SIGA\Models\base\CatalogoBien;
use Modules\SIGA\Models\base\GrupoBien;
use Modules\SIGA\Models\base\ClaseBien;
use Modules\SIGA\Models\base\FamiliaBien;
use Modules\SIGA\Models\base\OrdenPresupuestoBien;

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

    private function insumoGrupos($request)
    {
        $records = GrupoBien::OrderBy('nombre_grupo', 'ASC')
            ->get()
            ->transform(function ($grupo) {
                return [
                    'value' => $grupo->grupo_bien,
                    'text'  => "($grupo->grupo_bien) $grupo->nombre_grupo"
                ];
            });
        return response()->json($records);
    }

    private function insumoClases($request)
    {
        $validator = Validator::make($request->all(), [
            'Grupo' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $records = ClaseBien::OrderBy('nombre_clase', 'ASC')
            ->where('grupo_bien', $request->Grupo)
            ->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->clase_bien,
                    'text'  => "($item->clase_bien) $item->nombre_clase"
                ];
            });
        return response()->json($records);
    }

    private function insumoFamilias($request)
    {
        $validator = Validator::make($request->all(), [
            'Grupo' => 'required',
            'Clase' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $records = FamiliaBien::OrderBy('nombre_fam', 'ASC')
            ->where('grupo_bien', $request->Grupo)
            ->where('clase_bien', $request->Clase)
            ->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->familia_bien,
                    'text'  => "($item->familia_bien) $item->nombre_fam"
                ];
            });
        return response()->json($records);
    }

    private function findInsumos(Request $request)
    {
        $query = CatalogoBien::with([
            'UnidadMedida',
            'UnidadMedida',
        ]);
        isset($request->Grupo) && $query->where('GRUPO_BIEN', $request->Grupo);
        isset($request->Clase) && $query->where('CLASE_BIEN', $request->Clase);
        isset($request->Familia) && $query->where('FAMILIA_BIEN', $request->Familia);
        isset($request->Nombre) && $query->where('NOMBRE_ITEM', 'like', "$request->Nombre%");
        isset($request->Codigo) && $query->where(DB::raw("CONCAT(GRUPO_BIEN,CLASE_BIEN,FAMILIA_BIEN,ITEM_BIEN)"), str_replace('.', '', $request->Codigo));
        if (isset($request->per_page)) {
            $data = $query->paginate($request->per_page);
        } else {
            $data = $query->get();
        }

        return InsumoListResource::collection($data);
    }
}
