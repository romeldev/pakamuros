<?php

namespace Modules\General\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getMetaDiagnosticoForm(Request $request)
    {
        $data['capitulos'] = EmpleadoLugarTrabajo::buscarLugaresTrabajo($request->IdArea);
        $data['grupos'] = EmpleadoLugarTrabajo::buscarLugaresTrabajo($request->IdArea);
        $data['categorias'] = EmpleadoLugarTrabajo::buscarLugaresTrabajo($request->IdArea);
        return response()->json($data);
    }
}
