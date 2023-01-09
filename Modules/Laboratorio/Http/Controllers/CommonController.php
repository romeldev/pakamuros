<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Models\Configuracion\SubclasificacionDiagnostico;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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

    public function getEmpleados(){
        $data = [];
        $data['empleados'] = User::where('esActivo', true)->DisplaySelect();
        return response()->json($data);
    }
}
