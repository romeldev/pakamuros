<?php

namespace Modules\Reporte\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VariosController extends Controller
{
    public function catPre()
    {
        return view('reporte::index');
    }
}
