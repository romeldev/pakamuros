<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\TipoMovimiento;
use Illuminate\Http\Request;

class TipoMovimientoController extends Controller
{
    public function select(Request $request)
    {
        $tiposMovimiento = TipoMovimiento::where('tipo', $request->tipo)->where('estado', 1)->get();
        return $tiposMovimiento;
    }
}
