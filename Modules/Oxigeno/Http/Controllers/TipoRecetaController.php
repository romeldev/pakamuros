<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\TipoReceta;
use Illuminate\Http\Request;

class TipoRecetaController extends Controller
{
    public function select()
    {
        $tiposReceta = TipoReceta::where('estado', 1)->get();
        return $tiposReceta;
    }
}
