<?php

namespace Modules\Imagenologia\Http\Controllers;

use App\SIGH\Models\Common\RecetaDetalleServ;
use App\SIGH\Models\Imagenologia\MovimientoResultado;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MovimientoResultadoController extends Controller
{
    public function resultado(Request $request)
    {
        $detalle = RecetaDetalleServ::where([
            'idReceta' => $request->IdReceta,
            'idItem' => $request->IdItem,
        ])
        ->first();

        // encontrar la orden relacioanda a la receta (NO EXISTE)

        $resultado = MovimientoResultado::where([
            'IdCuentaAtencion' => $detalle->Receta->idCuentaAtencion,
            'IdProducto' => $detalle->Item->Codigo,
        ])
        ->get();

        // dd($resultado->toArray());

        return response()->json(['data' => $resultado]);
    }
}
