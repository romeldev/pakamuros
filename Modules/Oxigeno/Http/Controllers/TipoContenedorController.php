<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\TipoContenedor;
use Illuminate\Http\Request;

class TipoContenedorController extends Controller
{
    public function select()
    {
        $tiposContenedor = TipoContenedor::where('estado', 1)->get();
        return $tiposContenedor;
    }
}
