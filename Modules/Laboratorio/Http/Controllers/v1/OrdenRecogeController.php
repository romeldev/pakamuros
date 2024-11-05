<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Laboratorio\Models\v1\OrdenRecogida;

class OrdenRecogeController extends Controller
{
    public function index(Request $request)
    {
        $recogieron = OrdenRecogida::where('id_orden', $request->ordenId)->orderBy('id', 'desc')->get();
        return response()->json($recogieron);
    }

    public function store(Request $request)
    {
        $recogida = OrdenRecogida::create($request->all());
        $orden = $recogida->orden;
        $orden->update(['EstadoImpresion' => 'Impreso', 'NumeroImpresion' => $orden->NumeroImpresion + 1]);
        return response()->json('Ok');
    }
}
