<?php

namespace Modules\General\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PacienteNNController extends Controller
{
    public function AsignarCuenta(Request $request){
        dd($request->all());
    }
    
}
