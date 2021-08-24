<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function select()
    {
        $marcas = Marca::where('estado', 1)->get();
        return $marcas;
    }
}
