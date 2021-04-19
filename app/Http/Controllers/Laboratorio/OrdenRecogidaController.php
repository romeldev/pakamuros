<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;
use App\Models\Laboratorio\OrdenRecogida;
use Illuminate\Http\Request;

class OrdenRecogidaController extends Controller
{
    public function store(Request $request)
    {
        OrdenRecogida::create($request->all());
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    public function recogieronList(Request $request)
    {
        $recogieron = OrdenRecogida::where('id_orden',$request->ordenId)->get();
        return ['status' => 200, 'recogieron' => $recogieron];
    }
}
