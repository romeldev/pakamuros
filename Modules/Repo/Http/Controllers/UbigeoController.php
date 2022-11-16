<?php

namespace Modules\Repo\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\SIGHModels\Maestra\CentroPoblado;
use App\SIGH\SIGHModels\Maestra\Departamento;
use App\SIGH\SIGHModels\Maestra\Distrito;
use App\SIGH\SIGHModels\Maestra\Provincia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UbigeoController extends Controller
{
    public function index(Request $request)
    {
        try {
            $func = $request->resource;
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function departamentos(Request $request)
    {
        $data = Departamento::all();
        return response()->json(['data' => $data]);
    }

    public function provincias(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdDepartamento' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $data = Provincia::where('IdDepartamento', $request->IdDepartamento)->get();
        return response()->json(['data' => $data]);
    }

    public function distritos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdProvincia' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $data = Distrito::where('IdProvincia', $request->IdProvincia)->get();
        return response()->json(['data' => $data]);
    }

    public function centrosPoblados(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdDistrito' => 'required',
        ]);
        if ($validator->fails()) return response()->json(['errors'=>$validator->errors()], 422);

        $data = CentroPoblado::where('IdDistrito', $request->IdDistrito)->get();
        return response()->json(['data' => $data]);
    }
}
