<?php

namespace Modules\Repo\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Facturacion\CatalogoPaquete;
use App\SIGH\SIGHSis\ReglasFacturacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FactController extends Controller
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

    public function deudasAnterioresAtenciones(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPaciente' => 'required',
        ]);

        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $data = ReglasFacturacion::DevuelveDeudaPacienteDeAntencionesAnteriores($request->IdPaciente, $request->IdAtencion);

        return response()->json(['data' => $data]);
    }

}
