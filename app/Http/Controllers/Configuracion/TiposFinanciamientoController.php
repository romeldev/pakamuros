<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\Configuracion\TiposFinanciamiento;
use Illuminate\Http\Request;

class TiposFinanciamientoController extends Controller
{
    public function select(Request $request)
    {
        $tipo = $request->tipo;
        $resultado = [];
        switch ($tipo)
        {
            case 'catalogo-servicio':
            {
                $resultado = TiposFinanciamiento::where('SeIngresPrecios', '1')
                ->where('esSalida', '1')
                ->get();
            } break;
        }
        return $resultado;
    }
}
