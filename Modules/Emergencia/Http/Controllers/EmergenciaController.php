<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmergenciaController extends Controller
{
    public function demo(Request $request)
    {
        return $request->all();
    }
}
