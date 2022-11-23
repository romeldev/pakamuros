<?php

namespace Modules\Repo\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Farmacia\Almacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FarmController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->resource;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function farmaciasParaRecetas(Request $request)
    {
        // exec LitarFarmxTipoSErvicioyServicio 2,70
        $data = Almacen::where('idTipoLocales', 'F')
            ->where('idEstado', 1)
            ->where('descripcion', 'like', 'FARMACIA%')
            // ->where('descripcion', 'not like', 'COCHE%')
            // ->where('descripcion', 'not like', 'MALETIN%')
            ->displaySelect();
        return response()->json(['data' => $data]);
    }
}
