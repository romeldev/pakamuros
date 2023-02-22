<?php

namespace App\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class BuscarV2Controller extends Controller
{
    public function buscarCatalogoServicios(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'search' => 'required|min:3',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $IdPuntoCarga = $request->IdPuntoCarga;
        $IdCuentaAtencion = $request->IdCuentaAtencion?? null;
        $IdFuenteFiananciamiento = 0;

        if($IdCuentaAtencion){
            $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuentaAtencion);
            $IdFuenteFiananciamiento = $atencion? $atencion->IdFuenteFinanciamiento: 0;
        }

        $data = CatalogoServicio::buscarProcedimientos($IdPuntoCarga, $IdFuenteFiananciamiento, null, $request->search);

        return response()->json(['data' => $data]);
        
    }

}
