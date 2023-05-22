<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\TipoPropietario;
use Illuminate\Http\Request;

class TipoPropietarioController extends Controller
{
    public function select(Request $request)
    {
        if($request->tipo == 'I')
        {
            $tiposPropietario = TipoPropietario::where('estado', 1)->whereNotIn('id', [3, 4])->get();
        }
        else
        {
            $tiposPropietario = TipoPropietario::where('estado', 1)->get();
        }
        return $tiposPropietario;
    }
}
